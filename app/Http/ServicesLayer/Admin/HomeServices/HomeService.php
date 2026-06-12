<?php

namespace App\Http\ServicesLayer\Admin\HomeServices;

use App\Models\Report;
use Illuminate\Support\Facades\DB;

class HomeService
{

    public $report;

    public function __construct(Report $report)
    {
        $this->report = $report;
    }

    public function home()
    {
        $report = $this->report->with(['contests'])->withCount([
            'users', 'users_last_month', 'occasions', 'occasions_last_month', 'contests', 'contests_last_month'
        ])->first();
        
        $statistics = DB::table('financial_statements')
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(CASE WHEN operation_type = 1 THEN amount ELSE 0 END) as total_in'),
                DB::raw('SUM(CASE WHEN operation_type = 2 THEN amount ELSE 0 END) as total_out'),
                DB::raw('COUNT(CASE WHEN operation_type = 1 THEN 1 ELSE NULL END) as total_in_count'),
                DB::raw('COUNT(CASE WHEN operation_type = 2 THEN 1 ELSE NULL END) as total_out_count')
            )
            ->whereYear('created_at', now()->year)
            ->groupBy(DB::raw('YEAR(created_at), MONTH(created_at)'))
            ->orderBy(DB::raw('YEAR(created_at), MONTH(created_at)'))
        ->get();
        $months = array_fill(0, 12, 0);
        $totalIn = array_fill(0, 12, 0);
        $totalOut = array_fill(0, 12, 0);
        foreach ($statistics as $stat) {
            $monthIndex = $stat->month - 1;
            $months[$monthIndex] = $stat->month;
            $totalIn[$monthIndex] = $stat->total_in;
            $totalOut[$monthIndex] = $stat->total_out;
        }
        
        $userStatistics = DB::table('users')
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(id) as total_count')
            )
            ->whereYear('created_at', now()->year)
            ->groupBy(DB::raw('YEAR(created_at), MONTH(created_at)'))
            ->orderBy(DB::raw('YEAR(created_at), MONTH(created_at)'))
        ->get();
        $u_months = array_fill(0, 12, 0);
        $u_total_count = array_fill(0, 12, 0);
        foreach ($userStatistics as $stat) {
            $monthIndex = $stat->month - 1;
            $u_months[$monthIndex] = $stat->month;
            $u_total_count[$monthIndex] = $stat->total_count;
        }

        return view('admin.home', get_defined_vars());
    }

}