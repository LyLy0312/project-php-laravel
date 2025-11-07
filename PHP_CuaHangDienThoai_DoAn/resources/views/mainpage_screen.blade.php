@extends('layouts.main')

@section('content')
<main class="main-content">

    <!-- Giới thiệu -->
    <div class="intro">
        <div class="intro-content">
            <h1 class="brand-title">
                <span class="icon">📱</span>
                <span class="brand-name">MaiCo</span>
                <span class="brand-tag">Technology</span>
            </h1>
            <p class="brand-subtitle">Điện thoại, phụ kiện và thiết bị công nghệ chính hãng</p>
        </div>
    </div>

    <!-- Banner -->
    <div class="intro-banner">
        <div class="banner-content">
            <div class="slides">
                @forelse($banners as $index => $banner)
                    <div class="slide {{ $index === 0 ? 'active' : '' }}">
                        <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title }}" class="banner-img">
                        <div class="banner-text">
                            <h2>{{ $banner->title }}</h2>
                            @if($banner->description)
                                <p>{{ $banner->description }}</p>
                            @endif
                            @if($banner->link)
                                <a href="{{ $banner->link }}" class="btn-banner" target="_blank">Xem ngay</a>
                            @else
                                <a href="#" class="btn-banner">Xem ngay</a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="slide active">
                        <img src="{{ asset('assets/img/cbanner.jpg') }}" alt="Khuyến mãi 1" class="banner-img">
                        <div class="banner-text">
                            <h2>🔥 Siêu khuyến mãi tháng 10 🔥</h2>
                            <p>Giảm giá đến <strong>50%</strong> cho Laptop & Phụ kiện chính hãng!</p>
                            <a href="#" class="btn-banner">Xem ngay</a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($banners->count() > 1)
                <button class="prev-btn"><i class="fas fa-chevron-left"></i></button>
                <button class="next-btn"><i class="fas fa-chevron-right"></i></button>
            @endif
        </div>
    </div>

    <!-- ==============================
         HIỂN THỊ SẢN PHẨM THEO DANH MỤC
    ============================== -->
    @foreach($categories as $category)
    <section style="max-width:1200px; margin:40px auto;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h2 style="font-size:24px; font-weight:bold; color:#0b2c80;">🛒 {{ $category->ten_danh_muc }}</h2>
            <a href="{{ route('category.show', $category->id) }}" 
               style="color:#c21b1b; font-weight:bold; text-decoration:none;">Xem tất cả <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="product-grid"
             style="display:grid; grid-template-columns:repeat(auto-fill, minmax(220px, 1fr)); gap:20px;">
            @forelse($category->products->take(8) as $item)
                <div class="product-card" 
                     style="position:relative; border:1px solid #eee; border-radius:10px; padding:10px; text-align:center; background:white;">

                    <!-- Ảnh sản phẩm -->
                    <a href="{{ route('product.show', $item->id) }}">
                        <img src="{{ asset('assets/img/' . $item->duong_dan) }}" 
                             alt="{{ $item->ten_sp }}" 
                             style="width:70%; height:180px; object-fit:cover; border-radius:8px;">
                    </a>

                    <!-- ❤️ Nút yêu thích -->
                    <button 
                        class="wishlist-btn"
                        data-id="{{ $item->id }}"
                        style="position:absolute; top:8px; right:8px; background:white; border:none; border-radius:50%; width:38px; height:38px; 
                               display:flex; align-items:center; justify-content:center; cursor:pointer; box-shadow:0 2px 6px rgba(0,0,0,0.15);">
                        <i class="fa-solid fa-heart {{ in_array($item->id, session('wishlist', [])) ? 'active' : '' }}"
                           style="color: {{ in_array($item->id, session('wishlist', [])) ? 'red' : '#ccc' }}; font-size:18px;"></i>
                    </button>

                    <h4 style="margin:10px 0; color:#0b2c80;">{{ $item->ten_sp }}</h4>
                    <p style="color:#c21b1b; font-weight:bold;">
                        {{ number_format((float) str_replace(',', '', $item->gia), 0, ',', '.') }} ₫
                    </p>
                    <a href="{{ route('product.show', $item->id) }}" 
                       style="background:#c21b1b; color:white; padding:6px 12px; border-radius:6px; text-decoration:none;">
                       Xem chi tiết
                    </a>
                </div>
            @empty
                <p style="color:#777;">Chưa có sản phẩm nào trong danh mục này.</p>
            @endforelse
        </div>
    </section>
    @endforeach


    <!-- ============================
         PHẦN TIN TỨC
    ============================= -->
    <div class="news-section">
    <!-- 🔹 Tiêu đề khu vực -->
    <div class="news-header">
        <div class="news-header-left">
            <h2 class="news-heading">TIN TỨC</h2>
            <p class="news-subtitle">Cập nhật những tin tức mới nhất từ <span>MaiCo Shop</span></p>
        </div>
        <div class="news-header-right">
            <a href="{{ route('news.index') }}" class="btn-view-all">
                Xem tất cả <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <!-- 🔹 Danh sách tin -->
    <div class="news-container">
        <div class="news-grid">
            @foreach($news as $item)
                <div class="news-card">
                    @if(isset($item->image) && $item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="news-image">
                    @else
                        <img src="{{ asset('assets/img/cbanner.jpg') }}" alt="{{ $item->title ?? 'News' }}" class="news-image">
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
        <button class="nav-btn nav-btn-prev" id="news-prev"><i class="fas fa-chevron-left"></i></button>
        <button class="nav-btn nav-btn-next" id="news-next"><i class="fas fa-chevron-right"></i></button>
    </div>
</div>

<style>
/* ============================= */
/* 🔹 KHU VỰC TIÊU ĐỀ */
/* ============================= */
.news-section {
    margin: 60px auto;
    max-width: 1200px;
    padding: 0 20px;
    background: linear-gradient(180deg, #fff 0%, #f8f9fa 100%);
}

.news-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    flex-wrap: wrap;
    margin-bottom: 30px;
}

.news-heading {
    font-size: 32px;
    font-weight: 800;
    color: #dc3545;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
    position: relative;
}

.news-heading::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: -6px;
    width: 60px;
    height: 4px;
    background: #dc3545;
    border-radius: 3px;
}

