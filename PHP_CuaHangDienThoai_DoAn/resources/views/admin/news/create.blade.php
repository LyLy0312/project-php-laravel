@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-5">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 text-dark mb-1">Tạo tin tức mới</h1>
            <p class="text-muted mb-0">Thêm bài viết tin tức mới cho website</p>
        </div>
        <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Quay lại danh sách
        </a>
    </div>

    <!-- Error Messages -->
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h6 class="alert-heading mb-2">
                <i class="fas fa-exclamation-triangle me-2"></i>Vui lòng kiểm tra lại thông tin
            </h6>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Create Form -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-4">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-plus-circle text-primary me-2"></i>Thông tin bài viết
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" id="newsForm">
                        @csrf

                        <!-- Title -->
                        <div class="mb-4">
                            <label for="title" class="form-label fw-semibold">
                                Tiêu đề <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="title"
                                   name="title"
                                   class="form-control form-control-lg @error('title') is-invalid @enderror"
                                   value="{{ old('title') }}"
                                   placeholder="Nhập tiêu đề bài viết..."
                                   required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Excerpt -->
                        <div class="mb-4">
                            <label for="excerpt" class="form-label fw-semibold">
                                Tóm tắt <span class="text-muted">(khuyến nghị)</span>
                            </label>
                            <textarea id="excerpt"
                                      name="excerpt"
                                      class="form-control @error('excerpt') is-invalid @enderror"
                                      rows="3"
                                      placeholder="Viết một đoạn tóm tắt ngắn gọn về nội dung bài viết...">{{ old('excerpt') }}</textarea>
                            <div class="form-text">Tóm tắt sẽ hiển thị trong danh sách tin tức và kết quả tìm kiếm</div>
                            @error('excerpt')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Content -->
                        <div class="mb-4">
                            <label for="content" class="form-label fw-semibold">
                                Nội dung <span class="text-danger">*</span>
                            </label>
                            <textarea id="content"
                                      name="content"
                                      class="form-control @error('content') is-invalid @enderror"
                                      rows="12"
                                      placeholder="Viết nội dung bài viết...">{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Image Upload -->
                        <div class="mb-4">
                            <label for="image" class="form-label fw-semibold">
                                Ảnh đại diện <span class="text-muted">(khuyến nghị)</span>
                            </label>
                            <input type="file"
                                   id="image"
                                   name="image"
                                   class="form-control @error('image') is-invalid @enderror"
                                   accept="image/*">
                            <div class="form-text">
                                Chọn ảnh có định dạng JPG, PNG, GIF. Kích thước tối đa 2MB.
                            </div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <!-- Image Preview -->
                            <div id="imagePreview" class="mt-3" style="display: none;">
                                <div class="border rounded p-2 bg-light">
                                    <img id="previewImg" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                                </div>
                            </div>
                        </div>

                        <!-- Publish Settings -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Trạng thái xuất bản</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               id="is_published"
                                               name="is_published"
                                               value="1"
                                               {{ old('is_published') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_published">
                                            <span class="fw-semibold">Xuất bản ngay</span>
                                            <br><small class="text-muted">Nếu không chọn, bài viết sẽ được lưu dưới dạng bản nháp</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="published_at" class="form-label fw-semibold">
                                        Thời gian xuất bản <span class="text-muted">(tùy chọn)</span>
                                    </label>
                                    <input type="datetime-local"
                                           id="published_at"
                                           name="published_at"
                                           class="form-control @error('published_at') is-invalid @enderror"
                                           value="{{ old('published_at') }}">
                                    <div class="form-text">
                                        Để trống để xuất bản ngay lập tức hoặc chọn thời gian cụ thể
                                    </div>
                                    @error('published_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 pt-3 border-top">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Lưu bài viết
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-lg" onclick="resetForm()">
                                <i class="fas fa-undo me-2"></i>Đặt lại
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Tips Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light border-0">
                    <h6 class="mb-0 fw-semibold">
                        <i class="fas fa-lightbulb text-warning me-2"></i>Mẹo viết bài
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0 small">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Tiêu đề nên ngắn gọn, hấp dẫn và chứa từ khóa chính
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Tóm tắt nên dưới 160 ký tự để tối ưu SEO
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Sử dụng hình ảnh chất lượng cao, có độ phân giải tốt
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Kiểm tra chính tả và ngữ pháp trước khi xuất bản
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Preview Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h6 class="mb-0 fw-semibold">
                        <i class="fas fa-eye text-info me-2"></i>Xem trước
                    </h6>
                </div>
                <div class="card-body">
                    <p class="small text-muted mb-3">
                        Bài viết của bạn sẽ hiển thị như thế nào trên trang tin tức:
                    </p>
                    <div class="border rounded p-3 bg-light">
                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-secondary rounded me-2" style="width: 40px; height: 40px;"></div>
                            <div>
                                <div class="fw-semibold small">Tiêu đề bài viết</div>
                                <div class="text-muted small">Ngày đăng • Tác giả</div>
                            </div>
                        </div>
                        <p class="small text-muted mb-2">
                            Tóm tắt nội dung bài viết sẽ hiển thị ở đây...
                        </p>
                        <div class="small text-primary">Đọc thêm →</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
}

.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

.btn {
    transition: all 0.2s ease;
}

.btn:hover {
    transform: translateY(-1px);
}

#imagePreview img {
    transition: transform 0.2s ease;
}

#imagePreview img:hover {
    transform: scale(1.05);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image preview
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');

    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                imagePreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            imagePreview.style.display = 'none';
        }
    });

    // Auto-resize textarea
    const textareas = document.querySelectorAll('textarea');
    textareas.forEach(textarea => {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
    });
});

function resetForm() {
    if (confirm('Bạn có chắc chắn muốn đặt lại toàn bộ form?')) {
        document.getElementById('newsForm').reset();
        document.getElementById('imagePreview').style.display = 'none';
    }
}
</script>
@endsection
