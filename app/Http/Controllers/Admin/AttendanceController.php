<?php

namespace App\Http\Controllers\Admin;

use App\Models\AttendanceReport;
use App\Support\Bn;
use Illuminate\Database\Eloquent\Model;

class AttendanceController extends ResourceController
{
    protected string $model = AttendanceReport::class;

    protected string $routeName = 'admin.attendance';

    protected string $title = 'দৈনিক উপস্থিতি রিপোর্ট';

    protected array $files = ['file_path' => 'attendance'];

    protected function query()
    {
        return AttendanceReport::query()->orderByDesc('report_date');
    }

    protected function columns(): array
    {
        return ['তারিখ' => fn (AttendanceReport $a) => Bn::date($a->report_date)];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'report_date', 'label' => 'তারিখ', 'type' => 'date', 'required' => true],
            ['name' => 'file_path', 'label' => 'উপস্থিতি রিপোর্ট (PDF)', 'type' => 'file', 'accept' => '.pdf', 'help' => 'শুধু PDF; সর্বোচ্চ ৫ MB।'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'report_date' => ['required', 'date', 'unique:attendance_reports,report_date'.($record?->exists ? ','.$record->id : '')],
            'file_path' => ($record?->exists ? 'nullable' : 'required').'|file|mimes:pdf|max:5120',
        ];
    }
}
