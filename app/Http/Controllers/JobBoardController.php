<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Vacancy;
use Illuminate\Http\Request;

class JobBoardController extends Controller
{
    public function home()
    {
        $latest = Vacancy::published()->withCount('applications')->latest()->take(4)->get();
        $stats = [
            'open' => Vacancy::published()->count(),
            'departments' => Vacancy::published()->distinct('department')->count('department'),
            'hired' => Application::where('stage', 'hired')->count(),
        ];

        return view('welcome', compact('latest', 'stats'));
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'department' => ['nullable', 'in:'.implode(',', Vacancy::DEPARTMENTS)],
            'mode' => ['nullable', 'in:'.implode(',', array_keys(Vacancy::MODES))],
        ]);

        $vacancies = Vacancy::published()
            ->when($filters['q'] ?? null, fn ($q, $s) => $q->where(fn ($q) => $q->where('title', 'like', "%$s%")->orWhere('summary', 'like', "%$s%")))
            ->when($filters['department'] ?? null, fn ($q, $d) => $q->where('department', $d))
            ->when($filters['mode'] ?? null, fn ($q, $m) => $q->where('work_mode', $m))
            ->latest()->get();

        $counts = Vacancy::published()->selectRaw('department, count(*) as n')->groupBy('department')->pluck('n', 'department');

        return view('jobs.index', compact('vacancies', 'filters', 'counts'));
    }

    public function show(Vacancy $vacancy)
    {
        abort_if($vacancy->status === 'draft', 404);

        $applied = auth()->check()
            ? $vacancy->applications()->where('user_id', auth()->id())->first()
            : null;
        $related = Vacancy::published()->where('id', '!=', $vacancy->id)->where('department', $vacancy->department)->take(3)->get();

        return view('jobs.show', compact('vacancy', 'applied', 'related'));
    }
}
