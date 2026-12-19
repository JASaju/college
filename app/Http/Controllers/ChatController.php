<?php

namespace App\Http\Controllers;

use App\Ai\Agents\CollegeAssistant;
use App\Ai\AiConfig;
use App\Models\ChatMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function send(Request $request): JsonResponse
    {
        abort_unless(AiConfig::enabled(), 404);

        $data = $request->validate(['message' => 'required|string|max:500']);
        $sid = $request->session()->getId();

        try {
            $response = (new CollegeAssistant($sid))->prompt($data['message'], ...AiConfig::options());
            $reply = trim((string) $response);
        } catch (\Throwable $e) {
            report($e);
            Log::channel('security')->warning('ai.request.failed', [
                'event' => 'ai.request.failed',
                'source_ip' => $request->ip(),
            ]);

            return response()->json([
                'reply' => 'দুঃখিত, এই মুহূর্তে উত্তর দেওয়া সম্ভব হচ্ছে না। অনুগ্রহ করে একটু পরে চেষ্টা করুন। / Sorry, I cannot answer right now. Please try again shortly.',
            ], 503)->header('Cache-Control', 'private, no-store, max-age=0');
        }

        ChatMessage::create(['session_id' => $sid, 'role' => 'user', 'content' => $data['message']]);
        ChatMessage::create(['session_id' => $sid, 'role' => 'assistant', 'content' => $reply]);

        $historyLimit = max(2, (int) config('college.ai.history_limit', 20));
        $recentIds = ChatMessage::where('session_id', $sid)
            ->latest('id')
            ->limit($historyLimit)
            ->pluck('id');
        ChatMessage::where('session_id', $sid)
            ->whereNotIn('id', $recentIds)
            ->delete();

        return response()->json(['reply' => $reply])
            ->header('Cache-Control', 'private, no-store, max-age=0');
    }

    public function reset(Request $request): JsonResponse
    {
        ChatMessage::where('session_id', $request->session()->getId())->delete();

        return response()->json(['ok' => true])
            ->header('Cache-Control', 'private, no-store, max-age=0');
    }
}
