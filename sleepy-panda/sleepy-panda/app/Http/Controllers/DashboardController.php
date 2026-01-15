<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SleepJournal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Show dashboard
     */
    public function index()
    {
        // Get statistics
        $totalUsers = User::count();
        $activeUsers = User::where('created_at', '>=', Carbon::now()->subDays(30))->count();
        $totalSleepRecords = SleepJournal::count();
        $insomniaUsers = User::count() - $activeUsers;
        
        // Calculate average sleep time
        $avgSleepHours = SleepJournal::avg('duration_hours') ?? 0;
        $avgSleepMinutes = SleepJournal::avg('duration_minutes') ?? 0;
        $avgSleepTime = number_format($avgSleepHours + ($avgSleepMinutes / 60), 2);

        // Daily report data (last 7 days)
        $dailyData = $this->getDailyReportData();
        
        // Weekly report data (last 4 weeks)
        $weeklyData = $this->getWeeklyReportData();
        
        // Monthly report data (last 12 months)
        $monthlyData = $this->getMonthlyReportData();
        
        // Insomnia report data
        $insomniaDailyData = $this->getInsomniaDailyData();
        $insomniaWeeklyData = $this->getInsomniaWeeklyData();
        $insomniaMonthlyData = $this->getInsomniaMonthlyData();

        return view('dashboard.index', compact(
            'totalUsers',
            'activeUsers',
            'totalSleepRecords',
            'insomniaUsers',
            'avgSleepTime',
            'dailyData',
            'weeklyData',
            'monthlyData',
            'insomniaDailyData',
            'insomniaWeeklyData',
            'insomniaMonthlyData'
        ));
    }

    /**
     * Get insomnia daily report data
     */
    private function getInsomniaDailyData()
    {
        $days = [];
        $insomniaData = [];

        $sampleInsomnia = [2, 3, 1, 2, 3, 2, 1];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $days[] = $date->format('D');
            $insomniaData[] = $sampleInsomnia[6 - $i];
        }

        return [
            'labels' => $days,
            'data' => $insomniaData,
        ];
    }

    /**
     * Get insomnia weekly report data
     */
    private function getInsomniaWeeklyData()
    {
        $weeks = [];
        $insomniaData = [];

        $sampleInsomnia = [8, 6, 9, 7];

        for ($i = 3; $i >= 0; $i--) {
            $weeks[] = 'Week ' . (4 - $i);
            $insomniaData[] = $sampleInsomnia[3 - $i];
        }

        return [
            'labels' => $weeks,
            'data' => $insomniaData,
        ];
    }

    /**
     * Get insomnia monthly report data
     */
    private function getInsomniaMonthlyData()
    {
        $months = [];
        $insomniaData = [];

        $sampleInsomnia = [15, 18, 16, 20, 17, 19, 21, 18, 20, 22, 19, 21];

        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M');
            $insomniaData[] = $sampleInsomnia[11 - $i];
        }

        return [
            'labels' => $months,
            'data' => $insomniaData,
        ];
    }

    /**
     * Get daily report data
     */
    private function getDailyReportData()
    {
        $days = [];
        $sleepData = [];
        $wakeData = [];

        // Sample data yang bervariasi (tidak turun terus)
        $sampleSleep = [7, 6, 8, 5, 7, 8, 6];
        $sampleWake = [4, 5, 3, 6, 4, 5, 4];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $days[] = $date->format('D');
            
            $dayData = SleepJournal::whereDate('date', $date->toDateString())->get();
            $avg = $dayData->avg('duration_hours');
            $sleepData[] = $avg !== null ? round($avg, 1) : $sampleSleep[6 - $i];
            $wakeData[] = $sampleWake[6 - $i];
        }

        return [
            'labels' => $days,
            'sleepData' => $sleepData,
            'wakeData' => $wakeData,
        ];
    }

    /**
     * Get weekly report data
     */
    private function getWeeklyReportData()
    {
        $weeks = [];
        $sleepData = [];
        $wakeData = [];

        // Sample data yang bervariasi (naik turun)
        $sampleSleep = [6, 8, 7, 8];
        $sampleWake = [4, 5, 4, 6];

        for ($i = 3; $i >= 0; $i--) {
            $startOfWeek = Carbon::now()->subWeeks($i)->startOfWeek();
            $endOfWeek = Carbon::now()->subWeeks($i)->endOfWeek();
            
            $weeks[] = 'Week ' . (4 - $i);
            
            $weekData = SleepJournal::whereBetween('date', [$startOfWeek, $endOfWeek])->get();
            $avg = $weekData->avg('duration_hours');
            $sleepData[] = $avg !== null ? round($avg, 1) : $sampleSleep[3 - $i];
            $wakeData[] = $sampleWake[3 - $i];
        }

        return [
            'labels' => $weeks,
            'sleepData' => $sleepData,
            'wakeData' => $wakeData,
        ];
    }

    /**
     * Get monthly report data
     */
    private function getMonthlyReportData()
    {
        $months = [];
        $sleepData = [];
        $wakeData = [];

        // Sample data yang bervariasi (naik turun)
        $sampleSleep = [6, 7, 5, 8, 6, 7, 8, 6, 7, 8, 7, 8];
        $sampleWake = [4, 5, 4, 6, 5, 4, 5, 6, 4, 5, 6, 5];

        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M');
            
            $monthData = SleepJournal::whereMonth('date', $date->month)
                ->whereYear('date', $date->year)
                ->get();
            $avg = $monthData->avg('duration_hours');
            $sleepData[] = $avg !== null ? round($avg, 1) : $sampleSleep[11 - $i];
            $wakeData[] = $sampleWake[11 - $i];
        }

        return [
            'labels' => $months,
            'sleepData' => $sleepData,
            'wakeData' => $wakeData,
        ];
    }
}
