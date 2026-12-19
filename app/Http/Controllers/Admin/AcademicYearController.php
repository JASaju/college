<?php

namespace App\Http\Controllers\Admin;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Model;

class AcademicYearController extends ResourceController
{
    protected string $model = AcademicYear::class;

    protected string $routeName = 'admin.years';

    protected string $title = 'শিক্ষাবর্ষ';

    protected function columns(): array
    {
        return ['শিক্ষাবর্ষ' => 'name'];
    }

    protected function fields(): array
    {
        return [['name' => 'name', 'label' => 'শিক্ষাবর্ষ (যেমন: 2026-2027)', 'type' => 'text', 'required' => true]];
    }

    protected function rules(?Model $record = null): array
    {
        return ['name' => ['required', 'string', 'max:20', 'unique:academic_years,name'.($record?->exists ? ','.$record->id : '')]];
    }
}
