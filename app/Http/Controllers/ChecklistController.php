<?php

namespace App\Http\Controllers;

use App\Models\ChecklistTemplate;
use App\Models\WeddingProfile;
use App\Models\WeddingTask;
use Illuminate\Http\Request;

/** Checklist persiapan pernikahan milik customer (wedding_tasks per wedding profile). */
class ChecklistController extends Controller
{
    public function index(Request $request)
    {
        $profile = $this->profile($request);

        // Kunjungan pertama: salin template bawaan menjadi tugas milik customer.
        if (! $profile->tasks()->exists()) {
            ChecklistTemplate::where('is_default', true)->orderBy('sort_order')->get()
                ->each(fn ($template) => $profile->tasks()->create([
                    'template_id' => $template->id,
                    'title' => $template->title,
                    'description' => $template->description,
                    'due_date' => $this->dueDate($profile, $template),
                    'status' => 'todo',
                    'sort_order' => $template->sort_order,
                ]));
        }

        $tasks = $profile->tasks()->with('template')
            ->orderByRaw('due_date is null')->orderBy('due_date')->orderBy('sort_order')->get();

        $phases = ChecklistTemplate::PHASES;
        $groups = $tasks->groupBy(fn ($task) => $task->template?->wedding_phase ?? 'lainnya')
            ->sortBy(fn ($items, $phase) => array_search($phase, array_keys($phases)) === false ? 99 : array_search($phase, array_keys($phases)));

        $done = $tasks->where('status', 'completed')->count();

        return view('checklist.index', [
            'profile' => $profile,
            'groups' => $groups,
            'phases' => $phases + ['lainnya' => 'Tugas Tambahan'],
            'total' => $tasks->count(),
            'done' => $done,
            'percent' => $tasks->count() ? (int) round($done / $tasks->count() * 100) : 0,
            'overdue' => $tasks->where('status', '!=', 'completed')->filter(fn ($t) => $t->due_date?->isPast())->count(),
            'upcoming' => $tasks->where('status', '!=', 'completed')->whereNotNull('due_date')->first(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'due_date' => ['nullable', 'date'],
        ]);

        $this->profile($request)->tasks()->create($data + ['status' => 'todo', 'sort_order' => 1000]);

        return redirect('/checklist')->with('status', 'Tugas ditambahkan.');
    }

    public function toggle(Request $request, string $id)
    {
        $task = $this->ownTask($request, $id);
        $done = ! $task->isDone();
        $task->update(['status' => $done ? 'completed' : 'todo', 'completed_at' => $done ? now() : null]);

        return redirect('/checklist');
    }

    public function destroy(Request $request, string $id)
    {
        $this->ownTask($request, $id)->delete();

        return redirect('/checklist')->with('status', 'Tugas dihapus.');
    }

    public function updateDate(Request $request)
    {
        $data = $request->validate(['wedding_date' => ['required', 'date', 'after:today']]);
        $profile = $this->profile($request);
        $profile->update($data);

        // Isi tenggat tugas bawaan yang belum punya tanggal.
        $profile->tasks()->with('template')->whereNotNull('template_id')->whereNull('due_date')->get()
            ->each(fn ($task) => $task->update(['due_date' => $this->dueDate($profile, $task->template)]));

        return redirect('/checklist')->with('status', 'Tanggal pernikahan disimpan.');
    }

    private function profile(Request $request): WeddingProfile
    {
        return WeddingProfile::where('user_id', $request->user()->id)->latest()->first()
            ?? WeddingProfile::create(['user_id' => $request->user()->id]);
    }

    private function ownTask(Request $request, string $id): WeddingTask
    {
        return WeddingTask::whereKey($id)
            ->whereHas('weddingProfile', fn ($q) => $q->where('user_id', $request->user()->id))
            ->firstOrFail();
    }

    private function dueDate(WeddingProfile $profile, ?ChecklistTemplate $template)
    {
        if (! $profile->wedding_date || $template?->days_before_wedding === null) {
            return null;
        }

        return $profile->wedding_date->copy()->subDays($template->days_before_wedding);
    }
}
