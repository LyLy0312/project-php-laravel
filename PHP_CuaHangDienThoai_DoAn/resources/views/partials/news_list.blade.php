
<div class="news-container">
    <div class="news-grid">
        @foreach($news as $item)
            <div class="news-card">
                @if(isset($item->image) && $item->image)
                    <img src="{{ asset('storage/' . $item->image) }}"
                         alt="{{ $item->title }}"
                         class="news-image">
                @elseif(isset($item['image']) && $item['image'])
                    <img src="{{ asset('assets/img/news/' . $item['image']) }}"
                         alt="{{ $item['title'] ?? 'News' }}"
                         class="news-image">
                @else
                    <img src="{{ asset('assets/img/cbanner.jpg') }}"
                         alt="{{ $item->title ?? 'News' }}"
                         class="news-image">
                @endif
                <div class="news-content">
                    <h3 class="news-title">
                        @if(isset($item->id))
                            <a href="{{ route('news.show', $item->id) }}" class="news-link">{{ $item->title }}</a>
                        @else
                            {{ $item['title'] ?? 'Untitled' }}
                        @endif
                    </h3>
                    <p class="news-excerpt">{{ Str::limit(strip_tags($item->excerpt ?? $item->content ?? ''), 120) }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Navigation Buttons -->
    <button class="nav-btn nav-btn-prev" id="news-prev">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button class="nav-btn nav-btn-next" id="news-next">
        <i class="fas fa-chevron-right"></i>
    </button>
</div>

<style>
.news-container {
    position: relative;
    max-width: 100%;
    overflow: visible;
    padding: 0 40px;
}

.news-grid {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding-bottom: 20px;
    scrollbar-width: none;
    -ms-overflow-style: none;
    scroll-snap-type: x mandatory;
    z-index: 1;
}

.news-grid::-webkit-scrollbar {
    display: none;
}

.news-card {
    flex: 0 0 290px;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
    scroll-snap-align: start;
}

.news-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.news-image {
    width: 100%;
    height: 150px;
    object-fit: cover;
    display: block;
}

.news-content {
    padding: 10px;
}

.news-title {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin: 0 0 12px 0;
    line-height: 1.4;
}

.news-link {
    color: inherit;
    text-decoration: none;
    transition: color 0.3s ease;
}

.news-link:hover {
    color: #dc3545;
}

.news-excerpt {
    color: #666;
    font-size: 14px;
    line-height: 1.5;
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.95);
    border: 2px solid #e9ecef;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    z-index: 20;
    color: #495057;
}

.nav-btn:hover {
    background: white;
    border-color: #dc3545;
    color: #dc3545;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}

.nav-btn-prev {
    left: 0;
}

.nav-btn-next {
    right: 0;
}

.nav-btn i {
    font-size: 18px;
}

/* Responsive */
@media (max-width: 768px) {
    .news-card {
        flex: 0 0 250px;
    }

    .news-content {
        padding: 15px;
    }

    .news-title {
        font-size: 16px;
    }

    .nav-btn {
        width: 40px;
        height: 40px;
    }

    .nav-btn-prev {
        left: 0;
    }

    .nav-btn-next {
        right: 0;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const grid = document.querySelector('.news-grid');
    const prevBtn = document.getElementById('news-prev');
    const nextBtn = document.getElementById('news-next');

    if (!grid || !prevBtn || !nextBtn) return;

    function updateButtons() {
        const scrollLeft = grid.scrollLeft;
        const maxScroll = grid.scrollWidth - grid.clientWidth;

        prevBtn.style.opacity = scrollLeft <= 0 ? '0.4' : '1';
        nextBtn.style.opacity = scrollLeft >= maxScroll - 10 ? '0.4' : '1';
    }

    prevBtn.addEventListener('click', () => {
        grid.scrollBy({ left: -340, behavior: 'smooth' });
    });

    nextBtn.addEventListener('click', () => {
        grid.scrollBy({ left: 340, behavior: 'smooth' });
    });

    grid.addEventListener('scroll', updateButtons);
    window.addEventListener('resize', updateButtons);

    // Khởi động ban đầu
    updateButtons();
});
</script>

