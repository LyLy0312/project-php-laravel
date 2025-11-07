<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Address;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    // =======================
    // 1️⃣ Hiển thị danh sách địa chỉ
    // =======================
    public function index()
    {
        $addresses = Address::where('user_id', Auth::id())->get();
        return view('checkout', compact('addresses'));
    }

    // =======================
    // 2️⃣ Thêm địa chỉ mới
    // =======================
    public function store(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:100',
            'phone'    => 'required|regex:/^[0-9]{9,15}$/',
            'address'  => 'required|string|max:255',
        ]);

        $userId = Auth::id();

        // Nếu chọn "Đặt làm mặc định" → bỏ mặc định cũ
        if ($request->has('is_default')) {
            Address::where('user_id', $userId)->update(['is_default' => false]);
        }

        // Nếu người dùng chưa có địa chỉ nào → địa chỉ đầu tiên tự động là mặc định
        $isDefault = $request->has('is_default') || Address::where('user_id', $userId)->count() === 0;

        $newAddress = Address::create([
            'user_id'    => $userId,
            'fullname'   => $request->fullname,
            'phone'      => $request->phone,
            'address'    => $request->address,
            'is_default' => $isDefault,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Đã thêm địa chỉ mới thành công!',
            'address' => $newAddress
        ]);
    }

    // =======================
    // 3️⃣ Cập nhật địa chỉ
    // =======================
    public function update(Request $request, $id)
    {
        $request->validate([
            'fullname' => 'required|string|max:100',
            'phone'    => 'required|regex:/^[0-9]{9,15}$/',
            'address'  => 'required|string|max:255',
        ]);

        $userId = Auth::id();
        $address = Address::where('id', $id)->where('user_id', $userId)->firstOrFail();

        // Nếu chọn làm mặc định → hủy mặc định cũ
        if ($request->has('is_default')) {
            Address::where('user_id', $userId)->update(['is_default' => false]);
        }

        $address->update([
            'fullname'   => $request->fullname,
            'phone'      => $request->phone,
            'address'    => $request->address,
            'is_default' => $request->has('is_default'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Đã cập nhật địa chỉ thành công!',
            'address' => $address
        ]);
    }

    // =======================
    // 4️⃣ Xóa địa chỉ
    // =======================
    public function destroy($id)
    {
        $userId = Auth::id();
        $address = Address::where('id', $id)->where('user_id', $userId)->firstOrFail();

        $wasDefault = $address->is_default;
        $address->delete();

        // Nếu xóa địa chỉ mặc định → đặt địa chỉ khác làm mặc định
        if ($wasDefault) {
            $another = Address::where('user_id', $userId)->first();
            if ($another) {
                $another->update(['is_default' => true]);
            }
        }

        return response()->json(['success' => true, 'message' => 'Đã xóa địa chỉ!']);
    }

    // =======================
    // 5️⃣ Đặt địa chỉ mặc định (AJAX)
    // =======================
    public function setDefault(Request $request)
    {
        $user = auth()->user();
        $addressId = $request->input('address_id');

        if (!$addressId) {
            return response()->json(['success' => false, 'message' => 'Thiếu ID địa chỉ']);
        }

        // Bỏ mặc định tất cả địa chỉ khác
        Address::where('user_id', $user->id)->update(['is_default' => false]);

        // Đặt địa chỉ được chọn làm mặc định
        $address = Address::where('id', $addressId)
            ->where('user_id', $user->id)
            ->first();

        if (!$address) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy địa chỉ']);
        }

        $address->update(['is_default' => true]);

        return response()->json(['success' => true, 'address' => $address]);
    }

    // =======================
    // 6️⃣ Trang quản lý địa chỉ
    // =======================
    public function manage()
    {
        $addresses = Address::where('user_id', Auth::id())->get();
        return view('address.manage', compact('addresses'));
    }

    // =======================
    // 7️⃣ Hiển thị form thêm địa chỉ
    // =======================
    public function create()
    {
        return view('address.create');
    }

    // =======================
    // 8️⃣ API trả về danh sách JSON
    // =======================
    public function getAddressesJson()
    {
        $addresses = Address::where('user_id', Auth::id())->get();
        return response()->json($addresses);
    }
}
