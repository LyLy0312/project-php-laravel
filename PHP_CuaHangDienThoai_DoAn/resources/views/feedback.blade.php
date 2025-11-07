@extends('layouts.main')

@section('content')
<div class="feedback-container">
    <div class="feedback-header">
        <h1 class="feedback-title">Gửi góp ý & Khiếu nại</h1>
        <p class="feedback-subtitle">Chúng tôi luôn lắng nghe và trân trọng mọi ý kiến từ bạn để cải thiện dịch vụ tốt hơn.</p>
    </div>

    <div class="feedback-content">
        <form method="POST" action="{{ route('feedback.store') }}" enctype="multipart/form-data" class="feedback-form" id="feedbackForm">
            @csrf
            <!-- @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif -->
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @auth
                <div class="form-group">
                    <label for="name">Họ và tên *</label>
                    <input type="text" id="name" name="name" readonly value="{{ Auth::user()->name }}" style="background-color: #f8f9fa;">
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" readonly value="{{ Auth::user()->email }}" style="background-color: #f8f9fa;">
                </div>
            @else
                <div class="form-group">
                    <label for="name">Họ và tên *</label>
                    <input type="text" id="name" name="name" required placeholder="Nhập họ và tên của bạn" value="{{ old('name') }}">
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required placeholder="Nhập địa chỉ email" value="{{ old('email') }}">
                </div>
            @endauth

            <div class="form-group">
                <label for="phone">Số điện thoại</label>
                <input type="tel" id="phone" name="phone" placeholder="Nhập số điện thoại (tùy chọn)" value="{{ old('phone') }}">
            </div>

            <div class="form-group">
                <label for="type">Loại góp ý *</label>
                <select id="type" name="type" required>
                    <option value="">Chọn loại góp ý</option>
                    <option value="gop-y" {{ old('type') == 'gop-y' ? 'selected' : '' }}>Góp ý</option>
                    <option value="khiếu-nại" {{ old('type') == 'khiếu-nại' ? 'selected' : '' }}>Khiếu nại</option>
                    <option value="hỗ-trợ" {{ old('type') == 'hỗ-trợ' ? 'selected' : '' }}>Hỗ trợ kỹ thuật</option>
                    <option value="khác" {{ old('type') == 'khác' ? 'selected' : '' }}>Khác</option>
                </select>
            </div>

            <div class="form-group">
                <label for="subject">Tiêu đề *</label>
                <input type="text" id="subject" name="subject" required placeholder="Nhập tiêu đề góp ý" value="{{ old('subject') }}">
            </div>

            <div class="form-group">
                <label for="message">Nội dung *</label>
                <textarea id="message" name="message" rows="6" required placeholder="Mô tả chi tiết góp ý hoặc khiếu nại của bạn...">{{ old('message') }}</textarea>
            </div>

            <div class="form-group">
                <label for="images">Ảnh đính kèm (nếu có)</label>
                <input type="file" id="images" name="images[]" multiple accept="image/*" class="form-control">
                <small class="form-text text-muted">Chọn tối đa 5 ảnh (JPEG, PNG, JPG, GIF). Mỗi ảnh tối đa 2MB.</small>
            </div>

            <div class="form-group checkbox-group">
                <input type="checkbox" id="agree" name="agree" required>
                <label for="agree">Tôi đồng ý với <a href="#" class="terms-link">chính sách bảo mật</a> của MaiCo Shop</label>
            </div>

            <button type="submit" class="submit-btn">Gửi góp ý</button>
        </form>

        <div class="sidebar">
            <div class="contact-info">
                <h3>Thông tin liên hệ</h3>
                <p>Nếu bạn cần hỗ trợ ngay, hãy liên hệ với chúng tôi qua:</p>
                <div class="contact-details">
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>Hotline: <strong>1900 232 460</strong></span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>Email: <strong>support@mcshop.vn</strong></span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Địa chỉ: 140 Lê Trọng Tấn, Tây Thạnh, Tân Phú, TP.HCM</span>
                    </div>
                </div>
            </div>

            <div class="faq-section">
                <h3>Câu hỏi thường gặp</h3>
                <div class="faq-list">
                    <div class="faq-item">
                        <button class="faq-question">Chính sách bảo hành sản phẩm như thế nào?</button>
                        <div class="faq-answer">
                            <p>MaiCo Shop cung cấp chế độ bảo hành chính hãng 12 tháng cho tất cả sản phẩm điện thoại và phụ kiện. Trong thời gian bảo hành, chúng tôi sẽ sửa chữa miễn phí các lỗi do nhà sản xuất.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question">Thời gian giao hàng là bao lâu?</button>
                        <div class="faq-answer">
                            <p>Thời gian giao hàng từ 1-3 ngày tại khu vực nội thành TP.HCM và 3-7 ngày đối với các tỉnh xa. Chúng tôi cam kết giao hàng đúng hẹn và thông báo kịp thời nếu có thay đổi.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question">Tôi có thể đổi trả sản phẩm không?</button>
                        <div class="faq-answer">
                            <p>Có, MaiCo Shop hỗ trợ đổi trả sản phẩm trong vòng 7 ngày kể từ ngày nhận hàng với điều kiện sản phẩm còn nguyên vẹn, chưa qua sử dụng và có hóa đơn mua hàng.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question">Cách thức thanh toán như thế nào?</button>
                        <div class="faq-answer">
                            <p>Chúng tôi chấp nhận nhiều phương thức thanh toán: tiền mặt khi nhận hàng (COD), chuyển khoản ngân hàng, ví điện tử (Momo, ZaloPay) và thẻ tín dụng.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question">Tôi có thể mua hàng trả góp không?</button>
                        <div class="faq-answer">
                            <p>Có, MaiCo Shop hợp tác với các công ty tài chính để cung cấp dịch vụ trả góp lãi suất 0% cho các sản phẩm có giá trị từ 3 triệu đồng trở lên.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.feedback-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px;
    background: #fff;
    min-height: 80vh;
}

