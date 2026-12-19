<?php

namespace App\Ai\Tools;

use App\Models\Page;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Str;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class SearchPages implements Tool
{
    public function description(): Stringable|string
    {
        return 'Search the college information pages (about the college, admission, scholarship, discipline, '
            .'dress code, sports, labs, class routine, syllabus, academic calendar, messages from the chairman/principal). '
            .'Returns matching page titles, a text excerpt and a link.';
    }

    public function handle(Request $request): Stringable|string
    {
        $data = $request->validate(['keyword' => 'required|string|max:100']);
        $kw = $data['keyword'];

        $pages = Page::where('is_published', true)
            ->where(fn ($q) => $q->where('title', 'like', "%{$kw}%")
                ->orWhere('title_en', 'like', "%{$kw}%")
                ->orWhere('body', 'like', "%{$kw}%"))
            ->limit(4)->get();

        if ($pages->isEmpty()) {
            return 'No matching page found.';
        }

        return $pages->map(function (Page $p) {
            $text = $p->is_file
                ? '(This page is a PDF document.) '.$p->fileUrl()
                : Str::limit(trim(preg_replace('/\s+/u', ' ', strip_tags((string) $p->body))), 700);

            return "# {$p->title}\n{$text}\nLink: ".route('pages.show', $p);
        })->implode("\n\n");
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'keyword' => $schema->string()->description('A word or phrase to look for, e.g. "admission", "ভর্তি", "uniform".')->required(),
        ];
    }
}
