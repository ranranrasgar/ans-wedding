<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Package;
use App\Models\Service;
use App\Models\Vendor;

class CatalogController extends Controller
{
    /** Pilihan jumlah tamu: kunci query => [min, max] kapasitas paket. */
    public const GUEST_RANGES = [
        '0-100' => ['< 100 Tamu (Intimate)', 0, 99],
        '100-300' => ['100 - 300 Tamu', 100, 300],
        '300-500' => ['300 - 500 Tamu', 301, 500],
        '500+' => ['> 500 Tamu (Grand)', 501, null],
    ];

    public const PACKAGE_SORTS = [
        'rekomendasi' => 'Rekomendasi',
        'harga_terendah' => 'Harga Terendah',
        'harga_tertinggi' => 'Harga Tertinggi',
        'rating' => 'Rating Tertinggi',
        'terbaru' => 'Terbaru',
    ];

    public function packages(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kota' => ['nullable', 'string', 'max:100'],
            'harga_min' => ['nullable', 'integer', 'min:0'],
            'harga_max' => ['nullable', 'integer', 'min:0'],
            'gaya' => ['nullable', 'array'],
            'gaya.*' => ['string', 'max:50'],
            'tamu' => ['nullable', 'in:' . implode(',', array_keys(self::GUEST_RANGES))],
            'urut' => ['nullable', 'in:' . implode(',', array_keys(self::PACKAGE_SORTS))],
        ]);

        $query = Package::with(['vendor', 'category'])->where('status', 'active');

        if ($q = $filters['q'] ?? null) {
            $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%"));
        }
        if ($city = $filters['kota'] ?? null) {
            $query->whereHas('vendor', fn ($v) => $v->where('city', 'like', "%{$city}%"));
        }
        if (isset($filters['harga_min'])) {
            $query->where('base_price', '>=', $filters['harga_min']);
        }
        if (isset($filters['harga_max'])) {
            $query->where('base_price', '<=', $filters['harga_max']);
        }
        if (! empty($filters['gaya'])) {
            $query->whereIn('wedding_style', $filters['gaya']);
        }
        if ($range = self::GUEST_RANGES[$filters['tamu'] ?? ''] ?? null) {
            [, $min, $max] = $range;
            $query->where('guest_capacity', '>=', $min);
            if ($max !== null) {
                $query->where('guest_capacity', '<=', $max);
            }
        }

        match ($filters['urut'] ?? 'rekomendasi') {
            'harga_terendah' => $query->orderBy('base_price'),
            'harga_tertinggi' => $query->orderByDesc('base_price'),
            'rating' => $query->orderByDesc('average_rating'),
            'terbaru' => $query->latest(),
            default => $query->orderByDesc('featured')->orderByDesc('average_rating'),
        };

        $packages = $query->paginate(12)->withQueryString();

        $styles = Package::where('status', 'active')->whereNotNull('wedding_style')
            ->distinct()->orderBy('wedding_style')->pluck('wedding_style');

        return view('paket.index', [
            'packages' => $packages,
            'filters' => $filters,
            'styles' => $styles,
            'guestRanges' => self::GUEST_RANGES,
            'sorts' => self::PACKAGE_SORTS,
        ]);
    }

    public function packageDetail($slug)
    {
        $package = Package::with(['vendor', 'category', 'items.service.media'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('paket.detail', compact('package'));
    }

    public function vendors(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kota' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:120'],
        ]);

        $query = Vendor::where('status', 'active')->withCount('services');

        if ($q = $filters['q'] ?? null) {
            $query->where('name', 'like', "%{$q}%");
        }
        if ($city = $filters['kota'] ?? null) {
            $query->where('city', 'like', "%{$city}%");
        }
        if ($slug = $filters['kategori'] ?? null) {
            $query->whereHas('services.category', fn ($c) => $c->where('slug', $slug));
        }

        $vendors = $query->orderByRaw("verification_status = 'verified' desc")
            ->orderByDesc('average_rating')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::whereNull('parent_id')->where('status', 'active')
            ->orderBy('sort_order')->orderBy('name')->get();

        return view('vendor.index', compact('vendors', 'filters', 'categories'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->where('status', 'active')->firstOrFail();

        $services = Service::with(['vendor', 'media'])
            ->where('category_id', $category->id)
            ->where('status', 'active')
            ->whereHas('vendor', fn ($v) => $v->where('status', 'active'))
            ->orderBy('price')
            ->paginate(12);

        return view('kategori.show', compact('category', 'services'));
    }

    public function vendorDetail($slug)
    {
        $vendor = \App\Models\Vendor::with(['services', 'packages', 'portfolios'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('vendor.detail', compact('vendor'));
    }
}
