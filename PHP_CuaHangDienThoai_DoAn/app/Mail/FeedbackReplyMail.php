<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\Feedback;

class FeedbackReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public $feedback;

    /**
     * Create a new message instance.
     */
    public function __construct(Feedback $feedback)
    {
        $this->feedback = $feedback;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = 'Phản hồi từ MaiCo Shop: ' . ($this->feedback->subject ?? 'Góp ý của bạn');
        return $this->subject($subject)
                    ->view('emails.feedback_reply')
                    ->with(['feedback' => $this->feedback]);
    }
}
