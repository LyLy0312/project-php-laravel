@extends('layouts.main')

@section('content')
<div class="about-wrapper">
    <!-- 🔹 Banner -->
    <section class="about-hero">
        <div class="hero-content">
            <h1 class="hero-title">Giới thiệu về <span>MaiCo Shop</span></h1>
            <p class="hero-subtitle">Nơi hội tụ công nghệ – Phục vụ tận tâm – Chính hãng 100%</p>
            <a href="#about" class="hero-btn">Khám phá ngay</a>
        </div>
    </section>

    <!-- 🔹 Về chúng tôi -->
    <section class="about-section fade-in" id="about">
        <h2 class="section-title">Về chúng tôi</h2>
        <p class="section-text">
            <strong>MaiCo</strong> là cửa hàng công nghệ uy tín tại TP. Hồ Chí Minh, chuyên cung cấp các sản phẩm điện thoại, laptop,
            phụ kiện và thiết bị thông minh chính hãng. Với mong muốn trở thành người bạn đồng hành tin cậy của khách hàng,
            chúng tôi cam kết mang đến những sản phẩm chất lượng cao cùng dịch vụ chăm sóc tận tâm.
        </p>
        <p class="section-text">
            Tại MaiCo, mỗi sản phẩm không chỉ là món hàng, mà là sự gửi gắm niềm tin và trách nhiệm. 
            Chúng tôi hiểu rằng công nghệ là một phần trong cuộc sống hiện đại, và sứ mệnh của chúng tôi 
            là giúp bạn tiếp cận nó dễ dàng, nhanh chóng và đáng tin cậy nhất.
        </p>
    </section>

    <!-- 🔹 Sứ mệnh & Giá trị -->
    <section class="about-section highlight fade-in">
        <div class="about-grid">
            <div class="grid-item">
                <i class="fas fa-bullseye icon"></i>
                <h3>Sứ mệnh</h3>
                <p>MaiCo mong muốn trở thành cầu nối giữa con người và công nghệ, mang đến những sản phẩm chất lượng,
                   giá cả hợp lý và dịch vụ tận tâm. Chúng tôi không chỉ bán hàng, mà còn lan tỏa giá trị sống hiện đại,
                   sáng tạo và tiện ích đến từng khách hàng.</p>
            </div>
            <div class="grid-item">
                <i class="fas fa-lightbulb icon"></i>
                <h3>Tầm nhìn</h3>
                <p>Hướng đến việc trở thành cửa hàng công nghệ hàng đầu tại Việt Nam – nơi khách hàng luôn nghĩ đến đầu tiên
                   khi muốn mua sắm sản phẩm chính hãng, dịch vụ chuyên nghiệp và trải nghiệm tuyệt vời. MCShop không chỉ là nơi bán hàng,
                   mà còn là thương hiệu được yêu mến và tin tưởng.</p>
            </div>
            <div class="grid-item">
                <i class="fas fa-heart icon"></i>
                <h3>Giá trị cốt lõi</h3>
                <p>Chúng tôi lấy <strong>Khách hàng làm trung tâm</strong>, lấy <strong>Chính trực và Tận tâm</strong> làm nền tảng phát triển.
                   Mỗi thành viên MCShop luôn nỗ lực sáng tạo không ngừng để mang đến trải nghiệm tốt nhất cho người dùng Việt.</p>
            </div>
        </div>
    </section>

    <!-- 🔹 Cửa hàng chính -->
    <section class="about-section fade-in">
        <h2 class="section-title">Cửa hàng chính của chúng tôi</h2>
        <p class="section-text">
            MaiCo hiện có cửa hàng chính đặt tại <strong>140 Lê Trọng Tấn, Tây Thạnh, Quận Tân Phú, TP.HCM</strong> – 
            vị trí thuận tiện để khách hàng dễ dàng ghé thăm, trải nghiệm sản phẩm và nhận được tư vấn chuyên nghiệp từ đội ngũ nhân viên tận tâm.
        </p>

        <div class="branch-map">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.057272809935!2d106.62625947423945!3d10.806925558632095!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752be27ea41e05%3A0xfa77697a39f13ab0!2zMTQwIEzDqiBUcuG7jW5nIFThuqVuLCBUw6J5IFRo4bqhbmgsIFTDom4gUGjDuiwgVGjDoG5oIHBo4buRIEjhu5MgQ2jDrSBNaW5oIDcwMDAwMCwgVmnhu4d0IE5hbQ!5e0!3m2!1svi!2s!4v1762337299148!5m2!1svi!2s" 
                width="100%" height="420" style="border:0;border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);" 
                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">

            </iframe>
            
        </div>

        <div class="store-info">
            <div class="store-item"><i class="fas fa-map-marker-alt"></i> 140 Lê Trọng Tấn, Tây Thạnh, Tân Phú, TP.HCM</div>
            <div class="store-item"><i class="fas fa-phone"></i> Hotline: <strong>1900 232 460</strong></div>
            <div class="store-item"><i class="fas fa-envelope"></i> Email: <strong>hltd@mcshop.vn</strong></div>
            <div class="store-item"><i class="fas fa-clock"></i> Giờ mở cửa: <strong>8:00 - 21:30</strong></div>
        </div>
    </section>

    <!-- 🔹 Góp ý / Khiếu nại -->
    <section class="about-section contact fade-in">
        <h2 class="section-title">Góp ý & Khiếu nại</h2>
        <p class="section-text">Chúng tôi luôn trân trọng mọi phản hồi từ khách hàng để hoàn thiện hơn mỗi ngày.</p>
        <a href="{{ route('feedback.index') }}" class="contact-btn">Gửi góp ý ngay</a>
    </section>
