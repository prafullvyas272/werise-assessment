<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ZoomMeetingRescheduled extends Mailable
{
    use Queueable, SerializesModels;

    public $meetingDetails;

    public function __construct($meetingDetails)
    {
        $this->meetingDetails = $meetingDetails;
    }

    public function build()
    {
        return $this->subject('Zoom Meeting Rescheduled')
                    ->view('Mails.zoom_meeting_rescheduled')
                    ->with('meetingDetails', $this->meetingDetails);
    }
}
