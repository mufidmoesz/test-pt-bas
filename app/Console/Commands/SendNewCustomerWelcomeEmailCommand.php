<?php

namespace App\Console\Commands;

use App\Jobs\SendNewCustomerWelcomeEmail;
use App\Models\Customer;
use Illuminate\Console\Command;

class SendNewCustomerWelcomeEmailCommand extends Command
{
    protected $signature = 'new-customer:notify';

    protected $description = 'Dispatch welcome emails to every new customer.';

    public function handle(): int
    {
        $dispatched = 0;

        Customer::where('status', 'NEW CUSTOMER')
            ->chunkById(100, function ($customers) use (&$dispatched) {
                foreach ($customers as $customer) {
                    SendNewCustomerWelcomeEmail::dispatch($customer);
                    $dispatched++;
                }
            }, 'user_id');

        $this->info("Dispatched welcome emails: {$dispatched}");

        return self::SUCCESS;
    }
}
