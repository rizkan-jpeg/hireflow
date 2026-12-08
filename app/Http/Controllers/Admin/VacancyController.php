<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VacancyController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $vacancies = Vacancy::withCount(['applications', 'applications as active_count' => fn ($q) => $q->whereNotIn('stage', ['hired', 'rejected'])])
            ->when(array_key_exists($status, Vacancy::STATUSES), fn ($q) => $q->where('status', $status))
            ->orderByRaw("case status when 'open' then 0 when 'draft' then 1 else 2 end")->latest()->get();

        return view('admin.vacancies.index', compact('vacancies', 'status'));
    }

    public function create()
    {
        return view('admin.vacancies.form', ['vacancy' => new Vacancy(['status' => 'draft', 'type' => 'full_time', 'work_mode' => 'hybrid', 'location' => 'Jakarta'])]);
    }

    public function store(Request $request)
    {
        Vacancy::create($this->validated($request));

        return redirect()->route('admin.vacancies.index')->with('ok', 'Lowongan dibuat.');
    }

    public function edit(Vacancy $vacancy)
    {
        return view('admin.vacancies.form', compact('vacancy'));
    }

    public function update(Request $request, Vacancy $vacancy)
    {
        $vacancy->update($this->validated($request));

        return redirect()->route('admin.vacancies.index')->with('ok', 'Lowongan diperbarui.');
    }

    public function destroy(Vacancy $vacancy)
    {
        $vacancy->delete();

        return redirect()->route('admin.vacancies.index')->with('ok', 'Lowongan dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'department' => ['required', Rule::in(Vacancy::DEPARTMENTS)],
            'location' => ['required', 'string', 'max:80'],
            'type' => ['required', Rule::in(array_keys(Vacancy::TYPES))],
            'work_mode' => ['required', Rule::in(array_keys(Vacancy::MODES))],
            'salary_min' => ['nullable', 'integer', 'min:1000000'],
            'salary_max' => ['nullable', 'integer', 'gte:salary_min'],
            'summary' => ['required', 'string', 'max:600'],
            'responsibilities' => ['required', 'string', 'max:3000'],
            'requirements' => ['required', 'string', 'max:3000'],
            'status' => ['required', Rule::in(array_keys(Vacancy::STATUSES))],
            'closes_at' => ['nullable', 'date'],
        ], ['salary_max.gte' => 'Gaji maksimum harus ≥ gaji minimum.']);
    }
}
