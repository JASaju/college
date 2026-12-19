<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Attributes\Timeout;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Promptable;
use Stringable;

/**
 * Admin helper: turns a few rough words into a formal bilingual notice.
 */
#[Timeout(90)]
class NoticeWriter implements Agent, HasStructuredOutput
{
    use Promptable;

    public function instructions(): Stringable|string
    {
        $name = config('college.name_bn').' / '.config('college.name_en');

        return <<<PROMPT
        You write official notices for {$name}, a college in Bangladesh.
        From the staff member's rough notes, produce a formal notice in BOTH Bangla and English.
        - Title: one line, under 90 characters.
        - Body: 2 to 5 short sentences in plain text (no markdown, no HTML), polite and formal.
        - Use only facts present in the notes. Do not invent dates, times, fees or phone numbers;
          if something is missing, leave it out.
        - Do not add a signature or a date line; the website adds those.
        PROMPT;
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'title_bn' => $schema->string()->required(),
            'title_en' => $schema->string()->required(),
            'body_bn' => $schema->string()->required(),
            'body_en' => $schema->string()->required(),
        ];
    }
}
