<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Vacancy;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function dashboard(Request $request)
    {
        $applications = $request->user()->applications()->with('vacancy')->latest()->get();
        $next = $applications->first(fn ($a) => $a->stage === 'interview' && $a->interview_at?->isFuture());
        $appliedIds = $applications->pluck('vacancy_id');
        $suggested = Vacancy::published()->whereNotIn('id', $appliedIds)->latest()->take(3)->get();

        return view('dashboard.user', compact('applications', 'next', 'suggested'));
    }

    public function index(Request $request)
    {
        $applications = $request->user()->applications()->with('vacancy')->latest()->get();

        return view('applications.index', compact('applications'));
    }

    public function create(Request $request, Vacancy $vacancy)
    {
        abort_unless($vacancy->isAcceptingApplications(), 404);
        if ($existing = $vacancy->applications()->where('user_id', $request->user()->id)->first()) {
            return redirect()->route('applications.show', $existing)->with('ok', 'Kamu sudah melamar posisi ini.');
        }

        return view('applications.create', compact('vacancy'));
    }

    public function store(Request $request, Vacancy $vacancy)
    {
        abort_unless($vacancy->isAcceptingApplications(), 404);
        if ($vacancy->applications()->where('user_id', $request->user()->id)->exists()) {
            return redirect()->route('applications.index')->with('ok', 'Kamu sudah melamar posisi ini.');
        }

        $data = $request->validate([
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'portfolio_url' => ['nullable', 'url', 'max:255'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:40'],
            'expected_salary' => ['nullable', 'integer', 'min:1000000', 'max:200000000'],
            'cover_letter' => ['required', 'string', 'min:80', 'max:3000'],
        ], [
            'phone.regex' => 'Nomor telepon hanya boleh angka, spasi, + atau -.',
            'cover_letter.min' => 'Ceritakan sedikit lebih banyak — minimal 80 karakter.',
        ]);

        $application = $vacancy->applications()->create($data + ['user_id' => $request->user()->id]);
        $application->events()->create(['stage' => 'applied', 'note' => 'Lamaran dikirim.']);

        return redirect()->route('applications.show', $application)->with('ok', 'Lamaran terkirim. Pantau statusnya di halaman ini.');
    }

    public function show(Request $request, Application $application)
    {
        abort_unless($application->user_id === $request->user()->id, 404);
        $application->load(['vacancy', 'events' => fn ($q) => $q->where('internal', false)]);

        return view('applications.show', compact('application'));
    }

    public function destroy(Request $request, Application $application)
    {
        abort_unless($application->user_id === $request->user()->id, 404);
        abort_unless(in_array($application->stage, ['applied', 'screening']), 422, 'Lamaran yang sudah masuk tahap interview tidak bisa ditarik.');
        $application->delete();

        return redirect()->route('applications.index')->with('ok', 'Lamaran ditarik.');
    }
}
