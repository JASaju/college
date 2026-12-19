<?php

namespace App\Ai\Tools;

use App\Models\Notice;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Str;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class SearchNotices implements Tool
{
    public function description(): Stringable|string
    {
        return 'Find the latest college notices. Optionally filter by a keyword. Returns date, title, summary and link.';
    }

    public function handle(Request $request): Stringable|string
    {
        $data = $request->validate([
            'keyword' => 'nullable|string|max:100',
            'limit' => 'nullable|integer|min:1|max:10',
        ]);

        $notices = Notice::query()
            ->when($data['keyword'] ?? null, fn ($q, $kw) => $q->where(
                fn ($q) => $q->where('title', 'like', "%{$kw}%")->orWhere('body', 'like', "%{$kw}%")
            ))
            ->orderByDesc('notice_date')
            ->limit($data['limit'] ?? 5)
            ->get();

        if ($notices->isEmpty()) {
            return 'No notices found.';
        }

        return $notices->map(fn (Notice $n) => sprintf(
            "- %s | %s | %s | Link: %s",
            $n->notice_date->format('d-m-Y'),
            $n->title,
            Str::limit(strip_tags((string) $n->body), 200),
            route('notices.show', $n)
        ))->implode("\n");
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'keyword' => $schema->string()->description('Optional word to filter notices by.'),
            'limit' => $schema->integer()->min(1)->max(10)->description('How many notices to return (default 5).'),
        ];
    }
}
