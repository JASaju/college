<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;
use App\Support\Html;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PageController extends ResourceController
{
    protected string $model = Page::class;

    protected string $routeName = 'admin.pages';

    protected string $title = 'তথ্য পাতা (মেনু)';

    protected array $files = ['file_path' => 'pages', 'image_path' => 'pages'];

    protected function query()
    {
        return Page::query()->orderBy('menu')->orderBy('sort_order');
    }

    protected function columns(): array
    {
        return [
            'মেনু' => fn (Page $p) => config("college.menus.{$p->menu}", '—'),
            'ক্রম' => 'sort_order',
            'শিরোনাম' => 'title',
            'ধরন' => fn (Page $p) => $p->is_file ? 'PDF' : 'লেখা',
            'প্রকাশিত' => fn (Page $p) => $p->is_published ? 'হ্যাঁ' : 'না',
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'menu', 'label' => 'মেনু গ্রুপ', 'type' => 'select', 'options' => config('college.menus'), 'required' => true],
            ['name' => 'title', 'label' => 'শিরোনাম (বাংলা)', 'type' => 'text', 'required' => true],
            ['name' => 'title_en', 'label' => 'Title (English)', 'type' => 'text'],
            ['name' => 'slug', 'label' => 'URL slug (ইংরেজি, যেমন: admission-info)', 'type' => 'text', 'required' => true],
            ['name' => 'is_file', 'label' => 'এই পাতায় লেখার বদলে PDF দেখান', 'type' => 'checkbox'],
            ['name' => 'body', 'label' => 'বিষয়বস্তু', 'type' => 'richtext'],
            ['name' => 'file_path', 'label' => 'PDF ফাইল', 'type' => 'file', 'accept' => '.pdf', 'help' => 'শুধু PDF; সর্বোচ্চ ১০ MB।'],
            ['name' => 'image_path', 'label' => 'পাতার ছবি (ঐচ্ছিক)', 'type' => 'file', 'accept' => 'image/jpeg,image/png,image/webp', 'help' => 'JPG, PNG বা WebP; সর্বোচ্চ ২ MB।'],
            ['name' => 'sort_order', 'label' => 'ক্রম', 'type' => 'number', 'required' => true],
            ['name' => 'is_published', 'label' => 'প্রকাশিত', 'type' => 'checkbox'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'menu' => 'required|in:'.implode(',', array_keys(config('college.menus'))),
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'slug' => ['required', 'regex:/^[a-z0-9-]+$/', 'max:100', 'unique:pages,slug'.($record?->exists ? ','.$record->id : '')],
            'is_file' => 'nullable|boolean',
            'body' => 'nullable|string',
            'file_path' => 'nullable|file|mimes:pdf|max:10240',
            'image_path' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sort_order' => 'required|integer|min:0|max:65000',
            'is_published' => 'nullable|boolean',
        ];
    }

    protected function beforeSave(array $data, Request $request, ?Model $record): array
    {
        $data['is_file'] = $request->boolean('is_file');
        $data['is_published'] = $request->boolean('is_published');
        $data['body'] = Html::clean($data['body'] ?? null);

        return $data;
    }
}
