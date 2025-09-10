<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue; // ✅ Add this

class MonthlyRevenueReport extends Mailable implements ShouldQueue // ✅ Implement ShouldQueue
{
    use Queueable, SerializesModels;

    public $totalRevenue;
    public $start;
    public $end;

    public function __construct($totalRevenue, $start, $end)
    {
        $this->totalRevenue = $totalRevenue;
        $this->start = $start;
        $this->end = $end;
    }

    public function build()
    {
        return $this->subject('Monthly Revenue Report')
                    ->markdown('emails.reports.monthly');
    }
}
