<?php

use App\Models\ChatMessage;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('college:prune-chat', function (): void {
    $cutoff = now()->subDays(max(1, (int) config('college.ai.retention_days', 30)));
    $deleted = ChatMessage::where('created_at', '<', $cutoff)->delete();
    $this->info("Removed {$deleted} expired chat messages.");
})->purpose('Delete expired visitor chat history');

Schedule::command('college:prune-chat')->daily()->withoutOverlapping();
