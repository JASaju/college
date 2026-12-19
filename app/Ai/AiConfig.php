<?php

namespace App\Ai;

use Laravel\Ai\Enums\Lab;

/**
 * Maps config('college.ai') to the named arguments accepted by Agent::prompt().
 */
class AiConfig
{
    private const PROVIDERS = ['anthropic', 'openai', 'gemini'];

    public static function enabled(): bool
    {
        $provider = strtolower((string) config('college.ai.provider'));

        return (bool) config('college.ai.enabled')
            && in_array($provider, self::PROVIDERS, true)
            && filled(config("ai.providers.{$provider}.key"));
    }

    public static function provider(): Lab
    {
        return match (strtolower((string) config('college.ai.provider'))) {
            'openai' => Lab::OpenAI,
            'anthropic' => Lab::Anthropic,
            'gemini' => Lab::Gemini,
            default => throw new \InvalidArgumentException('Unsupported college AI provider.'),
        };
    }

    /** @return array{provider: Lab, model?: string} */
    public static function options(): array
    {
        $options = ['provider' => self::provider()];

        if ($model = config('college.ai.model')) {
            $options['model'] = $model;
        }

        return $options;
    }
}
