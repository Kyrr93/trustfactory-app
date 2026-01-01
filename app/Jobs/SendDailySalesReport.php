<?php

namespace App\Jobs;

use App\Mail\DailySalesReport;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendDailySalesReport implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Get today's orders
        $today = Carbon::today();
        $orders = Order::with(['user', 'items.product'])
            ->whereDate('created_at', $today)
            ->get();

        // Calculate total revenue
        $totalRevenue = $orders->sum('total');

        // Get admin user
        $admin = User::where('email', 'admin@trustfactory.test')->first();

        if ($admin) {
            Mail::to($admin->email)
                ->send(new DailySalesReport(
                    $orders,
                    $totalRevenue,
                    $today->format('F j, Y')
                ));
        }
    }
}
