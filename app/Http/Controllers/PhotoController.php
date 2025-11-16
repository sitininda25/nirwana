<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class PhotoController extends Controller
{
    public function index()
    {
        $photos = Photo::latest()->get();

        if (request()->routeIs('photos.*')) {
            return view('admin.photos.index', compact('photos'));
        }

        return view('galeri.index', compact('photos'));
    }

    public function create()
    {
        $categories = \App\Models\Category::orderBy('name')->get();
        return view('admin.photos.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'image'        => 'required|image|max:51200', // max 50MB
            'category_id'  => 'nullable|exists:categories,id',
        ]);

        $file = $request->file('image');

        try {
            // === Upload ke Cloudinary via HTTP API ===
            $response = Http::asMultipart()->post(
                "https://api.cloudinary.com/v1_1/" . env('CLOUDINARY_CLOUD_NAME') . "/image/upload",
                [
                    [
                        'name'     => 'file',
                        'contents' => fopen($file->getRealPath(), 'r'),
                        'filename' => $file->getClientOriginalName(),
                    ],
                    [
                        'name'     => 'upload_preset',
                        'contents' => env('CLOUDINARY_UPLOAD_PRESET', 'galeri'),
                    ],
                ]
            );

            $result = $response->json();

            if (!isset($result['secure_url'])) {
                return back()->withErrors([
                    'image' => 'Cloudinary upload error: ' . ($result['error']['message'] ?? 'Unknown error')
                ]);
            }

            // Simpan ke DB
            $data = [
                'title'        => $request->title,
                'description'  => $request->description,
                'image_path'   => $result['secure_url'],
                'cloud_id'     => $result['public_id'], // penting buat delete
                'category_id'  => $request->category_id,
            ];

            if (Schema::hasColumn('photos', 'image')) {
                $data['image'] = $result['secure_url'];
            }

            $photo = Photo::create($data);

        } catch (\Exception $e) {
            return back()->withErrors(['image' => 'Cloudinary error: ' . $e->getMessage()]);
        }

        return redirect()->route('photos.index')->with('success', 'Foto berhasil ditambahkan!');
    }

    public function edit(Photo $photo)
    {
        $categories = \App\Models\Category::orderBy('name')->get();
        return view('admin.photos.edit', compact('photo', 'categories'));
    }

    public function update(Request $request, Photo $photo)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'image'       => 'nullable|image|max:51200',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $data = [
            'title'       => $request->title,
            'category_id' => $request->category_id ?? null,
        ];

        // ===== Jika update gambar =====
        if ($request->hasFile('image')) {

            // Hapus dari Cloudinary
            if ($photo->cloud_id) {
                Http::withBasicAuth(env('CLOUDINARY_API_KEY'), env('CLOUDINARY_API_SECRET'))
                    ->delete(
                        "https://api.cloudinary.com/v1_1/" . env('CLOUDINARY_CLOUD_NAME') . "/resources/image/upload",
                        [
                            'public_ids' => [$photo->cloud_id],
                        ]
                    );
            }

            // Upload baru
            $file = $request->file('image');
            $response = Http::asMultipart()->post(
                "https://api.cloudinary.com/v1_1/" . env('CLOUDINARY_CLOUD_NAME') . "/image/upload",
                [
                    [
                        'name'     => 'file',
                        'contents' => fopen($file->getRealPath(), 'r'),
                        'filename' => $file->getClientOriginalName(),
                    ],
                    [
                        'name'     => 'upload_preset',
                        'contents' => env('CLOUDINARY_UPLOAD_PRESET', 'galeri'),
                    ],
                ]
            );

            $result = $response->json();

            if (!isset($result['secure_url'])) {
                return back()->withErrors([
                    'image' => 'Cloudinary upload error: ' . ($result['error']['message'] ?? 'Unknown error')
                ]);
            }

            $data['image_path'] = $result['secure_url'];
            $data['cloud_id']   = $result['public_id'];

            if (Schema::hasColumn('photos', 'image')) {
                $data['image'] = $result['secure_url'];
            }
        }

        $photo->update($data);

        return redirect()->route('photos.index')->with('success', 'Foto berhasil diperbarui!');
    }

    public function destroy(Photo $photo)
    {
        try {
            if ($photo->cloud_id) {
                Http::withBasicAuth(env('CLOUDINARY_API_KEY'), env('CLOUDINARY_API_SECRET'))
                    ->delete(
                        "https://api.cloudinary.com/v1_1/" . env('CLOUDINARY_CLOUD_NAME') . "/resources/image/upload",
                        [
                            'public_ids' => [$photo->cloud_id],
                        ]
                    );
            }
        } catch (\Exception $e) {
            // abaikan error Cloudinary
        }

        $photo->delete();

        return redirect()->route('photos.index')->with('success', 'Foto berhasil dihapus!');
    }
}
