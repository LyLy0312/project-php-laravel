<?php

namespace App\Http\Controllers;

use App\Models\DienThoai;
use App\Models\DanhMuc;
use App\Models\Banner;
use App\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // ===============================
        // 🔹 PHẦN BANNER
        // ===============================
        $banners = Banner::where('active', true)->orderBy('created_at', 'desc')->get();

        // ===============================
        // 🔹 PHẦN SẢN PHẨM CÓ PHÂN TRANG
        // ===============================
        $limit = 12;
        $page = $request->get('page', 1);

        $products = DienThoai::orderBy('id', 'asc')->paginate($limit, ['*'], 'page', $page);

        // ===============================
        // 🔹 PHẦN DANH MỤC + SẢN PHẨM THEO DANH MỤC
        // ===============================
        $categories = DanhMuc::with(['products' => function ($query) {
            $query->orderBy('id', 'desc')->take(8);
        }])->get();

        // ===============================
        // 🔹 PHẦN TIN TỨC (lấy từ DB)
        // ===============================
        // Hiển thị 4 tin mới nhất đã được publish trên trang chủ
        $perPageNews = 4;
        $pageNews = (int) $request->get('newsPage', 1);
        $offset = ($pageNews - 1) * $perPageNews;

        $news = News::where('is_published', true)
            ->orderByDesc('published_at')
            // ->skip($offset)
            // ->take($perPageNews)
            ->get();

        // ===============================
        // 🔹 AJAX LOAD MORE NEWS
        // ===============================
        if ($request->ajax() && $request->has('loadNews')) {
            $view = view('partials.news_list', compact('news'))->render();
            return response()->json(['html' => $view]);
        }

        // ===============================
        // 🔹 AJAX LOAD MORE PRODUCTS
        // ===============================
        if ($request->ajax() && $request->has('loadProducts')) {
            $view = view('partials.product_list', compact('products'))->render();
            return response()->json(['html' => $view]);
        }

        // ===============================
        // 🔹 TRẢ VỀ TRANG CHÍNH
        // ===============================
        return view('mainpage_screen', compact('products', 'news', 'categories', 'banners'));
    }

    // ===============================
    // 🔹 GIỎ HÀNG
    // ===============================
    public function cart()
    {
        return view('cart');
    }
}
