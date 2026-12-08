<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PipelineController extends Controller
{
    public function index(Request $request)
    {
        $vacancy = $request->filled('vacancy') ? Vacancy::where('slug', $request->query('vacancy'))->firstOrFail() : null;
        $applications = Application::with(['user', 'vacancy'])
            ->when($vacancy, fn ($q) => $q->where('vacancy_id', $vacancy->id))
            ->orderByDesc('rating')->latest()->get()->groupBy('stage');
        $vacancies = Vacancy::where('status', '!=', 'draft')->orderBy('title')->get(['id', 'title', 'slug']);

        return view('admin.pipeline.index', compact('applications', 'vacancy', 'vacancies'));
    }

    public function show(Application $application)
    {
        $application->load(['user', 'vacancy', 'events']);
        $others = Application::with('vacancy')->where('user_id', $application->user_id)->where('id', '!=', $application->id)->get();

        return view('admin.pipeline.show', compact('application', 'others'));
    }

    public function update(Request $request, Application $application)
    {
        $data = $request->validate([
            'stage' => ['required', Rule::in(array_keys(Application::STAGES))],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'interview_at' => ['nullable', 'date', Rule::requiredIf($request->input('stage') === 'interview' && ! $application->interview_at)],
            'note' => ['nullable', 'string', 'max:1000'],
            'internal' => ['nullable', 'boolean'],
        ], ['interview_at.required' => 'Isi jadwal interview sebelum memindahkan kandidat ke tahap Interview.']);

        $stageChanged = $data['stage'] !== $application->stage;
        $application->fill(['stage' => $data['stage'], 'rating' => $data['rating'] ?? $application->rating])
            ->fill(array_key_exists('interview_at', $data) && $data['interview_at'] ? ['interview_at' => $data['interview_at']] : [])
            ->save();

        if ($stageChanged) {
            $note = $application->stage === 'interview'
                ? 'Diundang interview pada '.$application->interview_at->translatedFormat('l, j M Y · H:i').'.'
                : 'Status berubah ke '.$application->stageLabel().'.';
            $application->events()->create(['stage' => $application->stage, 'note' => $note]);
        }
        if (! empty($data['note'])) {
            $application->events()->create(['note' => $data['note'], 'internal' => $request->boolean('internal')]);
        }

        return back()->with('ok', 'Kandidat diperbarui.');
    }
}
