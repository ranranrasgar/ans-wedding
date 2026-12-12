<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Package;
use App\Models\PackageItem;
use App\Models\Service;
use App\Support\Slugger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Pengelolaan Paket Pernikahan & Pricelist milik vendor beserta rincian item layanan di dalamnya.
 */
class PackageController extends Controller
{
    public const STATUSES = [
        'active' => 'Aktif (Tampil di Katalog)',
        'inactive' => 'Nonaktif / Draft',
    ];

    public const WEDDING_STYLES = ['Modern', 'Minimalis', 'Rustic', 'Glamour', 'Adat Jawa', 'Adat Sunda', 'Intimate'];

    public function index(Request $request): View
    {
        $vendor = $request->user()->vendor;

        $packages = Package::with(['category', 'items.service'])
            ->where('vendor_id', $vendor->id)
            ->latest()
            ->get();

        $services = Service::with('category')
            ->where('vendor_id', $vendor->id)
            ->orderBy('name')
            ->get();

        return view('mitra.paket.index', [
            'vendor' => $vendor,
            'packages' => $packages,
            'services' => $services,
            'statuses' => self::STATUSES,
        ]);
    }

    public function create(Request $request): View
    {
        $vendor = $request->user()->vendor;

        return view('mitra.paket.form', [
            'vendor' => $vendor,
            'package' => new Package(['status' => 'active', 'duration_days' => 1]),
            'categories' => Category::orderBy('sort_order')->orderBy('name')->get(),
            'services' => $vendor->services()->orderBy('name')->get(),
            'selectedItems' => collect(),
            'statuses' => self::STATUSES,
            'styles' => self::WEDDING_STYLES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $vendor = $request->user()->vendor;
        $data = $this->validatePackage($request);

        DB::transaction(function () use ($vendor, $data, $request) {
            $coverUrl = $this->resolveCoverUrl($request, $data['cover_url'] ?? null, null);

            $package = Package::create([
                'vendor_id' => $vendor->id,
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => Slugger::unique(Package::class, $data['name'], 'paket'),
                'short_description' => $data['short_description'] ?? null,
                'description' => $data['description'] ?? null,
                'cover_url' => $coverUrl,
                'base_price' => $data['base_price'],
                'original_price' => $data['original_price'] ?? null,
                'guest_capacity' => $data['guest_capacity'] ?? null,
                'duration_days' => $data['duration_days'] ?? 1,
                'wedding_style' => $data['wedding_style'] ?? null,
                'status' => $data['status'],
                'featured' => false,
            ]);

            $this->syncItems($package, $vendor->id, $data['items'] ?? []);
        });

        return redirect('/mitra/paket')->with('status', 'Paket & pricelist baru berhasil ditambahkan.');
    }

    public function edit(Request $request, string $id): View
    {
        $vendor = $request->user()->vendor;
        $package = Package::with('items')->where('vendor_id', $vendor->id)->findOrFail($id);

        return view('mitra.paket.form', [
            'vendor' => $vendor,
            'package' => $package,
            'categories' => Category::orderBy('sort_order')->orderBy('name')->get(),
            'services' => $vendor->services()->orderBy('name')->get(),
            'selectedItems' => $package->items->keyBy('service_id'),
            'statuses' => self::STATUSES,
            'styles' => self::WEDDING_STYLES,
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $vendor = $request->user()->vendor;
        $package = Package::where('vendor_id', $vendor->id)->findOrFail($id);
        $data = $this->validatePackage($request);

        DB::transaction(function () use ($vendor, $package, $data, $request) {
            $coverUrl = $this->resolveCoverUrl($request, $data['cover_url'] ?? null, $package->cover_url);

            $package->update([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $data['name'] !== $package->name
                    ? Slugger::unique(Package::class, $data['name'], 'paket', $package->id)
                    : $package->slug,
                'short_description' => $data['short_description'] ?? null,
                'description' => $data['description'] ?? null,
                'cover_url' => $coverUrl,
                'base_price' => $data['base_price'],
                'original_price' => $data['original_price'] ?? null,
                'guest_capacity' => $data['guest_capacity'] ?? null,
                'duration_days' => $data['duration_days'] ?? 1,
                'wedding_style' => $data['wedding_style'] ?? null,
                'status' => $data['status'],
            ]);

            $this->syncItems($package, $vendor->id, $data['items'] ?? []);
        });

        return redirect('/mitra/paket')->with('status', 'Paket & pricelist berhasil diperbarui.');
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $vendor = $request->user()->vendor;
        $package = Package::where('vendor_id', $vendor->id)->findOrFail($id);
        $package->delete();

        return redirect('/mitra/paket')->with('status', 'Paket berhasil dihapus.');
    }

    private function validatePackage(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'uuid', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:200'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:5000'],
            'base_price' => ['required', 'integer', 'min:0', 'max:10000000000'],
            'original_price' => ['nullable', 'integer', 'gte:base_price', 'max:10000000000'],
            'guest_capacity' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'duration_days' => ['nullable', 'integer', 'min:1', 'max:30'],
            'wedding_style' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(array_keys(self::STATUSES))],
            'cover' => ['nullable', 'image', 'max:4096'],
            'cover_url' => ['nullable', 'string', 'max:500'],
            'items' => ['nullable', 'array'],
            'items.*.selected' => ['nullable', 'boolean'],
            'items.*.quantity' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
        ], [
            'original_price.gte' => 'Harga coret (sebelum diskon) harus lebih besar atau sama dengan harga paket.',
        ]);
    }

    private function syncItems(Package $package, string $vendorId, array $items): void
    {
        $ownedServices = Service::where('vendor_id', $vendorId)->pluck('id')->flip();
        $package->items()->delete();

        $order = 1;
        foreach ($items as $serviceId => $row) {
            if (empty($row['selected']) || ! $ownedServices->has($serviceId)) {
                continue;
            }

            PackageItem::create([
                'package_id' => $package->id,
                'service_id' => $serviceId,
                'quantity' => max(1, (int) ($row['quantity'] ?? 1)),
                'notes' => ! empty($row['notes']) ? trim($row['notes']) : null,
                'sort_order' => $order++,
            ]);
        }
    }

    private function resolveCoverUrl(Request $request, ?string $submittedUrl, ?string $existingUrl): ?string
    {
        if ($request->hasFile('cover')) {
            if ($existingUrl && str_starts_with($existingUrl, '/storage/')) {
                Storage::disk('public')->delete(substr($existingUrl, strlen('/storage/')));
            }

            return '/storage/' . ltrim($request->file('cover')->store('packages/covers', 'public'), '/');
        }

        if ($submittedUrl !== null && trim($submittedUrl) !== '') {
            return trim($submittedUrl);
        }

        return $existingUrl;
    }
}
