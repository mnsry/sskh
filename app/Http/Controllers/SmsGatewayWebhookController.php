<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class SmsGatewayWebhookController extends Controller
{
    public function receive(Request $request)
    {
        \Log::info('SMS WEBHOOK RECEIVED', $request->all());
        
        $event = $request->input('event');
        $payload = $request->input('payload', []);

        if ($event !== 'sms:received') {
            return response()->json(['ignored' => true]);
        }

        $eventId = $request->input('id');

        if (!$eventId || !isset($payload['message'])) {
            return response()->json(['error' => 'Invalid payload'], 422);
        }

        DB::table('incoming_sms')->insertOrIgnore([
            'gateway_event_id' => $eventId,
            'device_id' => $request->input('deviceId'),
            'sender' => $payload['sender'] ?? null,
            'recipient' => $payload['recipient'] ?? null,
            'sim_number' => $payload['simNumber'] ?? null,
            'content' => $payload['message'],
            'received_at' => isset($payload['receivedAt'])
                ? Carbon::parse($payload['receivedAt'])
                : now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }
}