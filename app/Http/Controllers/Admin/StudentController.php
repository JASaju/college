<?php

namespace App\Http\Controllers\Admin;

use App\Models\AcademicYear;
use App\Models\Student;
use Illuminate\Database\Eloquent\Model;

class StudentController extends ResourceController
{
    protected string $model = Student::class;

    protected string $routeName = 'admin.students';

    protected string $title = 'শিক্ষার্থী';

    protected array $files = ['photo_path' => 'students'];

    protected function query()
    {
        return Student::with('academicYear')->orderByDesc('academic_year_id')->orderBy('class_level')->orderBy('name');
    }

    protected function columns(): array
    {
        return [
            'নাম' => 'name',
            'পিতার নাম' => 'father_name',
            'শ্রেণি' => fn (Student $s) => config("college.classes.{$s->class_level}"),
            'বিভাগ' => fn (Student $s) => config("college.groups.{$s->study_group}", '—'),
            'শিক্ষাবর্ষ' => fn (Student $s) => $s->academicYear?->name,
            'অবস্থা' => fn (Student $s) => $s->status === 'current' ? 'বর্তমান' : 'প্রাক্তন',
            'মোবাইল' => 'mobile',
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'নাম', 'type' => 'text', 'required' => true],
            ['name' => 'father_name', 'label' => 'পিতার নাম', 'type' => 'text'],
            ['name' => 'mother_name', 'label' => 'মাতার নাম', 'type' => 'text'],
            ['name' => 'gender', 'label' => 'লিঙ্গ', 'type' => 'select', 'options' => config('college.genders'), 'required' => true],
            ['name' => 'religion', 'label' => 'ধর্ম', 'type' => 'select', 'options' => array_combine(config('college.religions'), config('college.religions'))],
            ['name' => 'dob', 'label' => 'জন্ম তারিখ', 'type' => 'date'],
            ['name' => 'academic_year_id', 'label' => 'শিক্ষাবর্ষ', 'type' => 'select', 'options' => AcademicYear::orderByDesc('name')->pluck('name', 'id')->all()],
            ['name' => 'class_level', 'label' => 'শ্রেণি', 'type' => 'select', 'options' => config('college.classes'), 'required' => true],
            ['name' => 'study_group', 'label' => 'বিভাগ', 'type' => 'select', 'options' => config('college.groups')],
            ['name' => 'gpa', 'label' => 'SSC GPA', 'type' => 'number', 'step' => '0.01'],
            ['name' => 'village', 'label' => 'গ্রাম', 'type' => 'text'],
            ['name' => 'post_office', 'label' => 'ডাকঘর', 'type' => 'text'],
            ['name' => 'upazila', 'label' => 'উপজেলা', 'type' => 'text'],
            ['name' => 'district', 'label' => 'জেলা', 'type' => 'text'],
            ['name' => 'mobile', 'label' => 'মোবাইল', 'type' => 'text'],
            ['name' => 'status', 'label' => 'অবস্থা', 'type' => 'select', 'options' => ['current' => 'বর্তমান শিক্ষার্থী', 'former' => 'প্রাক্তন শিক্ষার্থী'], 'required' => true],
            ['name' => 'photo_path', 'label' => 'ছবি', 'type' => 'file', 'accept' => 'image/jpeg,image/png,image/webp', 'help' => 'JPG, PNG বা WebP; সর্বোচ্চ ২ MB।'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'gender' => 'required|in:'.implode(',', array_keys(config('college.genders'))),
            'religion' => 'nullable|string|max:30',
            'dob' => 'nullable|date|before:today',
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'class_level' => 'required|in:'.implode(',', array_keys(config('college.classes'))),
            'study_group' => 'nullable|in:'.implode(',', array_keys(config('college.groups'))),
            'gpa' => 'nullable|numeric|min:0|max:5',
            'village' => 'nullable|string|max:255',
            'post_office' => 'nullable|string|max:255',
            'upazila' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'mobile' => ['nullable', 'regex:/^(\+?88)?01[3-9]\d{8}$/'],
            'status' => 'required|in:current,former',
            'photo_path' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }
}
