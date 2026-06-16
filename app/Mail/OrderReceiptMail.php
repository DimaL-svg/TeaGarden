<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $cartItems;

    public function __construct($order, $cartItems)
    {
        $this->order = $order;
        $this->cartItems = $cartItems;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Ваш електронний чек від Tea Garden',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order_receipt', 
        );
    }
}