<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Kategori tidak dihapus karena dipakai layanan dan langkah "Bangun Pernikahanmu";
 * nonaktifkan untuk menyembunyikannya. Slug dibuat sekali agar URL /kategori/{slug} tetap.
 */
class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::whereNull('parent_id')->withCount('services')
            ->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.category.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.category.form', ['category' => new Category(['status' => 'active', 'sort_order' => 0])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $slug = Str::slug($data['name']);
        if (Category::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::lower(Str::random(4));
        }

        Category::create($data + ['slug' => $slug]);

        return redirect('/admin/categories')->with('status', 'Kategori "' . $data['name'] . '" ditambahkan.');
    }

    public function edit(string $id)
    {
        return view('admin.category.form', ['category' => Category::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);
        $category->update($this->validated($request));

        return redirect('/admin/categories')->with('status', 'Kategori "' . $category->name . '" diperbarui.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'icon' => ['nullable', 'string', 'max:100'],
            'image_url' => ['nullable', 'url', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);
        $data['sort_order'] ??= 0;

        return $data;
    }
}
