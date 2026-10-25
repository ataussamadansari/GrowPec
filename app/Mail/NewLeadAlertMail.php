<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewLeadAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public $lead;

    public function __construct(Lead $lead)
    {
        $this->lead = $lead;
    }

    public function build()
    {
        $name = e($this->lead->name ?? '');
        $phone = e($this->lead->phone ?? '');
        $email = e($this->lead->email ?? '');
        $city = e($this->lead->city ?? '');
        $message = nl2br(e($this->lead->message ?? ''));
        $collegeName = e($this->lead->college->name ?? 'General Inquiry');

        return $this->subject('🔥 New Student Inquiry: '.$name)
            ->html("
                        <h3>New Student Admission Inquiry</h3>
                        <p><strong>Name:</strong> {$name}</p>
                        <p><strong>Phone:</strong> <a href='tel:{$phone}'>{$phone}</a></p>
                        <p><strong>Email:</strong> {$email}</p>
                        <p><strong>City:</strong> {$city}</p>
                        <p><strong>Target College:</strong> {$collegeName}</p>
                        <p><strong>Message:</strong> ".($message ?: 'N/A')."</p>
                        <br>
                        <a href='".url('/admin/leads')."' style='background:#F5A623;color:#000;padding:10px 20px;text-decoration:none;border-radius:6px;font-weight:bold;'>Open Leads CRM</a>
                    ");
    }
}
