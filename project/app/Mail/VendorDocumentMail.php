<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VendorDocumentMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $filePath;
    public $email;

    public function __construct(string $filePath,string $email)
    {
        $this->filePath = $filePath;
        $this->email    = $email;
    }

    public function build()
    {
        return $this->subject('New Vendor Document Uploaded')
            ->view('emails.vendor-document')
            ->with([
                'email' => $this->email,
            ])
            ->attach(public_path($this->filePath));
    }
}
