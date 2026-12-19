<?php

namespace App\Http\Controllers\Admin;

use App\Models\Member;
use Illuminate\Database\Eloquent\Model;

class MemberController extends ResourceController
{
    protected string $model = Member::class;

    protected string $routeName = 'admin.members';

    protected string $title = 'কমিটি / শিক্ষক / কর্মচারী';

    protected array $files = ['photo_path' => 'members'];

    protected function query()
    {
        return Member::query()->orderBy('category')->orderBy('rank');
    }

    protected function columns(): array
    {
        return [
            'ধরন' => fn (Member $m) => config("college.members.{$m->category}"),
            'ক্রম' => 'rank',
            'নাম' => 'name',
            'পদবি' => 'designation',
            'বিষয়' => 'subject',
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'category', 'label' => 'ধরন', 'type' => 'select', 'options' => config('college.members'), 'required' => true],
            ['name' => 'name', 'label' => 'নাম', 'type' => 'text', 'required' => true],
            ['name' => 'designation', 'label' => 'পদবি', 'type' => 'text', 'required' => true],
            ['name' => 'subject', 'label' => 'বিষয় / পেশা', 'type' => 'text'],
            ['name' => 'qualification', 'label' => 'শিক্ষাগত যোগ্যতা', 'type' => 'text'],
            ['name' => 'phone', 'label' => 'মোবাইল', 'type' => 'text'],
            ['name' => 'email', 'label' => 'ইমেইল', 'type' => 'text'],
            ['name' => 'bio', 'label' => 'সংক্ষিপ্ত পরিচিতি', 'type' => 'textarea'],
            ['name' => 'rank', 'label' => 'ক্রম (ছোট সংখ্যা আগে)', 'type' => 'number', 'required' => true],
            ['name' => 'photo_path', 'label' => 'ছবি', 'type' => 'file', 'accept' => 'image/jpeg,image/png,image/webp', 'help' => 'JPG, PNG বা WebP; সর্বোচ্চ ২ MB।'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'category' => 'required|in:'.implode(',', array_keys(config('college.members'))),
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'subject' => 'nullable|string|max:255',
            'qualification' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'bio' => 'nullable|string|max:2000',
            'rank' => 'required|integer|min:0|max:65000',
            'photo_path' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }
}
