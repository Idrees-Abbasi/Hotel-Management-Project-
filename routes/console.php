<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\Booking;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| Here you may define all of your Closure based console commands. Each
| Closure is bound to a command instance allowing a simple approach
| to interacting with each command's IO methods.
|
*/

// Default Laravel example command
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ✅ Custom command: Generate monthly revenue report
Artisan::command('report:monthly-revenue', function () {
    $totalRevenue = Booking::whereMonth('created_at', now()->month)
                    ->sum('total_price');

    $this->info("Total revenue for this month: $" . number_format($totalRevenue, 2));
})->purpose('Generate monthly revenue report');

// Note:
// Since Laravel 12 may not expose Kernel.php, you can schedule this command
// via OS cron (Linux/macOS) or Task Scheduler (Windows).
// Example Linux cron:
// 0 0 1 * * cd /path/to/hotel_man && php artisan report:monthly-revenue >> /dev/null 2>&1
