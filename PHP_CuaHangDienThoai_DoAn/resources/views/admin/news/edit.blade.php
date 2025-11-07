@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-5">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 text-dark mb-1">Chỉnh sửa tin tức</h1>
            <p class="text-muted mb-0">Cập nhật thông tin bài viết tin tức</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('news.show', $news->id) }}" class="btn btn-outline-info" target="_blank">
                <i class="fas fa-eye me-1"></i>Xem bài viết
            </a>
            <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Quay lại danh sách
            </a>
        </div>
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

    <!-- Edit Form -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-4">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-edit text-primary me-2"></i>Thông tin bài viết
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data" id="newsForm">
                        @csrf
                        @method('PATCH')

                        <!-- Title -->
                        <div class="mb-4">
                            <label for="title" class="form-label fw-semibold">
                                Tiêu đề <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="title"
                                   name="title"
                                   class="form-control form-control-lg @error('title') is-invalid @enderror"
                                   value="{{ old('title', $news->title) }}"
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
                                      placeholder="Viết một đoạn tóm tắt ngắn gọn về nội dung bài viết...">{{ old('excerpt', $news->excerpt) }}</textarea>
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
                                      placeholder="Viết nội dung bài viết...">{{ old('content', $news->content) }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Current Image Display -->
                        @if($news->image)
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Ảnh hiện tại</label>
                                <div class="border rounded p-3 bg-light">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('storage/' . $news->image) }}"
                                             alt="Current image"
                                             class="rounded me-3"
                                             style="width: 80px; height: 60px; object-fit: cover;">
                                        <div class="flex-grow-1">
                                            <small class="text-muted">Ảnh đại diện hiện tại của bài viết</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Image Upload -->
                        <div class="mb-4">
                            <label for="image" class="form-label fw-semibold">
                                Thay đổi ảnh đại diện <span class="text-muted">(tùy chọn)</span>
                            </label>
                            <input type="file"
                                   id="image"
                                   name="image"
                                   class="form-control @error('image') is-invalid @enderror"
                                   accept="image/*">
                            <div class="form-text">
                                Chọn ảnh mới để thay thế. Để trống nếu không muốn thay đổi. Định dạng: JPG, PNG, GIF. Kích thước tối đa 2MB.
                            </div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <!-- Image Preview -->
                            <div id="imagePreview" class="mt-3" style="display: none;">
                                <div class="border rounded p-2 bg-light">
                                    <small class="text-muted d-block mb-2">Ảnh mới sẽ được tải lên:</small>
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
                                               {{ old('is_published', $news->is_published) ? 'checked' : '' }}>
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
                                           value="{{ old('published_at', optional($news->published_at)->format('Y-m-d\TH:i')) }}">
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
                                <i class="fas fa-save me-2"></i>Cập nhật bài viết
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
            <!-- Article Info Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light border-0">
                    <h6 class="mb-0 fw-semibold">
                        <i class="fas fa-info-circle text-info me-2"></i>Thông tin bài viết
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <small class="text-muted d-block">ID bài viết</small>
                            <span class="fw-semibold">#{{ $news->id }}</span>
                        </div>
                        <div class="col-12">
                            <small class="text-muted d-block">Ngày tạo</small>
                            <span class="fw-semibold">{{ $news->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="col-12">
                            <small class="text-muted d-block">Lần cập nhật cuối</small>
                            <span class="fw-semibold">{{ $news->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="col-12">
                            <small class="text-muted d-block">Trạng thái</small>
                            @if($news->is_published)
                                <span class="badge bg-success">Đã xuất bản</span>
                            @else
                                <span class="badge bg-secondary">Bản nháp</span>
                            @endif
                        </div>
                        @if($news->published_at)
                            <div class="col-12">
                                <small class="text-muted d-block">Ngày xuất bản</small>
                                <span class="fw-semibold">{{ $news->published_at->format('d/m/Y H:i') }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tips Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light border-0">
                    <h6 class="mb-0 fw-semibold">
                        <i class="fas fa-lightbulb text-warning me-2"></i>Mẹo chỉnh sửa
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0 small">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Thay đổi tiêu đề có thể ảnh hưởng đến SEO
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Cập nhật tóm tắt để phản ánh nội dung mới
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Kiểm tra lại chính tả và ngữ pháp
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Xem trước bài viết trước khi lưu
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Quick Actions Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h6 class="mb-0 fw-semibold">
                        <i class="fas fa-bolt text-warning me-2"></i>Thao tác nhanh
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button"
                                class="btn btn-outline-primary btn-sm"
                                onclick="togglePublish()">
                            <i class="fas fa-toggle-on me-1"></i>
                            @if($news->is_published) Bỏ xuất bản @else Xuất bản @endif
                        </button>
                        <button type="button"
                                class="btn btn-outline-info btn-sm"
                                onclick="copyUrl()">
                            <i class="fas fa-link me-1"></i>Sao chép URL
                        </button>
                        <a href="{{ route('news.show', $news->id) }}"
                           class="btn btn-outline-success btn-sm"
                           target="_blank">
                            <i class="fas fa-external-link-alt me-1"></i>Xem bài viết
                        </a>
                        <hr class="my-2">
                       <form action="{{ route('admin.news.destroy', $news->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa bài viết này?');">
                           @csrf
                          @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                               <i class="fas fa-trash me-1"></i>Xóa bài viết
                           </button>
                      </form>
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
    if (confirm('Bạn có chắc chắn muốn đặt lại toàn bộ form về trạng thái ban đầu?')) {
        document.getElementById('newsForm').reset();
        document.getElementById('imagePreview').style.display = 'none';
    }
}

function togglePublish() {
    const checkbox = document.getElementById('is_published');
    checkbox.checked = !checkbox.checked;

    // Visual feedback
    const btn = event.target.closest('button');
    const icon = btn.querySelector('i');
    const text = btn.querySelector('span') || btn;

    if (checkbox.checked) {
        icon.className = 'fas fa-toggle-on me-1';
        text.textContent = ' Bỏ xuất bản';
        btn.className = 'btn btn-outline-warning btn-sm';
    } else {
        icon.className = 'fas fa-toggle-off me-1';
        text.textContent = ' Xuất bản';
        btn.className = 'btn btn-outline-primary btn-sm';
    }
}

function copyUrl() {
    const url = '{{ route('news.show', $news->id) }}';
    navigator.clipboard.writeText(url).then(function() {
        // Simple feedback
        const btn = event.target.closest('button');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check me-1"></i>Đã sao chép!';
        btn.classList.remove('btn-outline-info');
        btn.classList.add('btn-success');

        setTimeout(function() {
            btn.innerHTML = originalText;
            btn.classList.remove('btn-success');
            btn.classList.add('btn-outline-info');
        }, 2000);
    });
}
</script>
@endsection