.feedback-header {
    text-align: center;
    margin-bottom: 50px;
    padding: 40px 0;
    background: linear-gradient(135deg, #ea6666 0%, #c12b2b 100%);
    color: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.feedback-title {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 15px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.feedback-subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
    margin: 0;
}

.feedback-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 40px;
    align-items: start;
}

.feedback-form {
    background: #f8f9fa;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #c21b1b;
}

.checkbox-group {
    display: flex;
    align-items: center;
    gap: 10px;
}

.checkbox-group input[type="checkbox"] {
    width: auto;
    margin: 0;
}

.terms-link {
    color: #c21b1b;
    text-decoration: none;
}

.terms-link:hover {
    text-decoration: underline;
}

.submit-btn {
    background: #c21b1b;
    color: white;
    border: none;
    padding: 14px 30px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s;
    width: 100%;
}

.submit-btn:hover {
    background: #a10f0f;
}

.sidebar {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.contact-info,
.faq-section {
    background: #f8f9fa;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.contact-info h3,
.faq-section h3 {
    color: #c21b1b;
    margin-bottom: 15px;
    font-size: 1.5rem;
}

.contact-info p {
    margin-bottom: 20px;
    color: #666;
}

.contact-details {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #555;
}

.contact-item i {
    color: #c21b1b;
    font-size: 1.2rem;
}

.faq-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.faq-item {
    border-bottom: 1px solid #eee;
}

.faq-question {
    background: none;
    border: none;
    width: 100%;
    text-align: left;
    padding: 15px 0;
    font-size: 1rem;
    font-weight: 600;
    color: #333;
    cursor: pointer;
    transition: color 0.3s;
}

.faq-question:hover {
    color: #c21b1b;
}

.faq-answer {
    display: none;
    padding: 10px 0 20px;
    color: #666;
    line-height: 1.6;
}

.faq-answer.show {
    display: block;
}

@media (max-width: 768px) {
    .feedback-content {
        grid-template-columns: 1fr;
    }

    .feedback-title {
        font-size: 2.2rem;
    }

    .feedback-subtitle {
        font-size: 1rem;
    }
}
</style>

<!-- No inline JS submit handling: form posts to backend -->

<script>
// FAQ toggle functionality
document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
        const answer = button.nextElementSibling;
        const isOpen = answer.classList.contains('show');

        // Close all answers
        document.querySelectorAll('.faq-answer').forEach(ans => ans.classList.remove('show'));

        // Open clicked answer if it wasn't open
        if (!isOpen) {
            answer.classList.add('show');
        }
    });
});
</script>
@endsection
