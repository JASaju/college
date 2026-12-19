<?php

namespace App\Http\Controllers;

use App\Models\Member;

class MemberController extends Controller
{
    public function index(string $category)
    {
        abort_unless(array_key_exists($category, config('college.members')), 404);

        return view('members', [
            'category' => $category,
            'title' => config("college.members.{$category}"),
            'members' => Member::where('category', $category)->orderBy('rank')->orderBy('id')->get(),
        ]);
    }
}
