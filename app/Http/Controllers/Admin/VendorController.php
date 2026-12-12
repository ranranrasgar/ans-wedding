<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Review;
use App\Models\Setting;
use App\Models\Vendor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class VendorController extends Controller
{
    public const VERIFICATION = ['pending' => 'Menunggu', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak', 'unverified' => 'Belum Diajukan'];

    public const STATUS = ['active' => 'Aktif', 'inactive' => 'Nonaktif', 'suspended' => 'Ditangguhkan'];

    public const SORT_COLUMNS = [
        'name' => 'name',
        'city' => 'city',
        'services_count' => 'services_count',
        'average_rating' => 'average_rating',
        'verification_status' => 'verification_status',
        'status' => 'status',
        'created_at' => 'created_at',
    ];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:120'],
            'verifikasi' => ['nullable', Rule::in(array_keys(self::VERIFICATION))],
            'status' => ['nullable', Rule::in(array_keys(self::STATUS))],
            'sort' => ['nullable', Rule::in(array_keys(self::SORT_COLUMNS))],
            'dir' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);

        $sort = $filters['sort'] ?? 'created_at';
        $dir = $filters['dir'] ?? 'desc';

        $vendors = Vendor::withCount('services')
            ->with(['services.category', 'packages.category'])
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$term}%")
                ->orWhere('city', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")))
            ->when($filters['kategori'] ?? null, fn ($q, $catSlug) => $q->where(fn ($w) => $w
                ->whereHas('services.category', fn ($c) => $c->where('slug', $catSlug))
                ->orWhereHas('packages.category', fn ($c) => $c->where('slug', $catSlug))))
            ->when($filters['verifikasi'] ?? null, fn ($q, $v) => $q->where('verification_status', $v))
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->orderBy(self::SORT_COLUMNS[$sort], $dir)
            ->when($sort !== 'created_at', fn ($q) => $q->latest('created_at'))
            ->paginate(20)
            ->withQueryString();

        $categories = Category::whereNull('parent_id')
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.vendor.index', [
            'vendors' => $vendors,
            'filters' => $filters,
            'categories' => $categories,
            'verification' => self::VERIFICATION,
            'statuses' => self::STATUS,
            'sort' => $sort,
            'dir' => $dir,
        ]);
    }

    public function show(string $id)
    {
        $vendor = Vendor::with(['user', 'services.category', 'packages.category'])->findOrFail($id);

        return view('admin.vendor.show', [
            'vendor' => $vendor,
            'bookings' => Booking::with(['vendor', 'weddingProfile'])->where('vendor_id', $vendor->id)->latest()->limit(10)->get(),
            'verification' => self::VERIFICATION,
            'statuses' => self::STATUS,
        ]);
    }

    public function edit(string $id)
    {
        $vendor = Vendor::with('user')->findOrFail($id);

        return view('admin.vendor.edit', [
            'vendor' => $vendor,
            'verification' => self::VERIFICATION,
            'statuses' => self::STATUS,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $vendor = Vendor::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:500'],
            'description' => ['nullable', 'string', 'max:5000'],
            'verification_status' => ['required', Rule::in(array_keys(self::VERIFICATION))],
            'status' => ['required', Rule::in(array_keys(self::STATUS))],
            'logo' => ['nullable', 'image', 'max:2048'],
            'cover' => ['nullable', 'image', 'max:4096'],
        ]);

        $payload = [
            'name' => $data['name'],
            'city' => $data['city'],
            'province' => $data['province'] ?? null,
            'address' => $data['address'] ?? null,
            'phone' => ! empty($data['phone']) ? trim($data['phone']) : null,
            'email' => $data['email'] ?? null,
            'website_url' => $data['website_url'] ?? null,
            'description' => $data['description'] ?? null,
            'verification_status' => $data['verification_status'],
            'status' => $data['status'],
        ];

        if ($data['name'] !== $vendor->name) {
            $payload['slug'] = Vendor::uniqueSlug($data['name'], $vendor->id);
        }

        if ($request->hasFile('logo')) {
            $payload['logo_url'] = $this->replacePublicUpload($request->file('logo'), 'vendors/logos', $vendor->logo_url);
        }

        if ($request->hasFile('cover')) {
            $payload['cover_url'] = $this->replacePublicUpload($request->file('cover'), 'vendors/covers', $vendor->cover_url);
        }

        $vendor->update($payload);

        return redirect()->route('admin.vendors.show', $vendor->id)
            ->with('status', 'Data vendor "' . $vendor->name . '" berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $vendor = Vendor::findOrFail($id);
        $name = $vendor->name;

        $vendor->update(['status' => 'inactive']);
        $vendor->delete();

        return redirect()->route('admin.vendors')
            ->with('status', 'Vendor "' . $name . '" telah dihapus dari direktori.');
    }

    public function pdf(Request $request, string $id)
    {
        $vendor = Vendor::with([
            'user',
            'services' => fn ($q) => $q->where('status', 'active')->with('category')->orderBy('category_id')->orderBy('price'),
            'packages' => fn ($q) => $q->where('status', 'active')->with(['category', 'items.service'])->orderBy('base_price'),
            'portfolios' => fn ($q) => $q->where('status', 'active')->latest()->limit(6),
        ])->findOrFail($id);

        $reviewsQuery = Review::where('vendor_id', $vendor->id)->where('status', 'published');
        $reviewCount = (clone $reviewsQuery)->count();
        $reviewAverage = $reviewCount > 0 ? round((float) (clone $reviewsQuery)->avg('rating'), 1) : (float) $vendor->average_rating;
        $reviews = (clone $reviewsQuery)->with('user')->latest()->limit(5)->get();

        $categories = $vendor->services->pluck('category.name')
            ->merge($vendor->packages->pluck('category.name'))
            ->filter()
            ->unique()
            ->values();

        $site = Setting::allValues();
        $siteLogoData = $this->toBase64DataUri(public_path('logo.png'), true);
        $coverData = $this->resolveAssetToDataUri($vendor->cover_url);
        $logoData = $this->resolveAssetToDataUri($vendor->logo_url);

        $pdf = Pdf::loadView('admin.vendor.pdf', [
            'vendor' => $vendor,
            'categories' => $categories,
            'reviews' => $reviews,
            'reviewCount' => $reviewCount ?: $vendor->total_reviews,
            'reviewAverage' => $reviewAverage,
            'site' => $site,
            'siteLogoData' => $siteLogoData,
            'coverData' => $coverData,
            'logoData' => $logoData,
            'generatedAt' => now(),
            'documentRef' => 'ANS-PROPOSAL-' . strtoupper(substr(str_replace('-', '', $vendor->id), 0, 8)),
        ])->setPaper('a4', 'portrait');

        $filename = 'Profil-Vendor-' . $vendor->slug . '.pdf';

        return $request->boolean('download')
            ? $pdf->download($filename)
            : $pdf->stream($filename);
    }

    public function updateVerification(Request $request, string $id)
    {
        $data = $request->validate(['verification_status' => ['required', Rule::in(['verified', 'rejected', 'pending'])]]);
        $vendor = Vendor::findOrFail($id);
        $vendor->update($data);

        return back()->with('status', $vendor->name . ': ' . self::VERIFICATION[$data['verification_status']] . '.');
    }

    public function updateStatus(Request $request, string $id)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(self::STATUS))]]);
        $vendor = Vendor::findOrFail($id);
        $vendor->update($data);

        return back()->with('status', $vendor->name . ' kini ' . self::STATUS[$data['status']] . '.');
    }

    private function replacePublicUpload(UploadedFile $file, string $directory, ?string $currentUrl): string
    {
        if ($currentUrl && str_starts_with($currentUrl, '/storage/')) {
            Storage::disk('public')->delete(substr($currentUrl, strlen('/storage/')));
        }

        return '/storage/' . ltrim($file->store($directory, 'public'), '/');
    }

    private function resolveAssetToDataUri(?string $url): ?string
    {
        if (! filled($url)) {
            return null;
        }

        if (str_starts_with($url, '/storage/')) {
            $rel = substr($url, strlen('/storage/'));
            if (Storage::disk('public')->exists($rel)) {
                return $this->toBase64DataUri(Storage::disk('public')->path($rel), true);
            }
        }

        if (app()->runningUnitTests()) {
            return null;
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            try {
                $resp = Http::timeout(3)->get($url);
                if ($resp->successful() && str_starts_with((string) $resp->header('Content-Type'), 'image/')) {
                    $mime = strtok((string) $resp->header('Content-Type'), ';');

                    return 'data:' . $mime . ';base64,' . base64_encode($resp->body());
                }
            } catch (\Throwable) {
                return null;
            }
        }

        return null;
    }

    private function toBase64DataUri(string $path, bool $isLocalPath = false): ?string
    {
        if (! $isLocalPath || ! is_file($path)) {
            return null;
        }

        $mime = mime_content_type($path) ?: 'image/png';
        $bytes = @file_get_contents($path);

        return $bytes ? 'data:' . $mime . ';base64,' . base64_encode($bytes) : null;
    }
}