.news-subtitle {
    color: #6c757d;
    font-size: 16px;
    margin: 0;
}

.news-subtitle span {
    color: #dc3545;
    font-weight: 600;
}

/* 🔹 Nút "Xem tất cả" */
.btn-view-all {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #dc3545;
    color: white;
    padding: 10px 20px;
    border-radius: 25px;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-view-all:hover {
    background: #b02a37;
    transform: translateX(3px);
    box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
}

/* 🔹 Lưới tin */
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
}

.news-content {
    padding: 15px;
}

.news-title {
    font-size: 17px;
    font-weight: 600;
    color: #333;
    margin-bottom: 10px;
}

.news-link {
    text-decoration: none;
    color: inherit;
}

.news-link:hover {
    color: #dc3545;
}

/* 🔹 Nút điều hướng */
.nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: white;
    border: 2px solid #e9ecef;
    width: 45px;
    height: 45px;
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
    background: #fff;
    border-color: #dc3545;
    color: #dc3545;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}

.nav-btn-prev { left: 0; }
.nav-btn-next { right: 0; }

/* 🔹 Responsive */
@media (max-width: 768px) {
    .news-heading { font-size: 26px; }
    .news-subtitle { font-size: 14px; }
    .btn-view-all { font-size: 13px; padding: 8px 16px; }
    .news-card { flex: 0 0 250px; }
}
</style>


</main>
@endsection


@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- ❤️ SCRIPT YÊU THÍCH -->
<script>
$(document).on('click', '.wishlist-btn', function(e) {
    e.preventDefault();
    const productId = $(this).data('id');
    const icon = $(this).find('i');

    @if(!Auth::check())
        // nếu chưa đăng nhập
        window.location.href = "{{ route('login') }}";
    @else
        $.ajax({
            url: "{{ route('wishlist.toggle') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                product_id: productId
            },
            success: function(res) {
                if (res.status === 'added') {
                    icon.css('color', 'red');
                } else {
                    icon.css('color', '#ccc');
                }
            }
        });
    @endif
});
</script>

<!-- 🎞️ SCRIPT SLIDE BANNER -->
<script>
document.addEventListener("DOMContentLoaded", () => {
  const slides = document.querySelectorAll('.slide');
  const nextBtn = document.querySelector('.next-btn');
  const prevBtn = document.querySelector('.prev-btn');
  let current = 0;

  const showSlide = index => {
    slides.forEach(slide => slide.classList.remove('active'));
    slides[index].classList.add('active');
  };

  const nextSlide = () => {
    current = (current + 1) % slides.length;
    showSlide(current);
  };

  const prevSlide = () => {
    current = (current - 1 + slides.length) % slides.length;
    showSlide(current);
  };

  nextBtn?.addEventListener('click', nextSlide);
  prevBtn?.addEventListener('click', prevSlide);
  setInterval(nextSlide, 5000);
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const grid = document.querySelector(".news-grid");
    const prevBtn = document.getElementById("news-prev");
    const nextBtn = document.getElementById("news-next");

    if (!grid || !prevBtn || !nextBtn) return; // tránh lỗi khi thiếu phần tử

    const cardWidth = document.querySelector(".news-card")?.offsetWidth || 320;
    const scrollStep = cardWidth + 15; // khoảng cách mỗi lần cuộn

    // 👉 Cập nhật trạng thái nút (ẩn/hiện hoặc mờ đi)
    function updateButtons() {
        const scrollLeft = grid.scrollLeft;
        const maxScroll = grid.scrollWidth - grid.clientWidth;

        // làm mờ nút khi tới biên
        prevBtn.style.opacity = scrollLeft <= 0 ? "0.4" : "1";
        nextBtn.style.opacity = scrollLeft >= maxScroll - 5 ? "0.4" : "1";

        // bật/tắt pointer events
        prevBtn.style.pointerEvents = scrollLeft <= 0 ? "none" : "auto";
        nextBtn.style.pointerEvents = scrollLeft >= maxScroll - 5 ? "none" : "auto";
    }

    // 👉 Sự kiện click nút
    prevBtn.addEventListener("click", () => {
        grid.scrollBy({ left: -scrollStep, behavior: "smooth" });
    });

    nextBtn.addEventListener("click", () => {
        grid.scrollBy({ left: scrollStep, behavior: "smooth" });
    });

    // 👉 Cập nhật khi người dùng cuộn bằng chuột / cảm ứng
    grid.addEventListener("scroll", updateButtons);

    // 👉 Cập nhật lại khi thay đổi kích thước cửa sổ
    window.addEventListener("resize", updateButtons);

    // 👉 Khởi tạo ban đầu
    updateButtons();
});
</script>

@endpush
