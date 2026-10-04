<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use App\Support\FrontendRoutes;

class HandleInertiaRequests extends Middleware
{
   
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user = $request->user();
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user
                    ? [
                        'id' => $user->id,
                        'name' => $user->name,
                        'permissions' => $user->permissionKeys(),
                    ]
                    : null,
            ],
            'flash' => [
                'message' => fn () => $request->session()->get('message'),
                'message_type' => fn () => $request->session()->get('message_type'),
            ],
            'routes' => FrontendRoutes::all(),
        ];
    }
}
