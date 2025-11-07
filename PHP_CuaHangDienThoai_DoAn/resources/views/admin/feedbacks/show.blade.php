@extends('layouts.admin')

@section('title', 'Chi tiết góp ý')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary mb-0"><i class="fas fa-comment-dots me-2"></i>Chi tiết góp ý / khiếu nại</h2>
        <a href="{{ route('admin.feedbacks.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Quay lại danh sách
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-envelope-open-text me-2"></i>{{ $feedback->subject }}</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-user-circle text-primary me-2"></i>
                                <strong>{{ $feedback->name }}</strong>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-envelope text-muted me-2"></i>
                                <small class="text-muted">{{ $feedback->email }}</small>
                            </div>
                            @if($feedback->phone)
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-phone text-muted me-2"></i>
                                    <small class="text-muted">{{ $feedback->phone }}</small>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-6 text-end">
                            <div class="mb-2">
                                <i class="fas fa-calendar-alt text-muted me-1"></i>
                                <small class="text-muted">{{ $feedback->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            <div class="mb-2">
                                <i class="fas fa-tag text-muted me-1"></i>
                                <span class="badge bg-light text-dark">{{ $feedback->type }}</span>
                            </div>
                            <div>
                                <span class="badge {{ $feedback->status == 'new' ? 'bg-danger' : ($feedback->status == 'in_progress' ? 'bg-warning text-dark' : 'bg-success') }} fs-6">
                                    @if($feedback->status == 'new')
                                        <i class="fas fa-exclamation-circle me-1"></i>Mới
                                    @elseif($feedback->status == 'in_progress')
                                        <i class="fas fa-clock me-1"></i>Đang xử lý
                                    @else
                                        <i class="fas fa-check-circle me-1"></i>Đã xử lý
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <h6 class="text-primary mb-3"><i class="fas fa-quote-left me-1"></i>Nội dung góp ý:</h6>
                        <div class="bg-light p-3 rounded">{{ nl2br(e($feedback->message)) }}</div>
                    </div>
                    @if($feedback->images && count($feedback->images) > 0)
                        <hr>
                        <div>
                            <h6 class="text-info mb-3"><i class="fas fa-images me-1"></i>Ảnh đính kèm:</h6>
                            <div class="row g-2">
                                @foreach($feedback->images as $image)
                                    <div class="col-md-4 col-sm-6">
                                        <a href="{{ asset('storage/' . $image) }}" target="_blank" class="d-block">
                                            <img src="{{ asset('storage/' . $image) }}" alt="Feedback image" class="img-fluid rounded shadow-sm" style="width: 100%; height: 150px; object-fit: cover;">
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @if($feedback->admin_reply)
                        <hr>
                        <div>
                            <h6 class="text-success mb-3"><i class="fas fa-reply me-1"></i>Phản hồi của Admin:</h6>
                            <div class="bg-success bg-opacity-10 p-3 rounded border-start border-success border-4">{{ nl2br(e($feedback->admin_reply)) }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0"><i class="fas fa-edit me-2"></i>Cập nhật trạng thái</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.feedbacks.update', $feedback->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="status" class="form-label fw-bold">Trạng thái</label>
                            <select name="status" id="status" class="form-select form-select-lg">
                                <option value="new" {{ $feedback->status == 'new' ? 'selected' : '' }}>🔴 Mới</option>
                                <option value="in_progress" {{ $feedback->status == 'in_progress' ? 'selected' : '' }}>🟡 Đang xử lý</option>
                                <option value="resolved" {{ $feedback->status == 'resolved' ? 'selected' : '' }}>🟢 Đã xử lý</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="admin_reply" class="form-label fw-bold">Phản hồi của Admin</label>
                            <textarea name="admin_reply" id="admin_reply" rows="6" class="form-control" placeholder="Nhập phản hồi của bạn...">{{ old('admin_reply', $feedback->admin_reply) }}</textarea>
                            <div class="form-text">Để trống nếu không muốn phản hồi.</div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" value="1" id="send_email" name="send_email" checked>
                            <label class="form-check-label" for="send_email">
                                <strong>Gửi email thông báo cho khách hàng</strong>
                            </label>
                            <div class="form-text">Hệ thống sẽ gửi email chỉ khi có nội dung phản hồi mới.</div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Lưu thay đổi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
