<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get();
        return view('admin.categories.index', compact('categories'))->with('pageTitle', 'Kategori Foto');
    }

    public function create()
    {
        return view('admin.categories.create')->with('pageTitle', 'Tambah Kategori');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        // generate unique slug from name
        $base = Str::slug($request->input('name')) ?: 'category';
        $slug = $base;
        $i = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        try {
            Category::create(array_merge($request->only(['name', 'description']), ['slug' => $slug]));
            return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan!');
        } catch (\Exception $e) {
            // Log the exception for troubleshooting and return a friendly error message
            report($e);
            return redirect()->route('categories.index')->with('error', 'Terjadi kesalahan saat menambahkan kategori. Silakan coba lagi.');
        }
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'))->with('pageTitle', 'Edit Kategori');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        // update slug if name changed
        $data = $request->only(['name', 'description']);
        if ($request->input('name') !== $category->name) {
            $base = Str::slug($request->input('name')) ?: 'category';
            $slug = $base;
            $i = 1;
            while (Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
                $slug = $base . '-' . $i++;
            }
            $data['slug'] = $slug;
        }

        $category->update($data);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}
