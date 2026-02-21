<?php

namespace App\Console;

use App\Console\Commands\SendLoyalCustomerPromotionEmailCommand;
use App\Console\Commands\SendNewCustomerWelcomeEmailCommand;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected array $commands = [
        SendLoyalCustomerPromotionEmailCommand::class,
        SendNewCustomerWelcomeEmailCommand::class,
    ];

    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('loyal:notify')->hourly();
        $schedule->command('new-customer:notify')->hourly();
    }


    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');
    }
}