</div>

<style>
.about-wrapper {
    font-family: 'Poppins', 'Montserrat', sans-serif;
    background: #fff;
    color: #333;
    overflow-x: hidden;
}

/* ===== HERO ===== */
.about-hero {
    background: linear-gradient(135deg, #ea6666 0%, #c12b2b 100%);
    color: white;
    text-align: center;
    padding: 120px 20px;
    margin-top: 30px; /* 👈 Tạo khoảng cách với header */
    border-radius: 0 0 40px 40px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
.hero-title {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 15px;
    
}
.hero-title span { color: #ffe600; }
.hero-subtitle {
    font-size: 1.3rem;
    margin-bottom: 30px;
    opacity: 0.95;
}
.hero-btn {
    background: #fff;
    color: #b80000;
    padding: 12px 30px;
    border-radius: 25px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
}
.hero-btn:hover {
    background: #ffe600;
    color: #b80000;
    transform: scale(1.05);
}

/* ===== SECTION ===== */
.about-section {
    max-width: 1100px;
    margin: 70px auto;
    padding: 40px 20px;
    text-align: center;
    border-radius: 15px;
    background: #f8f9fa;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}
.highlight {
    background: linear-gradient(180deg, #fff 0%, #ffe6e6 100%);
}
.section-title {
    font-size: 2.1rem;
    font-weight: 700;
    color: #c21b1b;
    position: relative;
    margin-bottom: 20px;
}
.section-title::after {
    content: '';
    display: block;
    width: 60px;
    height: 4px;
    background: #c21b1b;
    margin: 10px auto;
    border-radius: 2px;
}
.section-text {
    font-size: 1.1rem;
    line-height: 1.8;
    max-width: 900px;
    margin: 0 auto 20px;
}

/* ===== GRID ===== */
.about-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
}
.grid-item {
    background: white;
    padding: 30px;
    border-radius: 15px;
    width: 320px;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.grid-item:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}
.grid-item .icon {
    font-size: 2.8rem;
    color: #c21b1b;
    margin-bottom: 15px;
}

/* ===== STORE INFO ===== */
.store-info {
    margin-top: 30px;
    display: grid;
    gap: 10px;
    justify-content: center;
}
.store-item {
    font-size: 1.05rem;
    color: #444;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}
.store-item i {
    color: #c21b1b;
}

/* ===== CONTACT ===== */
.contact-btn {
    display: inline-block;
    background: #c21b1b;
    color: white;
    padding: 14px 32px;
    border-radius: 30px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
}
.contact-btn:hover {
    background: #a10f0f;
    transform: translateY(-3px);
}

/* ===== ANIMATION ===== */
.fade-in {
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInUp 0.8s ease-out forwards;
}
@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endsection
