<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;
use App\Models\Category;
use App\Models\Department;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        // statistik utama yang ditampilkan di dashboard
        $totalDepartments = Department::count();
        $totalPhotos = Photo::count(); // dipakai sebagai 'Total Galeri'
        $totalCategories = Category::count();
    // count only admin users for the "Total Admin" card
    $totalAdmins = User::where('is_admin', 1)->count();

        // recent items for quick actions
        $recentPhotos = Photo::latest()->take(6)->get();
        $recentUsers = User::latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'totalDepartments',
            'totalPhotos',
            'totalCategories',
            'totalAdmins',
            'recentPhotos',
            'recentUsers'
        ));
    }
}
