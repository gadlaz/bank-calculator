<?php

namespace App\Mail;

use App\Models\Calculator;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CalculationResultMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Calculator $calculator,
        public array $result,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Результат расчёта: ' . $this->calculator->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.calculation-result',
            with: [
                'calculator' => $this->calculator,
                'result'     => $this->result,
            ],
        );
    }
}
