<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HireFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User { return User::firstWhere('email', 'admin@demo.test'); }
    private function candidate(): User { return User::firstWhere('email', 'user@demo.test'); }

    private function letter(): string { return str_repeat('Saya tertarik dengan posisi ini karena relevan. ', 3); }

    public function test_public_pages_render_and_hide_drafts(): void
    {
        $this->get('/')->assertOk()->assertSee('Posisi terbaru');
        $this->get('/lowongan')->assertOk()->assertSee('Backend Engineer (Laravel)')->assertDontSee('Data Analyst');
        $this->get('/lowongan?department=Design')->assertOk()->assertSee('Product Designer')->assertDontSee('Backend Engineer');
        $this->get('/lowongan/data-analyst')->assertNotFound();
        $this->get('/lowongan/content-writer')->assertOk()->assertSee('sudah ditutup');
    }

    public function test_roles_guard_candidate_and_admin_areas(): void
    {
        $this->get('/lowongan/frontend-engineer/lamar')->assertRedirect('/login');
        $this->actingAs($this->admin())->get('/lowongan/product-manager/lamar')->assertForbidden();
        $this->actingAs($this->candidate())->get('/admin/pipeline')->assertForbidden();
        $this->actingAs($this->admin())->get('/admin/pipeline')->assertOk()->assertSee('Pipeline kandidat');
        $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee('Funnel kandidat');
    }

    public function test_candidate_can_apply_once_with_validation(): void
    {
        $user = $this->candidate();
        $vacancy = Vacancy::firstWhere('slug', 'product-manager');

        $this->actingAs($user)->post("/lowongan/{$vacancy->slug}/lamar", ['phone' => 'abc', 'experience_years' => 2, 'cover_letter' => 'pendek'])
            ->assertSessionHasErrors(['phone', 'cover_letter']);

        $this->post("/lowongan/{$vacancy->slug}/lamar", ['phone' => '0812 3456 7890', 'experience_years' => 4, 'cover_letter' => $this->letter()])
            ->assertRedirect();
        $application = Application::where('user_id', $user->id)->where('vacancy_id', $vacancy->id)->first();
        $this->assertSame('applied', $application->stage);
        $this->assertSame(1, $application->events()->count());

        $this->post("/lowongan/{$vacancy->slug}/lamar", ['phone' => '0812 3456 7890', 'experience_years' => 4, 'cover_letter' => $this->letter()]);
        $this->assertSame(1, Application::where('user_id', $user->id)->where('vacancy_id', $vacancy->id)->count());
    }

    public function test_closed_vacancy_rejects_applications(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->post('/lowongan/content-writer/lamar', ['phone' => '0812 3456 7890', 'experience_years' => 1, 'cover_letter' => $this->letter()])
            ->assertNotFound();
    }

    public function test_candidate_sees_only_own_applications_and_no_internal_notes(): void
    {
        $user = $this->candidate();
        $mine = $user->applications()->where('stage', 'interview')->first();
        $mine->events()->create(['note' => 'RAHASIA HR', 'internal' => true]);
        $theirs = Application::where('user_id', '!=', $user->id)->first();

        $this->actingAs($user)->get("/lamaran/{$mine->id}")->assertOk()->assertSee('diundang interview')->assertDontSee('RAHASIA HR');
        $this->get("/lamaran/{$theirs->id}")->assertNotFound();
        $this->get('/dashboard')->assertOk()->assertSee('Interview berikutnya');
    }

    public function test_withdraw_only_allowed_in_early_stages(): void
    {
        $user = $this->candidate();
        $early = $user->applications()->where('stage', 'screening')->first();
        $late = $user->applications()->where('stage', 'interview')->first();

        $this->actingAs($user)->delete("/lamaran/{$late->id}")->assertStatus(422);
        $this->delete("/lamaran/{$early->id}")->assertRedirect('/lamaran');
        $this->assertModelMissing($early);
    }

    public function test_admin_moves_candidate_through_pipeline(): void
    {
        $application = Application::where('stage', 'applied')->first();
        $this->actingAs($this->admin());

        $this->patch("/admin/applications/{$application->id}", ['stage' => 'interview'])->assertSessionHasErrors('interview_at');

        $this->patch("/admin/applications/{$application->id}", ['stage' => 'interview', 'interview_at' => now()->addDays(3)->format('Y-m-d H:i'), 'rating' => 4, 'note' => 'Kuat di portofolio.', 'internal' => 1])
            ->assertRedirect();
        $application->refresh();
        $this->assertSame('interview', $application->stage);
        $this->assertSame(4, $application->rating);
        $this->assertTrue($application->events()->where('internal', true)->where('note', 'Kuat di portofolio.')->exists());
        $this->assertTrue($application->events()->where('stage', 'interview')->exists());

        $this->patch("/admin/applications/{$application->id}", ['stage' => 'nonsense'])->assertSessionHasErrors('stage');
    }

    public function test_admin_vacancy_crud(): void
    {
        $this->actingAs($this->admin());
        $data = ['title' => 'QA Engineer', 'department' => 'Engineering', 'location' => 'Jakarta', 'type' => 'full_time', 'work_mode' => 'remote',
            'salary_min' => 9000000, 'salary_max' => 8000000, 'summary' => 'Menjaga kualitas rilis.', 'responsibilities' => "Menulis test\nReview bug", 'requirements' => 'Teliti', 'status' => 'open'];

        $this->post('/admin/vacancies', $data)->assertSessionHasErrors('salary_max');
        $this->post('/admin/vacancies', ['salary_max' => 12000000] + $data)->assertRedirect('/admin/vacancies');
        $v = Vacancy::firstWhere('slug', 'qa-engineer');
        $this->get('/lowongan/qa-engineer')->assertOk()->assertSee('Review bug');

        $this->put("/admin/vacancies/{$v->slug}", ['salary_max' => 12000000, 'status' => 'draft'] + $data)->assertRedirect();
        $this->get('/lowongan/qa-engineer')->assertNotFound();

        $this->delete("/admin/vacancies/{$v->slug}")->assertRedirect();
        $this->assertModelMissing($v);
    }
}
