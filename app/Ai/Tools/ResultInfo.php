<?php

namespace App\Ai\Tools;

use App\Models\Result;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class ResultInfo implements Tool
{
    public function description(): Stringable|string
    {
        return 'List published exam result sheets (PDF), optionally for one class (11 or 12). '
            .'Returns academic year, class, exam and the file link. Individual student marks are not available.';
    }

    public function handle(Request $request): Stringable|string
    {
        $data = $request->validate(['class_level' => 'nullable|integer|in:11,12']);

        $results = Result::with('academicYear')
            ->whereNotNull('file_path')
            ->when($data['class_level'] ?? null, fn ($q, $c) => $q->where('class_level', $c))
            ->latest('academic_year_id')->latest('term')->limit(8)->get();

        if ($results->isEmpty()) {
            return 'No result sheets are published yet.';
        }

        return $results->map(fn (Result $r) => sprintf(
            '- %s | %s | %s | %s',
            $r->academicYear?->name,
            config("college.classes.{$r->class_level}"),
            config("college.terms.{$r->term}"),
            $r->fileUrl()
        ))->implode("\n");
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'class_level' => $schema->integer()->description('11 for first-year, 12 for second-year (optional).'),
        ];
    }
}
