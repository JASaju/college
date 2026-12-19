<?php

namespace App\Http\Controllers;

use App\Models\AttendanceReport;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $report = null;
        $date = $request->query('date');

        if ($date) {
            $request->validate(['date' => 'date']);
            $report = AttendanceReport::whereDate('report_date', $date)->first();
        }

        return view('attendance', [
            'date' => $date,
            'report' => $report,
            'recent' => AttendanceReport::orderByDesc('report_date')->limit(10)->get(),
        ]);
    }
}
