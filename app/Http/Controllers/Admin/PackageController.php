<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PackageController extends Controller
{
    public const STATUS = ['active' => 'Aktif', 'inactive' => 'Nonaktif'];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(self::STATUS))],
        ]);

        $packages = Package::with(['vendor', 'category'])
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$term}%")
                ->orWhereHas('vendor', fn ($v) => $v->where('name', 'like', "%{$term}%"))))
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.package.index', [
            'packages' => $packages,
            'filters' => $filters,
            'statuses' => self::STATUS,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(self::STATUS))]]);
        $package = Package::findOrFail($id);
        $package->update($data + ['featured' => $request->boolean('featured')]);

        return back()->with('status', $package->name . ' diperbarui.');
    }
}
