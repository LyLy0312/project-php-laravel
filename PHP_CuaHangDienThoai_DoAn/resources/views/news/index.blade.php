@extends('layouts.main')

@section('content')
<div class="news-page">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <!-- Page Header -->
                <div class="page-header">
                    <div class="header-content">
                        <div class="header-icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <h1 class="page-title">Tin tức</h1>
                        <p class="page-subtitle">Cập nhật những tin tức mới nhất về công nghệ, sản phẩm và dịch vụ từ MaiCo Shop</p>
                    </div>
                </div>

                <!-- News Grid -->
                <div class="news-grid">
                    @forelse($news as $item)
                        <article class="news-item">
                            <!-- Image Container -->
                            <div class="news-image">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}"
                                         alt="{{ $item->title }}"
                                         class="news-img">
                                @else
                                    <img src="{{ asset('assets/img/cbanner.jpg') }}"
                                         alt="{{ $item->title }}"
                                         class="news-img">
                                @endif

                                <!-- Status Badge -->
                                @if($item->is_published)
                                    <div class="status-badge published">
                                        <i class="fas fa-check-circle"></i>
                                        Đã xuất bản
                                    </div>
                                @else
                                    <div class="status-badge draft">
                                        <i class="fas fa-edit"></i>
                                        Bản nháp
                                    </div>
                                @endif

                                <!-- Overlay -->
                                <div class="news-overlay">
                                    <a href="{{ route('news.show', $item->id) }}" class="read-more-btn">
                                        <i class="fas fa-arrow-right"></i>
                                        Đọc thêm
                                    </a>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="news-content">
                                <div class="news-meta">
                                    <span class="meta-date">
                                        <i class="fas fa-calendar-alt"></i>
                                        {{ $item->published_at?->format('d/m/Y') ?: $item->created_at->format('d/m/Y') }}
                                    </span>
                                    <span class="meta-time">
                                        <i class="fas fa-clock"></i>
                                        {{ $item->published_at?->diffForHumans() ?: $item->created_at->diffForHumans() }}
                                    </span>
                                </div>

                                <h2 class="news-title">
                                    <a href="{{ route('news.show', $item->id) }}">
                                        {{ $item->title }}
                                    </a>
                                </h2>

                                <div class="news-excerpt">
                                    @if($item->excerpt)
                                        <p>{{ Str::limit(strip_tags($item->excerpt), 150) }}</p>
                                    @else
                                        <p>{{ Str::limit(strip_tags($item->content), 150) }}</p>
                                    @endif
                                </div>

                                <div class="news-footer">
                                    <a href="{{ route('news.show', $item->id) }}" class="read-more-link">
                                        <span>Đọc tiếp</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="no-news">
                            <div class="no-news-icon">
                                <i class="fas fa-newspaper"></i>
                            </div>
                            <h3>Chưa có tin tức nào</h3>
                            <p>Hãy quay lại sau để cập nhật những tin tức mới nhất!</p>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($news->hasPages())
                    <div class="pagination-wrapper">
                        {{ $news->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
/* Page Container */
.news-page {
    background: #f8f9fa;
    min-height: 100vh;
    padding: 40px 0 80px;
}

/* Page Header */
.page-header {
    text-align: center;
    margin-bottom: 50px;
    padding: 40px 20px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.header-content {
    max-width: 800px;
    margin: 0 auto;
}

.header-icon {
    font-size: 48px;
    color: #dc3545;
    margin-bottom: 20px;
}

.page-title {
    font-size: clamp(2.5rem, 5vw, 3.5rem);
    font-weight: 700;
    color: #212529;
    margin-bottom: 15px;
    letter-spacing: -1px;
}

.page-subtitle {
    font-size: 18px;
    color: #6c757d;
    line-height: 1.6;
    margin: 0;
}

/* News Grid */
.news-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 50px;
}

/* News Item */
.news-item {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
}

.news-item:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
}

/* News Image */
.news-image {
    position: relative;
    height: 220px;
    overflow: hidden;
}

.news-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.news-item:hover .news-img {
    transform: scale(1.1);
}

/* Status Badge */
.status-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 5px;
    z-index: 2;
}

.status-badge.published {
    background: #28a745;
    color: white;
}

.status-badge.draft {
    background: #6c757d;
    color: white;
}

/* News Overlay */
.news-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(220, 53, 69, 0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.news-item:hover .news-overlay {
    opacity: 1;
}

.read-more-btn {
    background: white;
    color: #dc3545;
    padding: 12px 24px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.read-more-btn:hover {
    background: #f8f9fa;
    color: #b02a37;
    transform: scale(1.05);
}

/* News Content */
.news-content {
    padding: 25px;
}

.news-meta {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
    flex-wrap: wrap;
}

.meta-date,
.meta-time {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: #6c757d;
    font-weight: 500;
}

.news-title {
    font-size: 18px;
    font-weight: 600;
    color: #212529;
    margin-bottom: 15px;
    line-height: 1.4;
}

.news-title a {
    color: inherit;
    text-decoration: none;
    transition: color 0.3s ease;
}

.news-title a:hover {
    color: #dc3545;
}

.news-excerpt {
    margin-bottom: 20px;
}

.news-excerpt p {
    color: #6c757d;
    line-height: 1.6;
    margin: 0;
    font-size: 14px;
}

.news-footer {
    border-top: 1px solid #e9ecef;
    padding-top: 20px;
}

.read-more-link {
    color: #dc3545;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.read-more-link:hover {
    color: #b02a37;
    transform: translateX(5px);
}

/* No News State */
.no-news {
    grid-column: 1 / -1;
    text-align: center;
    padding: 80px 20px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.no-news-icon {
    font-size: 64px;
    color: #dee2e6;
    margin-bottom: 20px;
}

.no-news h3 {
    color: #212529;
    font-weight: 600;
    margin-bottom: 10px;
}

.no-news p {
    color: #6c757d;
    margin: 0;
}

/* Pagination */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 50px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .news-page {
        padding: 20px 0 60px;
    }

    .page-header {
        margin-bottom: 30px;
        padding: 30px 20px;
    }

    .page-title {
        font-size: 2rem;
    }

    .page-subtitle {
        font-size: 16px;
    }

    .news-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .news-image {
        height: 200px;
    }

    .news-content {
        padding: 20px;
    }

    .news-title {
        font-size: 16px;
    }

    .news-meta {
        gap: 10px;
    }
}

@media (max-width: 576px) {
    .news-content {
        padding: 15px;
    }

    .news-title {
        font-size: 15px;
    }

    .news-excerpt p {
        font-size: 13px;
    }
}
</style>
@endsection
