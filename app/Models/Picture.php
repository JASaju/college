<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Picture extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_slide' => 'boolean',
        ];
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->image_path);
    }

    public function imageExists(): bool
    {
        return $this->image_path
            && Storage::disk('public')->exists($this->image_path);
    }
}
