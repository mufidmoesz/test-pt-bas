<?php

namespace App\Mail;

use App\Models\Customer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LoyalCustomerPromotionMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Customer $customer)
    {
    }

    public function build(): self
    {
        return $this->subject('Program Loyal Customer - Dapatkan Diskon 20%')
            ->view('emails.loyal-customer-promo', [
                'customer' => $this->customer,
                'promoCode' => 'MAKINUNTUNG',
                'storeUrl' => config('app.url'),
            ]);
    }
}
