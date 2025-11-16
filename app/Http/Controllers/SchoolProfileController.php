<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;

class SchoolProfileController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $defaults = [
            'school_name' => 'SMKN 4 Bogor',
            'description' => "SMKN 4 Bogor merupakan sekolah kejuruan berbasis Teknologi Informasi dan Komunikasi, didirikan pada tahun 2008 dan resmi dibuka pada tahun 2009. Berlokasi di Jalan Raya Tajur Kp. Buntar, Muarasari, Bogor, sekolah ini berdiri di atas lahan seluas 12.724 m² dengan fasilitas yang lengkap. Saat ini memiliki 54 tenaga pengajar dan 22 staf tata usaha, di bawah kepemimpinan Drs. Mulya Mulprihartono, M.Si",
            'principal_name' => 'Drs. Mulya Mulprihartono, M.Si',
            'vision' => 'Terwujudnya SMK Pusat Keunggulan melalui terciptanya pelajar Pancasila yang berbasis teknologi, berwawasan lingkungan, dan berwirausahaan.',
            'mission' => "Mewujudkan karakter pelajar Pancasila yang beriman dan bertaqwa kepada Tuhan Yang Maha Esa.\nMengembangkan pembelajaran berbasis Teknologi Informasi.\nMengembangkan sekolah yang berwawasan Adiwiyata Mandiri.\nMengembangkan usaha dalam berbagai bidang secara optimal.",
        ];

        return view('admin.school_profiles.index', compact('profile', 'defaults'));
    }

    public function create()
    {
        $defaults = [
            'school_name' => 'SMKN 4 Bogor',
            'description' => "SMKN 4 Bogor merupakan sekolah kejuruan berbasis Teknologi Informasi dan Komunikasi, didirikan pada tahun 2008 dan resmi dibuka pada tahun 2009. Berlokasi di Jalan Raya Tajur Kp. Buntar, Muarasari, Bogor, sekolah ini berdiri di atas lahan seluas 12.724 m² dengan fasilitas yang lengkap. Saat ini memiliki 54 tenaga pengajar dan 22 staf tata usaha, di bawah kepemimpinan Drs. Mulya Mulprihartono, M.Si",
            'principal_name' => 'Drs. Mulya Mulprihartono, M.Si',
            'vision' => 'Terwujudnya SMK Pusat Keunggulan melalui terciptanya pelajar Pancasila yang berbasis teknologi, berwawasan lingkungan, dan berwirausahaan.',
            'mission' => "Mewujudkan karakter pelajar Pancasila yang beriman dan bertaqwa kepada Tuhan Yang Maha Esa.\nMengembangkan pembelajaran berbasis Teknologi Informasi.\nMengembangkan sekolah yang berwawasan Adiwiyata Mandiri.\nMengembangkan usaha dalam berbagai bidang secara optimal.",
        ];

        return view('admin.school_profiles.edit', ['profile' => new Profile, 'defaults' => $defaults]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'school_name' => 'required|string|max:255',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'description' => 'nullable|string',
            'principal_name' => 'nullable|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'banner' => 'nullable|image|max:4096',
            'principal_photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('profiles', 'public');
        }
        if ($request->hasFile('banner')) {
            $data['banner'] = $request->file('banner')->store('profiles', 'public');
        }
        if ($request->hasFile('principal_photo')) {
            $data['principal_photo'] = $request->file('principal_photo')->store('profiles', 'public');
        }

        $profile = Profile::create($data);

        return Redirect::route('school-profiles.index')->with('success', 'Profil sekolah berhasil dibuat.');
    }

    public function edit(Profile $profile)
    {
        return view('admin.school_profiles.edit', compact('profile'));
    }

    public function update(Request $request, Profile $profile)
    {
        $data = $request->validate([
            'school_name' => 'required|string|max:255',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'description' => 'nullable|string',
            'principal_name' => 'nullable|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'banner' => 'nullable|image|max:4096',
            'principal_photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            // delete old
            if ($profile->logo) { Storage::disk('public')->delete($profile->logo); }
            $data['logo'] = $request->file('logo')->store('profiles', 'public');
        }
        if ($request->hasFile('banner')) {
            if ($profile->banner) { Storage::disk('public')->delete($profile->banner); }
            $data['banner'] = $request->file('banner')->store('profiles', 'public');
        }
        if ($request->hasFile('principal_photo')) {
            if ($profile->principal_photo) { Storage::disk('public')->delete($profile->principal_photo); }
            $data['principal_photo'] = $request->file('principal_photo')->store('profiles', 'public');
        }

        $profile->update($data);

        return Redirect::route('school-profiles.index')->with('success', 'Profil sekolah berhasil diperbarui.');
    }

    public function destroy(Profile $profile)
    {
        if ($profile->logo) { Storage::disk('public')->delete($profile->logo); }
        if ($profile->banner) { Storage::disk('public')->delete($profile->banner); }
        $profile->delete();
        return Redirect::route('school-profiles.index')->with('success', 'Profil sekolah dihapus.');
    }

    /**
     * Clear a specific section/field from the profile (e.g. description, vision, mission, principal_photo, logo, banner)
     */
    public function clearSection(Request $request, Profile $profile)
    {
        $data = $request->validate([
            'field' => 'required|string'
        ]);

        $field = $data['field'];

        // Support composite keys: 'principal' -> clear principal_name + principal_photo
        // 'description' -> clear description + logo
        if ($field === 'principal') {
            if ($profile->principal_photo) { Storage::disk('public')->delete($profile->principal_photo); }
            $profile->principal_photo = null;
            $profile->principal_name = null;
        } elseif ($field === 'description') {
            if ($profile->logo) { Storage::disk('public')->delete($profile->logo); }
            $profile->logo = null;
            $profile->description = null;
        } else {
            // If the field is one of the stored files, delete the file from disk
            if (in_array($field, ['logo', 'banner', 'principal_photo'])) {
                if ($profile->{$field}) { Storage::disk('public')->delete($profile->{$field}); }
                $profile->{$field} = null;
            }

            // For text fields, just null them
            if (in_array($field, ['vision', 'mission', 'principal_name', 'school_name'])) {
                $profile->{$field} = null;
            }
        }

        $profile->save();

        return Redirect::route('school-profiles.index')->with('success', 'Bagian "' . $field . '" berhasil dihapus.');
    }
}
