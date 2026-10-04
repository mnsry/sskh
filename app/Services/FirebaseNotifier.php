<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Exception\Messaging\NotFound;
use Kreait\Firebase\Messaging\CloudMessage;
use Throwable;

class FirebaseNotifier
{
    public function __construct(private Messaging $messaging)
    {
    }

    public function sendToUser(User $user, string $title, string $body, string $url = '/'): int
    {
        return $this->sendToTokens($user->fcmTokens, $title, $body, $url);
    }

    public function sendToTokens(Collection $tokens, string $title, string $body, string $url = '/'): int
    {
        $sent = 0;

        foreach ($tokens as $fcmToken) {
            $message = CloudMessage::new()
                ->toToken($fcmToken->token)
                ->withData([
                    'title' => $title,
                    'body'  => $body,
                    'url'   => $url,
                ]);

            try {
                $this->messaging->send($message);
                $sent++;
            } catch (NotFound $e) {
                $fcmToken->delete();
            } catch (Throwable $e) {
                report($e);
            }
        }

        return $sent;
    }
}