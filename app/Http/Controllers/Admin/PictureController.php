<?php

namespace App\Http\Controllers\Admin;

use App\Models\Picture;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PictureController extends ResourceController
{
    protected string $model = Picture::class;

    protected string $routeName = 'admin.pictures';

    protected string $title = 'ফটো গ্যালারি';

    protected array $files = ['image_path' => 'gallery'];

    protected function columns(): array
    {
        return [
            'শিরোনাম' => 'title',
            'হোম স্লাইড' => fn (Picture $p) => $p->is_slide ? 'হ্যাঁ' : 'না',
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'শিরোনাম', 'type' => 'text', 'required' => true],
            ['name' => 'description', 'label' => 'বর্ণনা', 'type' => 'textarea'],
            ['name' => 'image_path', 'label' => 'ছবি', 'type' => 'file', 'accept' => 'image/jpeg,image/png,image/webp', 'help' => 'JPG, PNG বা WebP; সর্বোচ্চ ১০ MB।'],
            ['name' => 'is_slide', 'label' => 'হোম পেজের স্লাইডারে দেখান', 'type' => 'checkbox'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image_path' => ($record?->exists ? 'nullable' : 'required').'|image|mimes:jpg,jpeg,png,webp|max:10000',
            'is_slide' => 'nullable|boolean',
        ];
    }

    protected function beforeSave(array $data, Request $request, ?Model $record): array
    {
        $data['is_slide'] = $request->boolean('is_slide');

        return $data;
    }
}
