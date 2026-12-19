<?php

namespace App\Ai\Tools;

use App\Models\Member;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class FindMember implements Tool
{
    public function description(): Stringable|string
    {
        return 'Look up the principal, teachers, staff or governing-body members by name, designation or subject. '
            .'Returns name, designation, subject, qualification and public contact details.';
    }

    public function handle(Request $request): Stringable|string
    {
        $data = $request->validate([
            'keyword' => 'nullable|string|max:100',
            'category' => 'nullable|in:committee,teacher,staff',
        ]);

        $members = Member::query()
            ->when($data['category'] ?? null, fn ($q, $c) => $q->where('category', $c))
            ->when($data['keyword'] ?? null, fn ($q, $kw) => $q->where(
                fn ($q) => $q->where('name', 'like', "%{$kw}%")
                    ->orWhere('designation', 'like', "%{$kw}%")
                    ->orWhere('subject', 'like', "%{$kw}%")
            ))
            ->orderBy('rank')->limit(10)->get();

        if ($members->isEmpty()) {
            return 'No matching member found.';
        }

        return $members->map(fn (Member $m) => '- '.collect([
            $m->name,
            $m->designation,
            $m->subject ? 'Subject: '.$m->subject : null,
            $m->qualification ? 'Qualification: '.$m->qualification : null,
            $m->phone ? 'Phone: '.$m->phone : null,
            $m->email ? 'Email: '.$m->email : null,
        ])->filter()->implode(' | '))->implode("\n");
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'keyword' => $schema->string()->description('Name, designation (e.g. "principal") or subject to search for.'),
            'category' => $schema->string()->enum(['committee', 'teacher', 'staff'])->description('Optional group filter.'),
        ];
    }
}
