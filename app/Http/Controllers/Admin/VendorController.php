<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VendorController extends Controller
{
    public const VERIFICATION = ['pending' => 'Menunggu', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak', 'unverified' => 'Belum Diajukan'];

    public const STATUS = ['active' => 'Aktif', 'inactive' => 'Nonaktif', 'suspended' => 'Ditangguhkan'];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'verifikasi' => ['nullable', Rule::in(array_keys(self::VERIFICATION))],
            'status' => ['nullable', Rule::in(array_keys(self::STATUS))],
        ]);

        $vendors = Vendor::withCount('services')
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$term}%")->orWhere('city', 'like', "%{$term}%")))
            ->when($filters['verifikasi'] ?? null, fn ($q, $v) => $q->where('verification_status', $v))
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.vendor.index', [
            'vendors' => $vendors,
            'filters' => $filters,
            'verification' => self::VERIFICATION,
            'statuses' => self::STATUS,
        ]);
    }

    public function show(string $id)
    {
        $vendor = Vendor::with(['user', 'services.category'])->findOrFail($id);

        return view('admin.vendor.show', [
            'vendor' => $vendor,
            'bookings' => Booking::with(['vendor', 'weddingProfile'])->where('vendor_id', $vendor->id)->latest()->limit(10)->get(),
            'verification' => self::VERIFICATION,
            'statuses' => self::STATUS,
        ]);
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
}
