<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Photo;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index()
    {
        $categories = Category::with(['photos' => function($q) { $q->latest(); }])->get();
        return view('galeri.index', compact('categories'));
    }

    public function show($kategori)
    {
        $category = Category::where('slug', $kategori)->with('photos')->first();
        if (!$category) {
            abort(404);
        }

        $photos = $category->photos;
        return view('galeri.show', compact('category', 'photos'));
    }
public function ekstrakurikuler()
{
    $galeri = Category::where('slug', 'ekstrakurikuler')->first()?->photos ?? collect();
}
}