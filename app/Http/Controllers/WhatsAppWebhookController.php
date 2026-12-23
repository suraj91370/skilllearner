<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\WhatsAppBotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class WhatsAppWebhookController extends Controller
{
    /**
     * Verify Meta WhatsApp Cloud API webhook subscription challenge.
     */
    public function verify(Request $request): Response
    {
        $mode = (string) ($request->query('hub_mode') ?? $request->input('hub.mode', ''));
        $token = (string) ($request->query('hub_verify_token') ?? $request->input('hub.verify_token', ''));
        $challenge = (string) ($request->query('hub_challenge') ?? $request->input('hub.challenge', ''));

        $expectedToken = trim((string) Setting::get('whatsapp_verify_token', 'skilllearner-wa-verify'));

        if ($mode === 'subscribe' && $expectedToken !== '' && hash_equals($expectedToken, $token)) {
            return response($challenge, 200)->header('Content-Type', 'text/plain');
        }

        return response('Forbidden', 403);
    }

    /**
     * Receive incoming WhatsApp Cloud API messages and trigger automated replies.
     */
    public function handle(Request $request, WhatsAppBotService $bot): JsonResponse
    {
        $rawBody = (string) $request->getContent();
        $signature = $request->header('X-Hub-Signature-256');

        if (! $bot->verifyWebhookSignature($rawBody, $signature)) {
            return response()->json(['status' => 'invalid_signature'], 403);
        }

        $summary = $bot->handleWebhookPayload($request->all());

        return response()->json([
            'status' => 'ok',
            'summary' => $summary,
        ]);
    }
}
