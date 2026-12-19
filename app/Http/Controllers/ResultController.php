<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Result;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        $result = null;
        $searched = $request->filled('academic_year_id');

        if ($searched) {
            $data = $request->validate([
                'academic_year_id' => 'required|exists:academic_years,id',
                'class_level' => 'required|integer|in:'.implode(',', array_keys(config('college.classes'))),
                'term' => 'required|integer|in:'.implode(',', array_keys(config('college.terms'))),
            ]);

            $result = Result::where($data)->whereNotNull('file_path')->first();
        }

        return view('results', [
            'years' => AcademicYear::orderByDesc('name')->get(),
            'result' => $result,
            'searched' => $searched,
        ]);
    }
}
