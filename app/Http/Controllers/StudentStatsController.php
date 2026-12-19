<?php

namespace App\Http\Controllers;

use App\Models\Student;

/** Public, anonymous student counts by class / group / gender (replaces the class & gender info pages). */
class StudentStatsController extends Controller
{
    public function index()
    {
        $rows = Student::where('status', 'current')
            ->selectRaw('class_level, study_group, gender, COUNT(*) as total')
            ->groupBy('class_level', 'study_group', 'gender')
            ->get();

        return view('students', [
            'rows' => $rows,
            'total' => $rows->sum('total'),
            'byClass' => $rows->groupBy('class_level')->map->sum('total'),
            'byGender' => $rows->groupBy('gender')->map->sum('total'),
            'byGroup' => $rows->groupBy('study_group')->map->sum('total'),
        ]);
    }
}
