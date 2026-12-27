<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PromoController extends Controller
{
    public function index()
    {
        return view('admin.promos.index', [
            'promos' => Promo::with('vendor')->withCount('usages')->withSum('usages', 'discount_amount')->latest()->get(),
            'vendors' => Vendor::where('status', 'active')->orderBy('name')->get(['id', 'name']),
            'editing' => null,
        ]);
    }

    public function edit(string $id)
    {
        return view('admin.promos.index', [
            'promos' => Promo::with('vendor')->withCount('usages')->withSum('usages', 'discount_amount')->latest()->get(),
            'vendors' => Vendor::where('status', 'active')->orderBy('name')->get(['id', 'name']),
            'editing' => Promo::findOrFail($id),
        ]);
    }

    public function store(Request $request)
    {
        Promo::create($this->validated($request));

        return redirect()->route('admin.promos')->with('status', 'Promo dibuat.');
    }

    public function update(Request $request, string $id)
    {
        $promo = Promo::findOrFail($id);
        $promo->update($this->validated($request, $promo));

        return redirect()->route('admin.promos')->with('status', 'Promo diperbarui.');
    }

    public function toggle(string $id)
    {
        $promo = Promo::findOrFail($id);
        $promo->update(['is_active' => ! $promo->is_active]);

        return back()->with('status', 'Promo ' . $promo->code . ($promo->is_active ? ' diaktifkan.' : ' dinonaktifkan.'));
    }

    public function destroy(string $id)
    {
        $promo = Promo::withCount('usages')->findOrFail($id);
        if ($promo->usages_count > 0) {
            return back()->with('error', 'Promo yang sudah dipakai tidak bisa dihapus. Nonaktifkan saja.');
        }
        $promo->delete();

        return back()->with('status', 'Promo dihapus.');
    }

    private function validated(Request $request, ?Promo $promo = null): array
    {
        $request->merge(['code' => Promo::normalizeCode($request->input('code'))]);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('promos', 'code')->ignore($promo?->id)],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'discount_type' => ['required', Rule::in(['percent', 'fixed'])],
            'discount_value' => ['required', 'integer', 'min:1', $request->input('discount_type') === 'percent' ? 'max:100' : 'max:1000000000'],
            'max_discount' => ['nullable', 'integer', 'min:1'],
            'min_order' => ['nullable', 'integer', 'min:0'],
            'quota' => ['nullable', 'integer', 'min:1'],
            'per_user_limit' => ['required', 'integer', 'min:1', 'max:100'],
            'vendor_id' => ['nullable', 'uuid', 'exists:vendors,id'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ], ['code.regex' => 'Kode hanya huruf, angka, - atau _.']);

        $data['min_order'] = (int) ($data['min_order'] ?? 0);
        $data['is_active'] = $promo?->is_active ?? true;

        return $data;
    }
}
