<?php

namespace App\Http\Controllers\Admin;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Question;
use App\Models\ExamSession;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $now = now();
        $currentMonth = $now->copy()->startOfMonth();
        $chartStart = $currentMonth->copy()->subMonths(5);
        $chartEnd = $currentMonth->copy()->endOfMonth();

        $monthlyGradeCounts = Grade::query()
            ->whereNotNull('end_time')
            ->whereBetween('end_time', [$chartStart, $chartEnd])
            ->get(['end_time'])
            ->countBy(function (Grade $grade) {
                return Carbon::parse($grade->end_time)->format('Y-m');
            });

        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyActivity = collect(range(0, 5))->map(function ($monthOffset) use ($chartStart, $monthlyGradeCounts, $monthNames) {
            $month = $chartStart->copy()->addMonths($monthOffset);
            $key = $month->format('Y-m');

            return [
                'label' => $monthNames[(int) $month->format('n') - 1],
                'count' => $monthlyGradeCounts->get($key, 0),
            ];
        });

        $recentSessions = ExamSession::query()
            ->orderByDesc('start_time')
            ->limit(3)
            ->get()
            ->map(function (ExamSession $session) use ($now) {
                $startTime = Carbon::parse($session->start_time);
                $endTime = Carbon::parse($session->end_time);
                $status = $now->lt($startTime)
                    ? 'upcoming'
                    : ($now->lte($endTime) ? 'active' : 'completed');

                return [
                    'id' => $session->id,
                    'title' => $session->title,
                    'start_date' => $startTime->locale('id')->translatedFormat('d M Y'),
                    'status' => $status,
                    'status_label' => [
                        'upcoming' => 'Akan Datang',
                        'active' => 'Aktif',
                        'completed' => 'Selesai',
                    ][$status],
                ];
            });

        return inertia('Admin/Dashboard/Index', [
            'stats' => [
                'active_exams' => ExamSession::where('start_time', '<=', $now)
                    ->where('end_time', '>=', $now)
                    ->count(),
                'participants' => Student::count(),
                'questions' => Question::count(),
                'average_grade' => round((float) Grade::whereNotNull('end_time')->avg('grade'), 1),
            ],
            'monthlyActivity' => $monthlyActivity,
            'recentSessions' => $recentSessions,
        ]);
    }
}
