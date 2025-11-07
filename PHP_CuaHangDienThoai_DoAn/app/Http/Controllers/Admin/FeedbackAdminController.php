<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;
use Illuminate\Support\Facades\Mail;
use App\Mail\FeedbackReplyMail;

class FeedbackAdminController extends Controller
{
    /**
     * Hiển thị danh sách feedback.
     */
    public function index()
    {
        $feedbacks = Feedback::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.feedbacks.index', compact('feedbacks'));
    }

    /**
     * Hiển thị chi tiết feedback.
     */
    public function show(Feedback $feedback)
    {
        return view('admin.feedbacks.show', compact('feedback'));
    }

    /**
     * Cập nhật (reply hoặc thay đổi trạng thái).
     */
    public function update(Request $request, Feedback $feedback)
    {
        $data = $request->validate([
            'status' => 'nullable|string|in:new,in_progress,resolved',
            'admin_reply' => 'nullable|string|max:5000',
        ]);
        // Lưu giá trị admin_reply cũ để so sánh
        $oldReply = $feedback->admin_reply;

        if (isset($data['admin_reply'])) {
            $feedback->admin_reply = $data['admin_reply'];
            // nếu admin trả lời, ta có thể đặt trạng thái là đã xử lý tạm thời
            $feedback->status = $data['status'] ?? 'in_progress';
        }

        if (isset($data['status'])) {
            $feedback->status = $data['status'];
        }

        $feedback->save();

        // Chỉ gửi email khi admin chọn checkbox gửi mail và nội dung trả lời thực sự đã thay đổi
        $sendEmail = $request->has('send_email');
        if ($sendEmail && !empty($data['admin_reply']) && $data['admin_reply'] !== $oldReply && filter_var($feedback->email, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($feedback->email)->send(new FeedbackReplyMail($feedback));
            } catch (\Throwable $e) {
                logger()->error('Feedback reply mail failed: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.feedbacks.show', $feedback)->with('success', 'Cập nhật feedback thành công.');
    }

    /**
     * Xóa feedback.
     */
    public function destroy(Feedback $feedback)
    {
        $feedback->delete();
        return redirect()->route('admin.feedbacks.index')->with('success', 'Đã xóa feedback.');
    }
}
