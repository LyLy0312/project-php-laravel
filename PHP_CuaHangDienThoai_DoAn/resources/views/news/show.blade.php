@extends('layouts.main')

@section('content')
<div class="news-article">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="breadcrumb-wrapper">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}">
                                <i class="fas fa-home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('news.index') }}">Tin tức</a>
                        </li>
                        <li class="breadcrumb-item active">{{ Str::limit($item->title, 50) }}</li>
                    </ol>
                </nav>

                <!-- Featured Image -->
                @if($item->image)
                    <div class="featured-image-wrapper">
                        <img src="{{ asset('storage/' . $item->image) }}"
                             alt="{{ $item->title }}"
                             class="featured-image">
                    </div>
                @endif

                <!-- Article Meta -->
                <div class="article-meta">
                    <div class="meta-info">
                        <span class="meta-date">
                            <i class="fas fa-calendar-alt"></i>
                            {{ $item->published_at?->format('d/m/Y') ?: $item->created_at->format('d/m/Y') }}
                        </span>
                        <span class="meta-time">
                            <i class="fas fa-clock"></i>
                            {{ $item->published_at?->diffForHumans() ?: $item->created_at->diffForHumans() }}
                        </span>
                        @if($item->is_published)
                            <span class="badge-published">
                                <i class="fas fa-check-circle"></i> Đã xuất bản
                            </span>
                        @else
                            <span class="badge-draft">
                                <i class="fas fa-edit"></i> Bản nháp
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Article Title -->
                <h1 class="article-title">{{ $item->title }}</h1>

                <!-- Article Excerpt -->
                @if($item->excerpt)
                    <div class="article-excerpt">
                        <p>{{ $item->excerpt }}</p>
                    </div>
                @endif

                <!-- Article Content -->
                <div class="article-content">
                    {!! $item->content !!}
                </div>

                <!-- Article Actions -->
                <div class="article-actions">
                    <div class="engagement-section">
                        <p class="engagement-question">Bài viết này hữu ích?</p>
                        <div class="engagement-buttons">
                            <button class="btn-engagement btn-like">
                                <i class="fas fa-thumbs-up"></i>
                                Có ích
                            </button>
                            <button class="btn-engagement btn-dislike">
                                <i class="fas fa-thumbs-down"></i>
                                Không hữu ích
                            </button>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <button class="btn-action btn-share">
                            <i class="fas fa-share"></i>
                            Chia sẻ
                        </button>
                        <a href="{{ route('news.index') }}" class="btn-action btn-back">
                            <i class="fas fa-arrow-left"></i>
                            Quay lại tin tức
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Page Container */
.news-article {
    background: #f8f9fa;
    min-height: 100vh;
    padding: 20px 0 60px;
}

/* Breadcrumb */
/* .breadcrumb-wrapper {
    margin-bottom: 30px;
    background: white;
    padding: 15px 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
} */

/* .breadcrumb {
    background: transparent;
    padding: 0;
    margin: 0;
    font-size: 14px;
} */

/* .breadcrumb-item a {
    color: #6c757d;
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb-item a:hover {
    color: #dc3545;
}

.breadcrumb-item.active {
    color: #495057;
    font-weight: 500;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    color: #adb5bd;
    font-weight: bold;
} */

/* Featured Image */
.featured-image-wrapper {
    margin-bottom: 30px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    width: 100%;
    height: 350px; /* bạn có thể chỉnh 250–400 tùy ý */
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f5f5f5;
}

.featured-image {
    width: 100%;
    height: 100%;
    object-fit: cover; /* ⚡ Giữ nguyên toàn bộ hình, không cắt */
    transition: transform 0.3s ease;
}

.featured-image:hover {
    transform: scale(1.03);
}

/* Article Meta */
.article-meta {
    margin-bottom: 25px;
}

