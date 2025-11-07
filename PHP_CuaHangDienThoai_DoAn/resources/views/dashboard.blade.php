@extends('layouts.admin')

@section('title', 'Bảng điều khiển')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="text-primary mb-0"><i class="fas fa-tachometer-alt me-2"></i>Chào mừng, {{ Auth::user()->name ?? 'Admin' }}!</h1>
        <div class="badge bg-primary fs-6">{{ now()->format('d/m/Y') }}</div>
    </div>

    <p class="text-muted mb-4">
        Đây là trang quản trị của <strong>MaiCo Technology</strong>.
        Hãy chọn chức năng từ thanh bên trái để bắt đầu.
    </p>

    <!-- Thống kê tổng quan -->
    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-box-open fa-2x text-primary mb-2"></i>
                    <h4 class="text-primary">{{ \App\Models\dienthoai::count() }}</h4>
                    <p class="text-muted mb-0">Sản phẩm</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-shopping-cart fa-2x text-success mb-2"></i>
                    <h4 class="text-success">{{ \App\Models\Order::count() }}</h4>
                    <p class="text-muted mb-0">Đơn hàng</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-2x text-info mb-2"></i>
                    <h4 class="text-info">{{ \App\Models\User::where('role', 'user')->count() }}</h4>
                    <p class="text-muted mb-0">Khách hàng</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-comments fa-2x text-warning mb-2"></i>
                    <h4 class="text-warning">{{ \App\Models\Feedback::where('status', 'new')->count() }}</h4>
                    <p class="text-muted mb-0">Góp ý mới</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Các chức năng quản trị -->
    <h3 class="mb-4"><i class="fas fa-cogs me-2"></i>Chức năng quản trị</h3>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <div class="col">
            <a href="{{ route('admin.products.index') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body text-center">
                        <i class="fas fa-box-open fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Quản lý sản phẩm</h5>
                        <p class="card-text text-muted">Thêm, sửa, xóa và quản lý danh sách sản phẩm.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="{{ route('admin.orders.index') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body text-center">
                        <i class="fas fa-file-invoice-dollar fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Quản lý đơn hàng</h5>
                        <p class="card-text text-muted">Theo dõi và xử lý đơn hàng, thanh toán.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="{{ route('admin.categories.index') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body text-center">
                        <i class="fas fa-tags fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Quản lý danh mục</h5>
                        <p class="card-text text-muted">Thêm, sửa, xóa nhóm sản phẩm.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="{{ route('admin.promotions.index') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body text-center">
                        <i class="fas fa-percent fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Quản lý khuyến mãi</h5>
                        <p class="card-text text-muted">Tạo và quản lý chương trình khuyến mãi.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="{{ route('admin.reviews.index') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body text-center">
                        <i class="fas fa-star fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Quản lý đánh giá</h5>
                        <p class="card-text text-muted">Xem và trả lời đánh giá sản phẩm.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="{{ route('admin.messages.index') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body text-center">
                        <i class="fas fa-envelope fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Quản lý liên hệ</h5>
                        <p class="card-text text-muted">Xem và trả lời tin nhắn khách hàng.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="{{ route('admin.feedbacks.index') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body text-center">
                        <i class="fas fa-comments fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Quản lý góp ý</h5>
                        <p class="card-text text-muted">Xem và xử lý góp ý, khiếu nại.</p>
                        @php $newFeedbackCount = \App\Models\Feedback::where('status', 'new')->count(); @endphp
                        @if($newFeedbackCount > 0)
                            <span class="badge bg-danger">{{ $newFeedbackCount }} mới</span>
                        @endif
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="{{ route('admin.news.index') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body text-center">
                        <i class="fas fa-newspaper fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Quản lý tin tức</h5>
                        <p class="card-text text-muted">Thêm, sửa, xóa bài viết tin tức.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="{{ route('admin.customers.index') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body text-center">
                        <i class="fas fa-users fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Quản lý khách hàng</h5>
                        <p class="card-text text-muted">Xem thông tin và quản lý tài khoản.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col">
            <a href="{{ route('admin.banners.index') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body text-center">
                        <i class="fas fa-images fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Quản lý banner</h5>
                        <p class="card-text text-muted">Thêm, sửa, xóa banner quảng cáo.</p>
                    </div>
                </div>
            </a>
        </div>

      
        <div class="col">
            <a href="{{ route('admin.statistics.index') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-bar fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Thống kê doanh thu</h5>
                        <p class="card-text text-muted">Xem báo cáo và thống kê kinh doanh.</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
@endsection

<style>
.hover-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}
</style>
