<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use App\Support\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Layanan tidak dihapus agar riwayat booking tetap utuh; vendor cukup menonaktifkannya.
 */
class ServiceController extends Controller
{
    public const PRICE_TYPES = ['fixed' => 'Harga tetap', 'starting_from' => 'Mulai dari', 'hourly' => 'Per jam'];

    public function index(Request $request)
    {
        $vendor = $request->user()->vendor;
        $services = $vendor->services()->with(['category', 'media'])->orderBy('status')->orderBy('name')->get();

        return view('mitra.layanan.index', compact('vendor', 'services'));
    }

    public function create(Request $request)
    {
        return $this->form($request, new Service(['status' => 'active', 'price_type' => 'fixed']));
    }

    public function store(Request $request)
    {
        $vendor = $request->user()->vendor;
        $data = $this->validated($request);

        $service = $vendor->services()->create(collect($data)->except('photo')->all() + [
            'slug' => Str::slug($data['name']) . '-' . Str::lower(Str::random(5)),
        ]);
        $this->savePhoto($request, $service);

        return redirect('/mitra/layanan')->with('status', 'Layanan "' . $service->name . '" ditambahkan.');
    }

    public function edit(Request $request, string $id)
    {
        return $this->form($request, $this->findOwned($request, $id));
    }

    public function update(Request $request, string $id)
    {
        $service = $this->findOwned($request, $id);
        $data = $this->validated($request);

        $service->update(collect($data)->except('photo')->all());

        if ($request->boolean('remove_photo') && ! $request->hasFile('photo')) {
            $service->media()->get()->each->delete();
        } else {
            $this->savePhoto($request, $service);
        }

        return redirect('/mitra/layanan')->with('status', 'Layanan "' . $service->name . '" diperbarui.');
    }

    public function destroy(Request $request, string $id)
    {
        $service = $this->findOwned($request, $id);
        $name = $service->name;
        $service->delete();

        return redirect('/mitra/layanan')->with('status', 'Layanan "' . $name . '" dan medianya telah dihapus.');
    }

    private function form(Request $request, Service $service)
    {
        return view('mitra.layanan.form', [
            'vendor' => $request->user()->vendor,
            'service' => $service,
            'categories' => $this->categories()->get(),
            'priceTypes' => self::PRICE_TYPES,
        ]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', Rule::in($this->categories()->pluck('id'))],
            'name' => ['required', 'string', 'max:200'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'integer', 'min:0'],
            'price_type' => ['required', Rule::in(array_keys(self::PRICE_TYPES))],
            'unit' => ['nullable', 'string', 'max:50'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'photo' => ['nullable', 'image', 'max:3072'],
        ], [
            'photo.max' => 'Ukuran foto layanan maksimal 3 MB.',
        ]);
    }

    /** Kategori layanan satuan (paket jadi tidak termasuk). */
    private function categories()
    {
        return Category::whereNull('parent_id')->where('status', 'active')
            ->where('slug', '!=', 'complete-wedding')
            ->orderBy('sort_order')->orderBy('name');
    }

    /** Foto baru menggantikan foto utama layanan tanpa menyisakan sampah di storage. */
    private function savePhoto(Request $request, Service $service): void
    {
        if (! $request->hasFile('photo')) {
            return;
        }

        $primaryMedia = $service->media()->orderBy('sort_order')->first();
        $url = ImageUploader::replacePublic(
            $request->file('photo'),
            'services',
            $primaryMedia?->url,
            1600,
            88,
        );

        if ($primaryMedia) {
            $primaryMedia->update([
                'media_type' => 'image',
                'url' => $url,
                'alt_text' => $service->name,
                'sort_order' => 0,
            ]);

            return;
        }

        $service->media()->create([
            'media_type' => 'image',
            'url' => $url,
            'alt_text' => $service->name,
            'sort_order' => 0,
        ]);
    }

    private function findOwned(Request $request, string $id): Service
    {
        return $request->user()->vendor->services()->findOrFail($id);
    }
}