.meta-info {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.meta-date,
.meta-time {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #6c757d;
    font-size: 14px;
    font-weight: 500;
}

.badge-published,
.badge-draft {
    padding: 4px 12px;
    border-radius: 16px;
    font-size: 11px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-published {
    background: #28a745;
    color: white;
}

.badge-draft {
    background: #6c757d;
    color: white;
}

/* Article Title */
.article-title {
    font-size: clamp(2rem, 4vw, 2.8rem);
    font-weight: 700;
    color: #212529;
    margin-bottom: 20px;
    line-height: 1.3;
    letter-spacing: -0.5px;
}

/* Article Excerpt */
.article-excerpt {
    margin-bottom: 30px;
    padding: 20px;
    background: #f8f9fa;
    border-left: 4px solid #dc3545;
    border-radius: 0 8px 8px 0;
    font-style: italic;
    color: #495057;
    font-size: 16px;
    line-height: 1.6;
}

/* Article Content */
.article-content {
    color: #212529;
    line-height: 1.8;
    font-size: 16px;
}

.article-content h1,
.article-content h2,
.article-content h3,
.article-content h4,
.article-content h5,
.article-content h6 {
    color: #212529;
    font-weight: 600;
    margin-top: 2.5rem;
    margin-bottom: 1.2rem;
    line-height: 1.4;
}

.article-content h1 { font-size: 2.2rem; }
.article-content h2 { font-size: 1.8rem; }
.article-content h3 { font-size: 1.6rem; }
.article-content h4 { font-size: 1.4rem; }
.article-content h5 { font-size: 1.2rem; }
.article-content h6 { font-size: 1.1rem; }

.article-content p {
    margin-bottom: 1.5rem;
    line-height: 1.8;
}

.article-content img {
    border-radius: 8px;
    margin: 2rem 0;
    max-width: 100%;
    height: auto;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.article-content a {
    color: #dc3545;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.article-content a:hover {
    color: #b02a37;
    text-decoration: underline;
}

.article-content strong {
    font-weight: 600;
}

.article-content ul,
.article-content ol {
    margin-bottom: 1.5rem;
    padding-left: 2rem;
}

.article-content li {
    margin-bottom: 0.5rem;
}

.article-content blockquote {
    border-left: 4px solid #dc3545;
    padding-left: 20px;
    margin: 2rem 0;
    font-style: italic;
    color: #6c757d;
    background: rgba(220, 53, 69, 0.03);
    padding: 20px;
    border-radius: 0 8px 8px 0;
}

/* Article Actions */
.article-actions {
    margin-top: 40px;
    padding-top: 30px;
    border-top: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 30px;
    flex-wrap: wrap;
}

.engagement-section {
    flex: 1;
}

.engagement-question {
    font-size: 16px;
    font-weight: 600;
    color: #495057;
    margin-bottom: 15px;
    text-align: center;
}

.engagement-buttons {
    display: flex;
    gap: 12px;
    justify-content: center;
}

.btn-engagement {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border: 2px solid #e9ecef;
    background: white;
    border-radius: 25px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    color: #495057;
}

.btn-engagement:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.btn-like:hover {
    border-color: #28a745;
    color: #28a745;
}

.btn-dislike:hover {
    border-color: #dc3545;
    color: #dc3545;
}

.action-buttons {
    display: flex;
    gap: 12px;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 28px;
    border-radius: 25px;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-share {
    background: #dc3545;
    color: white;
    border: 2px solid #dc3545;
}

.btn-share:hover {
    background: #b02a37;
    border-color: #b02a37;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
}

.btn-back {
    background: white;
    color: #6c757d;
    border: 2px solid #e9ecef;
}

.btn-back:hover {
    background: #f8f9fa;
    border-color: #dee2e6;
    color: #495057;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

/* .breadcrumb {
    list-style: none !important; 
    counter-reset: none !important;
    padding-left: 0 !important;
    margin-bottom: 1rem;
    background: none;
} */

/* === 🔹 Breadcrumb đẹp hơn - hiện đại và rõ cấp bậc === */
.breadcrumb-wrapper {
    margin-bottom: 35px;
    background: #fff;
    padding: 18px 24px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
}

/* Breadcrumb chung */
.breadcrumb {
    background: none;
    padding: 0;
    margin: 0;
    font-size: 15px;
    font-weight: 500;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    list-style: none !important;
}

/* Icon ngôi nhà */
.breadcrumb-item:first-child i {
    font-size: 17px;
    color: #dc3545; /* đỏ thương hiệu */
    background: rgba(220, 53, 69, 0.1);
    padding: 8px;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.breadcrumb-item:first-child a:hover i {
    background: #dc3545;
    color: white;
}

/* Text liên kết */
.breadcrumb-item a {
    color: #6c757d;
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb-item a:hover {
    color: #dc3545;
}

/* Text hiện tại (mục cuối) */
.breadcrumb-item.active {
    color: #212529;
    
}

/* Biểu tượng phân cách */
.breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    color: #adb5bd;
    margin: 0 8px;
    font-weight: bold;
}

/* Responsive */
@media (max-width: 576px) {
    .breadcrumb-wrapper {
        padding: 14px 18px;
    }
    .breadcrumb {
        font-size: 14px;
    }
}

/* .breadcrumb-item + .breadcrumb-item::before {
    content: "" !important; 
} */

/* Responsive Design */
@media (max-width: 768px) {
    .news-article {
        padding: 15px 0 40px;
    }

    .article-title {
        font-size: 1.8rem;
    }

    .article-content h1 { font-size: 1.8rem; }
    .article-content h2 { font-size: 1.6rem; }
    .article-content h3 { font-size: 1.4rem; }

    .article-actions {
        flex-direction: column;
        align-items: stretch;
        gap: 20px;
    }

    .engagement-buttons {
        justify-content: center;
    }

    .action-buttons {
        justify-content: center;
    }

    .meta-info {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
}

@media (max-width: 576px) {
    .article-title {
        font-size: 1.5rem;
    }

    .article-content h1 { font-size: 1.5rem; }
    .article-content h2 { font-size: 1.3rem; }
    .article-content h3 { font-size: 1.2rem; }

    .btn-engagement,
    .btn-action {
        padding: 10px 20px;
        font-size: 13px;
    }

    .breadcrumb-wrapper {
        padding: 12px 15px;
    }
    
}
</style>
@endsection
