<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class ContactFormMessage extends Mailable
{
    use Queueable, SerializesModels;

   use Queueable, SerializesModels;

    /**
     * The data from the contact form.
     *
     * @var array
     */
    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            // Ini PENTING untuk keamanan & menghindari spam filter.
            // Email dikirim DARI alamat default Anda, tapi jika dibalas (reply),
            // akan otomatis ke email pengirim pesan.
            from: new Address(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME')),
            replyTo: [
                new Address($this->data['email'], $this->data['name']),
            ],
            subject: $this->data['subject'],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // Arahkan ke file blade email Anda
        return new Content(
            view: 'landingpages.kontak.email',
        );
    }
}