<?php

namespace App\Console\Commands;

use App\Jobs\SendLoyalCustomerPromotionEmail;
use App\Models\Customer;
use Illuminate\Console\Command;

class SendLoyalCustomerPromotionEmailCommand extends Command
{
    protected $signature = 'loyal:notify';

    protected $description = 'Dispatch loyalty promotion emails to every loyal customer.';

    public function handle(): int
    {
        $dispatched = 0;

        Customer::where('status', 'LOYAL CUSTOMER')
            ->chunkById(100, function ($customers) use (&$dispatched) {
                foreach ($customers as $customer) {
                    SendLoyalCustomerPromotionEmail::dispatch($customer);
                    $dispatched++;
                }
            }, 'user_id');

        $this->info("Dispatched loyalty emails: {$dispatched}");

        return self::SUCCESS;
    }
}
