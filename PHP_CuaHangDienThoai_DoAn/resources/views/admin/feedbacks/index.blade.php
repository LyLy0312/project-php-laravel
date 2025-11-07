@extends('layouts.admin')

@section('title', 'Quản lý góp ý & khiếu nại')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary mb-0"><i class="fas fa-comments me-2"></i>Quản lý góp ý & khiếu nại</h2>
        <div class="badge bg-primary fs-6">{{ $feedbacks->total() }} góp ý</div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        @forelse($feedbacks as $fb)
            <div class="col-lg-6 col-xl-4">
                <div class="card h-100 shadow-sm border-0 {{ $fb->status == 'new' ? 'border-start border-danger border-4' : '' }}">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-user-circle text-primary me-2"></i>
                            <strong>{{ $fb->name }}</strong>
                        </div>
                        <small class="text-muted">{{ $fb->created_at->format('d/m/Y H:i') }}</small>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title text-truncate mb-2">{{ $fb->subject }}</h6>
                        <p class="card-text text-muted small mb-3">{{ Str::limit($fb->message, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge {{ $fb->status == 'new' ? 'bg-danger' : ($fb->status == 'in_progress' ? 'bg-warning text-dark' : 'bg-success') }}">
                                @if($fb->status == 'new')
                                    <i class="fas fa-exclamation-circle me-1"></i>Mới
                                @elseif($fb->status == 'in_progress')
                                    <i class="fas fa-clock me-1"></i>Đang xử lý
                                @else
                                    <i class="fas fa-check-circle me-1"></i>Đã xử lý
                                @endif
                            </span>
                            <small class="text-muted"><i class="fas fa-tag me-1"></i>{{ $fb->type }}</small>
                        </div>
                        @if($fb->images && count($fb->images) > 0)
                            <div class="mb-3">
                                <small class="text-info"><i class="fas fa-images me-1"></i>{{ count($fb->images) }} ảnh đính kèm</small>
                            </div>
                        @endif
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.feedbacks.show', $fb->id) }}" class="btn btn-outline-primary btn-sm flex-fill">
                                <i class="fas fa-eye me-1"></i>Xem chi tiết
                            </a>
                            <form action="{{ route('admin.feedbacks.destroy', $fb->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa mục này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="fas fa-trash me-1"></i>Xóa
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent">
                        <small class="text-muted"><i class="fas fa-envelope me-1"></i>{{ $fb->email }}</small>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Không có góp ý nào</h5>
                        <p class="text-muted">Hiện tại chưa có góp ý hoặc khiếu nại nào từ khách hàng.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $feedbacks->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
