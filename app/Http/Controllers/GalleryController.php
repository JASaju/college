<?php

namespace App\Http\Controllers;

use App\Models\Picture;

class GalleryController extends Controller
{
    public function index()
    {
        return view('gallery', ['pictures' => Picture::latest()->paginate(30)]);
    }
}
