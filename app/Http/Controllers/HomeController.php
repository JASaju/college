<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Notice;
use App\Models\Picture;
use App\Models\Student;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'slides' => Picture::where('is_slide', true)->latest()->get(),
            'gallery' => Picture::latest()->limit(6)->get(),
            'notices' => Notice::orderByDesc('notice_date')->orderByDesc('id')->limit(7)->get(),
            'chairman' => Member::where('category', 'committee')->orderBy('rank')->first(),
            'principal' => Member::where('category', 'teacher')->orderBy('rank')->first(),
            'stats' => [
                'students' => Student::where('status', 'current')->count(),
                'teachers' => Member::where('category', 'teacher')->count(),
                'staff' => Member::where('category', 'staff')->count(),
                'notices' => Notice::count(),
            ],
        ]);
    }
}
