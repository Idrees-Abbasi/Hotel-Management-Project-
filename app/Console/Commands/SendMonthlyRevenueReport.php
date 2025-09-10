<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use Illuminate\Support\Facades\Mail;
use App\Mail\MonthlyRevenueReport;

class SendMonthlyRevenueReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reports:monthly-revenue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send monthly revenue report to admin';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $start = now()->startOfMonth();
        $end = now()->endOfMonth();

        $totalRevenue = Booking::whereBetween('created_at', [$start, $end])
            ->sum('total_price');

        // ✅ Queue the email instead of sending immediately
        Mail::to('saaimch204@gmail.com')
            ->queue(new MonthlyRevenueReport($totalRevenue, $start, $end));

        $this->info("Monthly revenue report queued successfully! Total: $totalRevenue");
    }
}
