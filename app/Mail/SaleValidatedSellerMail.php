<?php

namespace App\Mail;

use App\Models\Sale;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SaleValidatedSellerMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Sale $sale)
    {
        $this->sale->loadMissing(['product.seller', 'buyer']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Venta validada: '.$this->sale->product->name);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.sale-validated-seller');
    }
}