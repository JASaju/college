<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AttendanceReport extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['report_date' => 'date'];
    }

    public function fileUrl(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }
}
