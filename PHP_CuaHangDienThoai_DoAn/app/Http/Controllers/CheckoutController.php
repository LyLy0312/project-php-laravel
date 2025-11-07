<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\DienThoai;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Promotion;
use Carbon\Carbon;

class CheckoutController extends Controller
{
    /**
     * 🛒 Hiển thị trang thanh toán (Mua ngay hoặc từ giỏ hàng)
     */
       /**
     * 🛒 Hiển thị trang thanh toán (Mua ngay hoặc từ giỏ hàng)
     */
    public function checkoutNow($id = null)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để mua hàng.');
        }

        $user = Auth::user();
        $addresses = Address::where('user_id', $user->id)->get();

        // --- 🔹 BẮT ĐẦU LOGIC NÂNG CẤP 🔹 ---

        // 1. Lấy danh sách ID các khuyến mãi mà user này ĐÃ SỬ DỤNG
        $usedPromotionIds = Order::where('user_id', $user->id)
                                 ->whereNotNull('promotion_id') // Chỉ lấy các đơn hàng có áp dụng KM
                                 ->pluck('promotion_id') // Chỉ lấy cột promotion_id
                                 ->unique(); // Lấy các giá trị duy nhất

        // 2. Lấy các khuyến mãi đang hiệu lực VÀ user CHƯA TỪNG SỬ DỤNG
        $now = Carbon::now();
        $activePromotions = Promotion::where('start_date', '<=', $now)
                                     ->where('end_date', '>=', $now)
                                     ->whereNotIn('id', $usedPromotionIds) // Điều kiện mới quan trọng nhất
                                     ->get();

        // --- 🔹 KẾT THÚC LOGIC NÂNG CẤP 🔹 ---


        // Logic cũ của bạn để xử lý "mua ngay"
        if ($id) {
            $product = DienThoai::findOrFail($id);
            $unitPrice = (float) preg_replace('/[^\d.]/', '', $product->gia);
            $total = $unitPrice;
            return view('checkout', compact('product', 'total', 'addresses', 'activePromotions'));
        }

        // Logic cũ của bạn để xử lý "giỏ hàng"
        $cartItems = Cart::where('user_id', $user->id)->with('product')->get();
        $total = 0;
        foreach ($cartItems as $item) {
            $price = (float) preg_replace('/[^\d.]/', '', $item->product->gia);
            $total += $price * $item->quantity;
        }

        return view('checkout', compact('cartItems', 'total', 'addresses', 'activePromotions'));
    }


    /**
     * 💳 Xử lý thanh toán (cho cả mua ngay và giỏ hàng)
     */
    public function store(Request $request)
    {
        $request->validate(['payment_method' => 'required|string']);

        $user = Auth::user();
        $cartItems = [];

        if ($request->product_id) {
            $product = DienThoai::find($request->product_id);
            if (!$product) {
                return response()->json(['success' => false, 'message' => 'Sản phẩm không tồn tại.']);
            }
            $cartItems[] = ['product_id' => $product->id, 'product_name' => $product->ten_sp, 'price' => (float) preg_replace('/[^\d.]/', '', $product->gia), 'quantity' => 1];
        } else {
            $dbCartItems = Cart::where('user_id', $user->id)->with('product')->get();
            if ($dbCartItems->isEmpty()) {
                return response()->json(['success' => false, 'message' => 'Giỏ hàng trống.']);
            }
            foreach ($dbCartItems as $item) {
                $cartItems[] = ['product_id' => $item->product->id, 'product_name' => $item->product->ten_sp, 'price' => (float) preg_replace('/[^\d.]/', '', $item->product->gia), 'quantity' => $item->quantity];
            }
        }

        if (empty($cartItems)) {
            return response()->json(['success' => false, 'message' => 'Không có sản phẩm để thanh toán.']);
        }

        $subtotal = collect($cartItems)->sum(fn($i) => $i['price'] * $i['quantity']);
        $promotionId = null;
        $discountAmount = 0;
        $finalTotal = $subtotal;

        if ($request->filled('promotion_id')) {
            $promotion = Promotion::find($request->promotion_id);
            $now = Carbon::now();
            if ($promotion && $now->between($promotion->start_date, $promotion->end_date)) {
                $discountAmount = $subtotal * ($promotion->discount_percent / 100);
                $finalTotal = $subtotal - $discountAmount;
                $promotionId = $promotion->id;
            }
        }

        DB::beginTransaction();
        try {
            $defaultAddress = Address::where('user_id', $user->id)->where('is_default', true)->first();

            // Xử lý VNPay nếu chọn phương thức thanh toán này
            if ($request->payment_method === 'vnpay') {
                $vnpUrl = $this->createVNPayPayment($finalTotal, $user, $cartItems, $promotionId, $discountAmount, $defaultAddress);
                return response()->json(['success' => true, 'redirect' => $vnpUrl]);
            }

            $order = Order::create([
                'user_id' => $user->id,
                'fullname' => $defaultAddress->fullname ?? $user->name,
                'phone' => $defaultAddress->phone ?? ($user->phone ?? 'Không có'),
                'address' => $defaultAddress->address ?? 'Chưa có địa chỉ',
                'payment_method' => $request->payment_method,
                'status' => 'Chờ xác nhận',
                'total' => $finalTotal,
                'promotion_id' => $promotionId,
                'discount_amount' => $discountAmount,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            if (!$request->product_id) {
                Cart::where('user_id', $user->id)->delete();
            }

            DB::commit();
            return response()->json(['success' => true, 'order_id' => $order->id, 'message' => 'Đặt hàng thành công!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Lỗi khi đặt hàng: ' . $e->getMessage()]);
        }
    }

    /**
     * Tạo URL thanh toán VNPay
     */
    private function createVNPayPayment($amount, $user, $cartItems, $promotionId, $discountAmount, $defaultAddress)
    {
        $vnp_TmnCode = "F2WZBCJN"; 
        $vnp_HashSecret = "3R9VQ8NF6WUN2NN9F7ZLQDKVSLFVOV0Z"; 
        $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
        $vnp_Returnurl = 'http://127.0.0.1:8000/checkout/vnpay/return';


        $vnp_TxnRef = time() . "_" . $user->id; 
        $vnp_OrderInfo = "Thanh toan don hang";
        $vnp_OrderType = "billpayment";
        $vnp_Amount = $amount * 100; 
        $vnp_Locale = "vn";
        $vnp_BankCode = "";
        $vnp_IpAddr = request()->ip();

        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $vnp_Returnurl,
            "vnp_TxnRef" => $vnp_TxnRef,
        );

        if (isset($vnp_BankCode) && $vnp_BankCode != "") {
            $inputData['vnp_BankCode'] = $vnp_BankCode;
        }

        ksort($inputData);
        $query = "";
        $i = 0;
        $hashdata = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        $vnp_Url = $vnp_Url . "?" . $query;
        if (isset($vnp_HashSecret)) {
            $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
            $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
        }

        // Lưu thông tin đơn hàng tạm thời vào session
        session([
            'vnpay_order_data' => [
                'user_id' => $user->id,
                'cart_items' => $cartItems,
                'promotion_id' => $promotionId,
                'discount_amount' => $discountAmount,
                'total' => $amount,
                'fullname' => $defaultAddress->fullname ?? $user->name,
                'phone' => $defaultAddress->phone ?? ($user->phone ?? 'Không có'),
                'address' => $defaultAddress->address ?? 'Chưa có địa chỉ',
                'txn_ref' => $vnp_TxnRef
            ]
        ]);

        return $vnp_Url;
    }

    /**
     * Xử lý kết quả trả về từ VNPay
     */
    public function vnpayReturn(Request $request)
    {
        $vnp_SecureHash = $request->vnp_SecureHash;
        $inputData = array();
        foreach ($request->all() as $key => $value) {
            if (substr($key, 0, 4) == "vnp_") {
                $inputData[$key] = $value;
            }
        }

        unset($inputData['vnp_SecureHash']);
        unset($inputData['vnp_SecureHashType']);
        ksort($inputData);
        $i = 0;
        $hashData = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }

        $secureHash = hash_hmac('sha512', $hashData, '3R9VQ8NF6WUN2NN9F7ZLQDKVSLFVOV0Z');

        if ($secureHash == $vnp_SecureHash) {
            if ($request->vnp_ResponseCode == '00') {
                // Thanh toán thành công
                $orderData = session('vnpay_order_data');
                if (!$orderData) {
    Log::error('VNPay: Session vnpay_order_data bị null');
    return redirect()->route('checkout')->with('error', 'Phiên thanh toán đã hết hạn!');
}

                if ($orderData) {
                    DB::beginTransaction();
                    try {
                        $order = Order::create([
                            'user_id' => $orderData['user_id'],
                            'fullname' => $orderData['fullname'],
                            'phone' => $orderData['phone'],
                            'address' => $orderData['address'],
                            'payment_method' => 'vnpay',
                            'status' => 'Chờ xác nhận',
                            'total' => $orderData['total'],
                            'promotion_id' => $orderData['promotion_id'],
                            'discount_amount' => $orderData['discount_amount'],
                        ]);

                        foreach ($orderData['cart_items'] as $item) {
                            OrderItem::create([
                                'order_id' => $order->id,
                                'product_id' => $item['product_id'],
                                'quantity' => $item['quantity'],
                                'price' => $item['price'],
                            ]);
                        }

                        // Xóa giỏ hàng nếu không phải mua ngay
                        if (!isset($orderData['product_id'])) {
                            Cart::where('user_id', $orderData['user_id'])->delete();
                        }

                        DB::commit();
                        session()->forget('vnpay_order_data');

                        return redirect()
                            ->route('orders.success', ['orderId' => $order->id])
                                ->with('success', 'Thanh toán thành công!');

                    } catch (\Exception $e) {
                        DB::rollBack();
                        return redirect()->route('checkout')->with('error', 'Lỗi khi xử lý đơn hàng: ' . $e->getMessage());
                    }
                }
            } else {
                return redirect()->route('checkout')->with('error', 'Thanh toán thất bại!');
            }
        } else {
            return redirect()->route('checkout')->with('error', 'Chữ ký không hợp lệ!');
        }
    }

    /**
     * 📋 Trang "Đơn hàng của tôi"
     */
    public function myorder(Request $request)
    {
        $query = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest();

        $statusMap = [
            'cho_xac_nhan' => 'Chờ xác nhận',
            'cho_lay_hang' => 'Chờ lấy hàng',
            'cho_giao_hang' => 'Đang giao',
            'da_giao'       => 'Đã giao',
            'tra_hang'      => 'Trả hàng',
            'da_huy'        => 'Đã hủy',
        ];

        if ($request->has('status') && $request->status) {
            $mapped = $statusMap[$request->status] ?? $request->status;
            $query->where('status', $mapped);
        }

        $orders = $query->get();
        return view('orders.myorder', compact('orders'));
    }

    /**
     * 📜 Lịch sử đơn hàng
     */
    public function orderHistory()
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
        return view('orders.history', compact('orders'));
    }

    /**
     * ❌ Hủy đơn hàng
     */
    public function cancel(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        $order->status = 'Đã hủy';
        $order->cancel_reason = $request->reason ?: $request->other_reason;
        $order->save();
        return redirect()->back()->with('status', 'Đơn hàng đã được hủy thành công.');
    }

    /**
     * 🎉 Trang thành công sau khi đặt hàng
     */
    public function success($orderId)
    {
        $order = Order::with(['items.product', 'promotion'])
            ->where('user_id', Auth::id())
            ->findOrFail($orderId);

        return view('orders.success', compact('order'));
    }

    /**
     * 🔍 Xem chi tiết đơn hàng
     */
    public function show($id)
{
    $order = Order::with(['items.product', 'promotion']) // ✅ load thêm khuyến mãi
        ->where('user_id', Auth::id())
        ->findOrFail($id);

    return view('orders.show', compact('order')); // ✅ trỏ về view đúng của bạn
}

}

