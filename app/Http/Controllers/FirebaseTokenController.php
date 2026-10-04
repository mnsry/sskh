<?php

namespace App\Http\Controllers;

use App\Models\FcmToken;
use App\Services\FirebaseNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FirebaseTokenController extends Controller
{
    public function store(Request $request, FirebaseNotifier $notifier): JsonResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'max:512'],
        ]);

        $fcmToken = FcmToken::updateOrCreate(
            ['token' => $data['token']],
            [
                'user_id'      => $request->user()->id,
                'user_agent'   => substr((string) $request->userAgent(), 0, 255),
                'last_used_at' => now(),
            ]
        );

        // اگر توکن تازه است (مثلاً اولین ورود از این مرورگر)، اعلان آزمایشی بفرست
        if ($fcmToken->wasRecentlyCreated) {
            $notifier->sendToTokens(
                collect([$fcmToken]),
                'خوش آمدید',
                'اعلان‌ها برای این مرورگر فعال شد.',
                '/dashboard'
            );
        }

        return response()->json(['ok' => true]);
    }
}