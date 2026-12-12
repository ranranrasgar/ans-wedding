<?php

namespace Tests\Feature;

use App\Models\ChecklistTemplate;
use App\Models\User;
use App\Models\WeddingProfile;
use App\Models\WeddingTask;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChecklistTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/checklist')->assertRedirect('/login');
    }

    public function test_first_visit_creates_tasks_from_templates_with_due_dates(): void
    {
        $user = User::factory()->create();
        $profile = WeddingProfile::create(['user_id' => $user->id, 'wedding_date' => '2027-12-01']);
        $template = ChecklistTemplate::where('title', 'Booking venue')->firstOrFail();

        $this->actingAs($user)->get('/checklist')
            ->assertOk()
            ->assertSee('Booking venue')
            ->assertSee('0% Selesai')
            ->assertDontSee('Pembayaran DP Venue'); // isi contoh lama

        $this->assertSame(ChecklistTemplate::count(), $profile->tasks()->count());
        $task = $profile->tasks()->where('template_id', $template->id)->first();
        $this->assertSame('2027-12-01', $task->due_date->addDays($template->days_before_wedding)->toDateString());

        // Kunjungan berikutnya tidak menggandakan tugas.
        $this->actingAs($user)->get('/checklist');
        $this->assertSame(ChecklistTemplate::count(), $profile->tasks()->count());
    }

    public function test_user_without_profile_gets_one(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/checklist')->assertOk()->assertSee('Tanggal pernikahan belum diatur');
        $this->assertDatabaseHas('wedding_profiles', ['user_id' => $user->id]);
    }

    public function test_setting_wedding_date_fills_missing_due_dates(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/checklist');

        $this->actingAs($user)->patch('/checklist/tanggal', ['wedding_date' => '2027-06-01'])->assertRedirect('/checklist');

        $profile = WeddingProfile::where('user_id', $user->id)->first();
        $this->assertSame('2027-06-01', $profile->wedding_date->toDateString());
        $this->assertSame(0, $profile->tasks()->whereNotNull('template_id')->whereNull('due_date')->count());
    }

    public function test_add_toggle_and_delete_own_task_and_progress_updates(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/checklist');
        WeddingTask::query()->delete();

        $this->actingAs($user)->post('/checklist', ['title' => 'Cetak buku tamu', 'due_date' => '2027-05-01'])->assertRedirect('/checklist');
        $task = WeddingTask::where('title', 'Cetak buku tamu')->firstOrFail();

        $this->actingAs($user)->patch('/checklist/' . $task->id)->assertRedirect('/checklist');
        $this->assertSame('completed', $task->fresh()->status);
        $this->assertNotNull($task->fresh()->completed_at);
        $this->actingAs($user)->get('/checklist')->assertSee('100% Selesai');

        $this->actingAs($user)->patch('/checklist/' . $task->id);
        $this->assertSame('todo', $task->fresh()->status);

        $this->actingAs($user)->delete('/checklist/' . $task->id)->assertRedirect('/checklist');
        $this->assertModelMissing($task);
    }

    public function test_cannot_touch_someone_elses_task(): void
    {
        $owner = User::factory()->create();
        $this->actingAs($owner)->get('/checklist');
        $task = WeddingTask::firstOrFail();

        $intruder = User::factory()->create();
        $this->actingAs($intruder)->patch('/checklist/' . $task->id)->assertNotFound();
        $this->actingAs($intruder)->delete('/checklist/' . $task->id)->assertNotFound();
        $this->assertSame('todo', $task->fresh()->status);
    }
}
