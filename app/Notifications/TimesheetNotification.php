<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TimesheetNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $timesheet;
    protected $message;
    protected $roleToSign;

    public function __construct($timesheet, $message, $roleToSign = '')
    {
        $this->timesheet = $timesheet;
        $this->message = $message;
        $this->roleToSign = $roleToSign;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Persetujuan Laporan Timesheet - ' . $this->timesheet->timesheet_no)
            ->view('emails.timesheet_custom', [
                'timesheet' => $this->timesheet,
                'pesan' => $this->message,
                'role' => $this->roleToSign
            ]);
    }

   public function toArray($notifiable)
    {
        $url = url('/timesheet/' . $this->timesheet->id); 

        return [
            'timesheet_id' => $this->timesheet->id,
            'timesheet_no' => $this->timesheet->timesheet_no,
            'message'      => $this->message,
            'url'          => $url
        ];
    }
}