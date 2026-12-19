<?php

namespace App\Http\Controllers\Admin;

use App\Models\AcademicYear;
use App\Models\Result;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ResultController extends ResourceController
{
    protected string $model = Result::class;

    protected string $routeName = 'admin.results';

    protected string $title = 'পরীক্ষার ফলাফল';

    protected array $files = ['file_path' => 'results'];

    protected function query()
    {
        return Result::with('academicYear')->latest('id');
    }

    protected function columns(): array
    {
        return [
            'শিক্ষাবর্ষ' => fn (Result $r) => $r->academicYear?->name,
            'শ্রেণি' => fn (Result $r) => config("college.classes.{$r->class_level}"),
            'পরীক্ষা' => fn (Result $r) => config("college.terms.{$r->term}"),
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'academic_year_id', 'label' => 'শিক্ষাবর্ষ', 'type' => 'select', 'options' => AcademicYear::orderByDesc('name')->pluck('name', 'id')->all(), 'required' => true],
            ['name' => 'class_level', 'label' => 'শ্রেণি', 'type' => 'select', 'options' => config('college.classes'), 'required' => true],
            ['name' => 'term', 'label' => 'পরীক্ষা', 'type' => 'select', 'options' => config('college.terms'), 'required' => true],
            ['name' => 'file_path', 'label' => 'ফলাফল PDF', 'type' => 'file', 'accept' => '.pdf', 'help' => 'শুধু PDF; সর্বোচ্চ ১০ MB।'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        $unique = Rule::unique('results')
            ->where('class_level', request('class_level'))
            ->where('term', request('term'))
            ->ignore($record?->id);

        return [
            'academic_year_id' => ['required', 'exists:academic_years,id', $unique],
            'class_level' => 'required|in:'.implode(',', array_keys(config('college.classes'))),
            'term' => 'required|in:'.implode(',', array_keys(config('college.terms'))),
            'file_path' => ($record?->exists ? 'nullable' : 'required').'|file|mimes:pdf|max:10240',
        ];
    }
}
