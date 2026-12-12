<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

/**
 * "Bangun Pernikahanmu": pengunjung dapat memilih satu atau lebih layanan vendor di tiap kategori.
 * Pilihan disimpan di session sebagai [category_id => [service_id, ...]].
 */
class BuildWeddingController extends Controller
{
    private const SESSION_KEY = 'build_wedding';

    /** Kategori ini berisi paket jadi, bukan layanan satuan, jadi bukan langkah. */
    private const PACKAGE_CATEGORY = 'complete-wedding';

    public function start()
    {
        $first = $this->steps()->first();
        abort_unless($first, 404);

        return redirect('/paket/custom/' . $first->slug);
    }

    public function step(string $slug)
    {
        $steps = $this->steps();
        $category = $steps->firstWhere('slug', $slug) ?? abort(404);

        $services = $this->availableServices()
            ->with(['vendor', 'media'])
            ->withAvg(['reviews' => fn ($q) => $q->where('status', 'published')], 'rating')
            ->withCount(['reviews' => fn ($q) => $q->where('status', 'published')])
            ->where('category_id', $category->id)
            ->orderBy('price')
            ->paginate(12);

        return view('paket.custom.step', [
            'steps' => $steps,
            'category' => $category,
            'services' => $services,
            'selection' => $this->selection($steps),
            'nextUrl' => $this->urlAfter($steps, $category),
        ]);
    }

    public function select(Request $request, string $slug)
    {
        $steps = $this->steps();
        $category = $steps->firstWhere('slug', $slug) ?? abort(404);

        $request->validate(['service_id' => ['required', 'string']]);

        $service = $this->availableServices()
            ->where('category_id', $category->id)
            ->findOrFail($request->input('service_id'));

        $key = self::SESSION_KEY . '.' . $category->id;
        $current = array_values(Arr::wrap($request->session()->get($key, [])));
        if (! in_array($service->id, $current, true)) {
            $current[] = $service->id;
            $request->session()->put($key, $current);
        }

        if ($request->boolean('go_next')) {
            return redirect($this->urlAfter($steps, $category));
        }

        $target = $request->input('redirect') === 'review'
            ? '/paket/custom/review'
            : '/paket/custom/' . $category->slug;

        return redirect($target)->with('status', "\"{$service->name}\" ditambahkan ke {$category->name}.");
    }

    public function remove(Request $request, string $slug)
    {
        $category = $this->steps()->firstWhere('slug', $slug) ?? abort(404);
        $key = self::SESSION_KEY . '.' . $category->id;

        if ($serviceId = $request->input('service_id')) {
            $remaining = array_values(array_filter(
                Arr::wrap($request->session()->get($key, [])),
                fn ($id) => $id !== $serviceId
            ));

            if ($remaining === []) {
                $request->session()->forget($key);
            } else {
                $request->session()->put($key, $remaining);
            }
        } else {
            $request->session()->forget($key);
        }

        $target = $request->input('redirect') === 'review'
            ? '/paket/custom/review'
            : '/paket/custom/' . $category->slug;

        return redirect($target);
    }

    public function reset(Request $request)
    {
        $request->session()->forget(self::SESSION_KEY);

        return redirect('/paket/custom');
    }

    public function review()
    {
        $steps = $this->steps();

        return view('paket.custom.review', [
            'steps' => $steps,
            'selection' => $this->selection($steps),
        ]);
    }

    private function steps(): Collection
    {
        return Category::whereNull('parent_id')
            ->where('status', 'active')
            ->where('slug', '!=', self::PACKAGE_CATEGORY)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    private function availableServices()
    {
        return Service::where('status', 'active')
            ->whereHas('vendor', fn ($v) => $v->where('status', 'active'))
            ->whereHas('media', fn ($m) => $m->whereNotNull('url')->where('url', '!=', ''));
    }

    /** Layanan terpilih yang masih tersedia, dikelompokkan per category_id sesuai urutan langkah. */
    private function selection(Collection $steps): Collection
    {
        $chosen = session(self::SESSION_KEY, []);
        $allIds = collect($steps)
            ->flatMap(fn ($c) => Arr::wrap($chosen[$c->id] ?? []))
            ->filter()
            ->unique()
            ->values()
            ->all();

        if ($allIds === []) {
            return collect();
        }

        $services = $this->availableServices()
            ->with(['vendor', 'media'])
            ->whereIn('id', $allIds)
            ->get()
            ->keyBy('id');

        return $steps->mapWithKeys(function ($category) use ($chosen, $services) {
            $items = collect(Arr::wrap($chosen[$category->id] ?? []))
                ->unique()
                ->map(fn ($id) => $services->get($id))
                ->filter()
                ->values();

            return $items->isNotEmpty() ? [$category->id => $items] : [];
        });
    }

    private function urlAfter(Collection $steps, Category $category): string
    {
        $index = $steps->search(fn ($c) => $c->id === $category->id);
        $next = $steps->get($index + 1);

        return $next ? url('/paket/custom/' . $next->slug) : url('/paket/custom/review');
    }
}
