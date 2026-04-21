<?php

namespace Saif\ErrorNotifier\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Throwable;

class ErrorOccurredMail extends Mailable
{
    public function __construct(
        public readonly Throwable $exception,
        public readonly array $context
    ) {}

    public function envelope(): Envelope
    {
        $prefix  = config('error-notifier.subject_prefix', '[ERROR]');
        $appName = config('app.name', 'Laravel');
        $class   = class_basename($this->exception);

        return new Envelope(
            from: new \Illuminate\Mail\Mailables\Address(
                config('error-notifier.from.address'),
                config('error-notifier.from.name')
            ),
            subject: "{$prefix} {$appName} — {$class}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'error-notifier::emails.error',
        );
    }
}
