<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Vacancy;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $byStage = Application::selectRaw('stage, count(*) as n')->groupBy('stage')->pluck('n', 'stage');
        $total = $byStage->sum();
        $stats = [
            'open' => Vacancy::published()->count(),
            'week' => Application::where('created_at', '>=', now()->subDays(7))->count(),
            'interview' => $byStage['interview'] ?? 0,
            'hired' => $byStage['hired'] ?? 0,
        ];
        // Funnel: how many reached at least each forward stage.
        $order = ['applied', 'screening', 'interview', 'offer', 'hired'];
        $funnel = collect($order)->mapWithKeys(fn ($s, $i) => [$s => collect(array_slice($order, $i))->sum(fn ($x) => $byStage[$x] ?? 0)]);
        $funnel['applied'] = $total; // every application, including ones that were rejected

        $interviews = Application::with(['user', 'vacancy'])->where('stage', 'interview')->where('interview_at', '>=', now()->startOfDay())->orderBy('interview_at')->take(5)->get();
        $fresh = Application::with(['user', 'vacancy'])->where('stage', 'applied')->latest()->take(5)->get();
        $vacancies = Vacancy::published()->withCount(['applications', 'applications as active_count' => fn ($q) => $q->whereNotIn('stage', ['hired', 'rejected'])])->orderByDesc('applications_count')->take(5)->get();

        return view('dashboard.admin', compact('stats', 'funnel', 'total', 'interviews', 'fresh', 'vacancies', 'byStage'));
    }
}
