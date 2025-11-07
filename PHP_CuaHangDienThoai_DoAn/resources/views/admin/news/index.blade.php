@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-5">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 text-dark mb-1">Quản lý tin tức</h1>
            <p class="text-muted mb-0">Quản lý tất cả bài viết tin tức của website</p>
        </div>
        <a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-lg d-flex align-items-center">
            <i class="fas fa-plus me-2"></i>Tạo tin mới
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-primary mb-2">
                        <i class="fas fa-newspaper fa-2x"></i>
                    </div>
                    <h4 class="card-title mb-1">{{ $news->total() }}</h4>
                    <p class="card-text text-muted small">Tổng tin tức</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-success mb-2">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <h4 class="card-title mb-1">{{ $news->where('is_published', true)->count() }}</h4>
                    <p class="card-text text-muted small">Đã xuất bản</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-warning mb-2">
                        <i class="fas fa-edit fa-2x"></i>
                    </div>
                    <h4 class="card-title mb-1">{{ $news->where('is_published', false)->count() }}</h4>
                    <p class="card-text text-muted small">Bản nháp</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-info mb-2">
                        <i class="fas fa-eye fa-2x"></i>
                    </div>
                    <h4 class="card-title mb-1">{{ $news->where('image', '!=', null)->count() }}</h4>
                    <p class="card-text text-muted small">Có hình ảnh</p>
                </div>
            </div>
        </div>
    </div>

    <!-- News Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 fw-semibold px-4 py-3" style="width: 60px;">ID</th>
                            <th class="border-0 fw-semibold px-4 py-3" style="width: 120px;">Ảnh</th>
                            <th class="border-0 fw-semibold px-4 py-3">Tiêu đề & mô tả</th>
                            <th class="border-0 fw-semibold px-4 py-3" style="width: 120px;">Trạng thái</th>
                            <th class="border-0 fw-semibold px-4 py-3" style="width: 140px;">Ngày tạo</th>
                            <th class="border-0 fw-semibold px-4 py-3 text-center" style="width: 160px;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($news as $n)
                            <tr class="align-middle">
                                <td class="px-4 py-3">
                                    <span class="badge bg-light text-dark">#{{ $n->id }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    @if($n->image)
                                        <img src="{{ asset('storage/' . $n->image) }}"
                                             alt="thumb"
                                             class="rounded shadow-sm"
                                             style="width: 60px; height: 40px; object-fit: cover; cursor: pointer;"
                                             onclick="window.open('{{ asset('storage/' . $n->image) }}', '_blank')">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted"
                                             style="width: 60px; height: 40px; font-size: 10px;">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="d-flex flex-column">
                                        <strong class="text-dark mb-1" style="word-break: break-word; font-size: 14px;">
                                            {{ Str::limit($n->title, 60) }}
                                        </strong>
                                        <small class="text-muted" style="max-width: 500px; display: block;">
                                            {{ Str::limit(strip_tags($n->excerpt ?? $n->content), 100) }}
                                        </small>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    @if($n->is_published)
                                        <span class="badge bg-success fs-6 px-3 py-2">
                                            <i class="fas fa-check-circle me-1"></i>Đã xuất bản
                                        </span>
                                    @else
                                        <span class="badge bg-secondary fs-6 px-3 py-2">
                                            <i class="fas fa-edit me-1"></i>Bản nháp
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-muted small">
                                        <div>{{ $n->created_at->format('d/m/Y') }}</div>
                                        <div>{{ $n->created_at->format('H:i') }}</div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('news.show', $n->id) }}"
                                           class="btn btn-sm btn-outline-info"
                                           target="_blank"
                                           title="Xem bài viết">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.news.edit', $n->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Chỉnh sửa">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.news.destroy', $n->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Bạn có chắc chắn muốn xóa bài viết này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Xóa">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-newspaper fa-3x mb-3"></i>
                                        <h5>Chưa có tin tức nào</h5>
                                        <p>Hãy tạo bài viết đầu tiên của bạn!</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if($news->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $news->links() }}
        </div>
    @endif
</div>

<style>
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
}

.table th {
    border-top: none;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table td {
    vertical-align: middle;
}

.btn-group .btn {
    border-radius: 6px !important;
    margin: 0 1px;
}

.badge {
    font-weight: 500;
}
</style>
@endsection

