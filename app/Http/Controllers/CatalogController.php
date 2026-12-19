<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Package;
use App\Models\Service;
use App\Models\Review;
use App\Models\Setting;
use App\Models\Vendor;
use App\Models\VendorAvailability;
use Illuminate\Support\Carbon;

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

        $query = Package::with(['vendor', 'category'])
            ->where('status', 'active')
            ->whereHas('vendor', fn ($v) => $v->where('status', 'active'))
            ->whereNotNull('cover_url')
            ->where('cover_url', '!=', '');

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

        $styles = Package::where('status', 'active')
            ->whereHas('vendor', fn ($v) => $v->where('status', 'active'))
            ->whereNotNull('wedding_style')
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
        $package = Package::with(['vendor', 'category', 'items.service.media', 'items.service.category'])
            ->where('status', 'active')
            ->whereHas('vendor', fn ($q) => $q->where('status', 'active'))
            ->where('slug', $slug)
            ->firstOrFail();

        $published = Review::where('package_id', $package->id)->where('status', 'published');
        $reviews = (clone $published)->with('user')->latest()->limit(10)->get();

        // Kategori layanan yang tercakup dalam paket, untuk "Sorotan Pengalaman".
        $highlights = $package->items->pluck('service.category.name')->filter()->unique()->values();

        return view('paket.detail', [
            'package' => $package,
            'reviews' => $reviews,
            // Angka dari ulasan yang benar-benar ada, bukan kolom cache di tabel packages.
            'reviewCount' => (clone $published)->count(),
            'reviewAverage' => (float) (clone $published)->avg('rating'),
            'highlights' => $highlights,
            'whatsappUrl' => $this->whatsappUrl($package->vendor, 'paket "' . $package->name . '"'),
        ]);
    }

    /** Cek apakah vendor paket masih menerima booking pada tanggal tertentu. */
    public function packageAvailability(Request $request, string $slug)
    {
        $package = Package::where('slug', $slug)
            ->where('status', 'active')
            ->whereHas('vendor', fn ($v) => $v->where('status', 'active'))
            ->firstOrFail();

        return $this->availabilityResponse($request, $package->vendor_id);
    }

    public function vendorAvailability(Request $request, string $slug)
    {
        $vendor = Vendor::where('slug', $slug)->where('status', 'active')->firstOrFail();

        return $this->availabilityResponse($request, $vendor->id);
    }

    private function availabilityResponse(Request $request, string $vendorId)
    {
        $data = $request->validate(['tanggal' => ['required', 'date', 'after:today']]);

        $taken = ! VendorAvailability::isVendorAvailable($vendorId, $data['tanggal']);

        $label = Carbon::parse($data['tanggal'])->translatedFormat('d F Y');

        return response()->json([
            'available' => ! $taken,
            'message' => $taken
                ? "Maaf, vendor tidak tersedia pada {$label}. Silakan pilih tanggal lain."
                : "Tanggal {$label} masih tersedia.",
        ]);
    }

    /** Tautan WhatsApp vendor (nomor lokal 08… diubah ke 628…), atau null bila tidak ada nomor. */
    private function whatsappUrl(?Vendor $vendor, ?string $topic = null): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $vendor?->phone);
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        $text = 'Halo ' . $vendor->name . ', saya tertarik dengan ' . ($topic ?? 'layanan Anda') . ' di ' . Setting::value('site_name') . '.';

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($text);
    }

    public function vendors(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kota' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:120'],
        ]);

        $query = Vendor::where('status', 'active')
            ->withCount(['services' => fn ($s) => $s->where('status', 'active')]);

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

    public function category(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)->where('status', 'active')->firstOrFail();

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kota' => ['nullable', 'string', 'max:100'],
            'urut' => ['nullable', 'in:harga_terendah,harga_tertinggi,terbaru'],
        ]);

        $query = Service::with([
            'vendor',
            'media',
            'reviews' => fn ($q) => $q->where('status', 'published')->with('user')->latest(),
        ])
            ->withAvg(['reviews' => fn ($q) => $q->where('status', 'published')], 'rating')
            ->withCount(['reviews' => fn ($q) => $q->where('status', 'published')])
            ->where('category_id', $category->id)
            ->where('status', 'active')
            ->whereHas('vendor', fn ($v) => $v->where('status', 'active'))
            ->whereHas('media', fn ($m) => $m->whereNotNull('url')->where('url', '!=', ''));

        if ($q = $filters['q'] ?? null) {
            $query->where(fn ($w) => $w
                ->where('name', 'like', "%{$q}%")
                ->orWhere('short_description', 'like', "%{$q}%")
                ->orWhereHas('vendor', fn ($v) => $v->where('name', 'like', "%{$q}%")));
        }
        if ($city = $filters['kota'] ?? null) {
            $query->whereHas('vendor', fn ($v) => $v->where('city', 'like', "%{$city}%"));
        }

        match ($filters['urut'] ?? 'harga_terendah') {
            'harga_tertinggi' => $query->orderByDesc('price'),
            'terbaru' => $query->latest(),
            default => $query->orderBy('price'),
        };

        $services = $query->paginate(12)->withQueryString();

        return view('kategori.show', compact('category', 'services', 'filters'));
    }

    public function vendorDetail($slug)
    {
        $vendor = Vendor::where('slug', $slug)->where('status', 'active')->firstOrFail();

        $published = Review::where('vendor_id', $vendor->id)->where('status', 'published');

        return view('vendor.detail', [
            'vendor' => $vendor,
            'services' => $vendor->services()
                ->with(['media', 'category'])
                ->withAvg(['reviews' => fn ($q) => $q->where('status', 'published')], 'rating')
                ->withCount(['reviews' => fn ($q) => $q->where('status', 'published')])
                ->where('status', 'active')
                ->orderBy('price')
                ->get(),
            'packages' => $vendor->packages()->where('status', 'active')->orderBy('base_price')->get(),
            'portfolios' => $vendor->portfolios()->where('status', 'active')->latest()->get(),
            'reviews' => (clone $published)->with(['user', 'service', 'package'])->latest()->limit(8)->get(),
            'reviewCount' => (clone $published)->count(),
            'reviewAverage' => (float) (clone $published)->avg('rating'),
            'whatsappUrl' => $this->whatsappUrl($vendor),
        ]);
    }

    public function serviceDetail(string $slug)
    {
        $service = Service::with([
            'vendor',
            'category',
            'media' => fn ($q) => $q->orderBy('sort_order'),
        ])
            ->where('slug', $slug)
            ->where('status', 'active')
            ->whereHas('vendor', fn ($q) => $q->where('status', 'active'))
            ->firstOrFail();

        $published = Review::where('service_id', $service->id)->where('status', 'published');
        $reviewCount = (clone $published)->count();
        $reviewAverage = $reviewCount > 0 ? round((float) (clone $published)->avg('rating'), 1) : 0.0;

        $reviews = (clone $published)->with('user')->latest()->paginate(10)->withQueryString();

        return view('layanan.detail', [
            'service' => $service,
            'vendor' => $service->vendor,
            'reviews' => $reviews,
            'reviewCount' => $reviewCount,
            'reviewAverage' => $reviewAverage,
            'whatsappUrl' => $this->whatsappUrl($service->vendor, 'layanan "' . $service->name . '"'),
        ]);
    }
}
