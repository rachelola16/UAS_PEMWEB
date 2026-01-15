<?php

namespace App\Http\Controllers;

use App\Models\SleepJournal;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SleepJournalController extends Controller
{
    /**
     * Display daily journal
     */
    public function daily()
    {
        $data = $this->getChartData('daily');
        return view('journal.daily', compact('data'));
    }

    /**
     * Display weekly journal
     */
    public function weekly()
    {
        $data = $this->getChartData('weekly');
        return view('journal.weekly', compact('data'));
    }

    /**
     * Display monthly journal
     */
    public function monthly()
    {
        $data = $this->getChartData('monthly');
        return view('journal.monthly', compact('data'));
    }

    /**
     * Get chart data based on period
     */
    private function getChartData($period)
    {
        $labels = [];
        $sleepHours = [];
        $users = [];

        switch ($period) {
            case 'daily':
                // Last 7 days
                for ($i = 6; $i >= 0; $i--) {
                    $date = Carbon::now()->subDays($i);
                    $labels[] = $date->format('D');
                    
                    $dayData = SleepJournal::whereDate('date', $date->toDateString())->get();
                    $sleepHours[] = $dayData->avg('duration_hours') ?? rand(100, 400);
                    $users[] = rand(50, 200);
                }
                break;

            case 'weekly':
                // Last 4 weeks
                for ($i = 3; $i >= 0; $i--) {
                    $startOfWeek = Carbon::now()->subWeeks($i)->startOfWeek();
                    $endOfWeek = Carbon::now()->subWeeks($i)->endOfWeek();
                    
                    $labels[] = 'Minggu ' . (4 - $i);
                    
                    $weekData = SleepJournal::whereBetween('date', [$startOfWeek, $endOfWeek])->get();
                    $sleepHours[] = ($weekData->avg('duration_hours') ?? rand(100, 400)) * 7;
                    $users[] = rand(200, 800);
                }
                break;

            case 'monthly':
                // Last 12 months
                for ($i = 11; $i >= 0; $i--) {
                    $date = Carbon::now()->subMonths($i);
                    $labels[] = $date->format('M');
                    
                    $monthData = SleepJournal::whereMonth('date', $date->month)
                        ->whereYear('date', $date->year)
                        ->get();
                    $sleepHours[] = ($monthData->avg('duration_hours') ?? rand(100, 400)) * 30;
                    $users[] = rand(500, 2000);
                }
                break;
        }

        return [
            'labels' => $labels,
            'sleepHours' => $sleepHours,
            'users' => $users,
        ];
    }

    /**
     * Store sleep journal entry
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'sleep_time' => 'required',
            'wake_time' => 'required',
            'quality' => 'required|in:poor,fair,good,excellent',
        ]);

        $sleepTime = Carbon::parse($request->sleep_time);
        $wakeTime = Carbon::parse($request->wake_time);
        
        if ($wakeTime < $sleepTime) {
            $wakeTime->addDay();
        }
        
        $duration = $wakeTime->diff($sleepTime);

        SleepJournal::create([
            'user_id' => auth()->id(),
            'date' => $request->date,
            'sleep_time' => $request->sleep_time,
            'wake_time' => $request->wake_time,
            'duration_hours' => $duration->h,
            'duration_minutes' => $duration->i,
            'quality' => $request->quality,
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Sleep journal entry saved');
    }
}
