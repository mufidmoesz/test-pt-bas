<?php

namespace App\Mail;

use App\Models\Customer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WelcomeNewCustomerMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Customer $customer)
    {
    }

    public function build(): self
    {
        return $this->subject('Selamat Datang di Toko Kami')
            ->view('emails.welcome-new-customer', [
                'customer' => $this->customer,
                'promoCode' => 'UNTUNGTERUS',
                'storeUrl' => config('app.url'),
            ]);
    }
}
