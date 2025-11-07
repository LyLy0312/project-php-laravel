<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    /**
     * Lưu góp ý từ user vào database và tạo thông báo cho admin.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'type' => 'required|string|max:50',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data['user_id'] = Auth::id();

        // Handle image uploads
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('feedbacks', 'public');
                $imagePaths[] = $path;
            }
        }
        $data['images'] = $imagePaths;

        $feedback = Feedback::create($data + ['status' => 'new']);

        // Tạo một record thông báo đơn giản để admin biết có feedback mới
        try {
            Notification::create([
                'message' => "Feedback mới: {$feedback->subject}",
                'type' => 'feedback',
                'is_read' => false,
                'notifiable_type' => 'admin',
                'notifiable_id' => 1, // nếu có nhiều admin, có thể mở rộng
                'data' => json_encode(['feedback_id' => $feedback->id]),
            ]);
        } catch (\Throwable $e) {
            // Không làm gián đoạn luồng nếu không lưu được thông báo
        }

        return redirect()->route('feedback.index')->with('success', 'Cảm ơn bạn đã gửi góp ý! Chúng tôi sẽ xử lý sớm nhất có thể.');
    }
}
