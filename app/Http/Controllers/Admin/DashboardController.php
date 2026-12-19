<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\Member;
use App\Models\Notice;
use App\Models\Picture;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'নোটিশ' => Notice::count(),
                'শিক্ষক ও কর্মী' => Member::whereIn('category', ['teacher', 'staff'])->count(),
                'বর্তমান শিক্ষার্থী' => Student::where('status', 'current')->count(),
                'গ্যালারির ছবি' => Picture::count(),
                'চ্যাটবট বার্তা (মোট)' => ChatMessage::where('role', 'user')->count(),
            ],
        ]);
    }
}
