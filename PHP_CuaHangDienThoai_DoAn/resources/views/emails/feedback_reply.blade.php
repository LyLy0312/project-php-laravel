<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Phản hồi từ MaiCo Shop</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
  <div style="max-width:600px; margin:0 auto; padding:20px; border:1px solid #eee;">
    <h2 style="color:#c21b1b">Phản hồi từ MaiCo Shop</h2>

    <p>Xin chào <strong>{{ $feedback->name }}</strong>,</p>

    <p>Cảm ơn bạn đã liên hệ với MaiCo Shop. Dưới đây là phản hồi của chúng tôi cho góp ý / khiếu nại của bạn:</p>

    <h4 style="margin-top:20px">Tiêu đề: {{ $feedback->subject }}</h4>

    <div style="background:#f8f9fa; padding:12px; border-radius:6px;">
      {!! nl2br(e($feedback->admin_reply)) !!}
    </div>

    <hr>

    <p>Chi tiết gửi ban đầu:</p>
    <div style="background:#fff; padding:12px; border-radius:6px; border:1px solid #f1f1f1;">
      {!! nl2br(e($feedback->message)) !!}
    </div>

    <p style="margin-top:20px">Nếu bạn cần hỗ trợ thêm, vui lòng phản hồi lại email này hoặc liên hệ hotline của chúng tôi.</p>

    <p>Trân trọng,<br>Đội ngũ MaiCo Shop</p>
  </div>
</body>
</html>
