<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Services\TicketAiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class TicketAiController extends Controller
{
    public function __invoke(Request $request, Ticket $ticket, TicketAiService $ai): JsonResponse
    {
        $validated = $request->validate([
            'refresh' => ['sometimes', 'boolean'],
        ]);

        if (trim((string) $ticket->description) === '') {
            return response()->json([
                'error' => 'Add a ticket description before using the ticket assistant.',
            ], 422);
        }

        $cacheKey = 'ticket:'.$ticket->id.':ai:v1';
        $refresh = (bool) ($validated['refresh'] ?? false);

        if (! $refresh) {
            $cached = Cache::get($cacheKey);

            if (is_array($cached)) {
                return response()->json(['cached' => true] + $cached);
            }
        }

        try {
            $result = $ai->analyze($ticket);
        } catch (RuntimeException $e) {
            $status = $e->getCode() === 429 ? 429 : 503;

            return response()->json([
                'error' => $status === 429
                    ? 'The assistant is busy right now. Please try again shortly.'
                    : 'The ticket assistant is unavailable right now. Please try again later.',
            ], $status);
        }

        $payload = $result + [
            'cached' => false,
            'generated_at' => now()->toIso8601String(),
        ];

        Cache::put($cacheKey, $payload, now()->addMinutes((int) config('ai.cache_minutes', 60)));

        return response()->json($payload);
    }
}
