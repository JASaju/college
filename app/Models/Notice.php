<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Notice extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'notice_date' => 'date',
        ];
    }

    public function fileUrl(): ?string
    {
        return $this->file_path
            ? Storage::disk('public')->url($this->file_path)
            : null;
    }

    public function fileName(): ?string
    {
        return $this->file_path
            ? basename($this->file_path)
            : null;
    }

    public function fileExtension(): ?string
    {
        return $this->file_path
            ? strtolower(pathinfo($this->file_path, PATHINFO_EXTENSION))
            : null;
    }

    public function fileType(): ?string
    {
        return match ($this->fileExtension()) {
        'pdf' => 'PDF',
            'doc', 'docx' => 'MS Word',
            'xls', 'xlsx' => 'MS Excel',
            'jpg', 'jpeg', 'png' => 'Image',
            default => 'Document',
        };
    }
}
