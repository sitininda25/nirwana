<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Category;
use App\Models\Photo;
use App\Models\Galeri;
use App\Models\Informasi;

class HomeController extends Controller
{
    public function index()
    {
        $departments = Department::latest()->take(6)->get();
        $categories = Category::latest()->take(6)->get();
        $photos = Photo::latest()->take(8)->get();
        $galeris = Galeri::latest()->get();

        return view('home', compact('departments', 'categories', 'photos', 'galeris'));
    }
}
