<?php

namespace App\Mail;

use App\Models\Employee;
use App\Models\Termination;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmployeeTerminationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Employee $employee,
        public Termination $termination,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Encerramento de acesso - ' . config('app.name'));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.termination', with: [
            'employee' => $this->employee,
            'termination' => $this->termination,
        ]);
    }
}
