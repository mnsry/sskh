<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\SmsService;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Inertia\Response;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function show(): Response
    {
        return inertia('Auth/Login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'mobile' => ['required', 'string', 'max:14'],
            'password' => ['required', 'string'],
        ]);

        $mobile = $this->normalizeMobile($credentials['mobile']);

        $user = User::withTrashed()
            ->where('mobile', $mobile)
            ->first();

        if ($user?->trashed()) {
            return back()->with([
                'message' => 'حساب کاربری شما حذف شده است.',
                'message_type' => 'danger',
            ]);
        }

        if ($user && ! $user->is_active) {
            return back()->with([
                'message' => 'حساب کاربری شما غیرفعال است.',
                'message_type' => 'warning',
            ]);
        }

        if (
            ! $user ||
            ! $user->password ||
            ! Hash::check($credentials['password'], $user->password)
        ) {
            throw ValidationException::withMessages([
                'mobile' => 'شماره موبایل یا رمز عبور صحیح نیست.',
            ]);
        }

        Auth::login($user);

        $request->session()->regenerate();

        $user->update([
            'last_active_at' => now(),
        ]);
        
        try {
            app(\App\Services\FirebaseNotifier::class)->sendToUser(
                $user,
                'ورود موفق',
                'شما در ' . now()->format('H:i') . ' وارد حساب خود شدید.',
                '/dashboard'
            );
        } catch (\Throwable $e) {
            report($e); // خطای اعلان نباید ورود را خراب کند
        }

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function forgot(): Response
    {
        return inertia('Auth/ForgotPassword');
    }

    public function forgotSend(Request $request, SmsService $smsService): RedirectResponse {
        $data = $request->validate([
            'mobile' => [
                'required',
                'string',
                'regex:/^09\d{9}$/',
            ],
        ]);

        $user = User::withTrashed()
            ->where('mobile', $data['mobile'])
            ->first();

        if ($user?->trashed()) {
            return back()->with([
                'message' => 'حساب کاربری شما حذف شده است.',
                'message_type' => 'danger',
            ]);
        }

        if ($user && ! $user->is_active) {
            return back()->with([
                'message' => 'حساب کاربری شما غیرفعال است.',
                'message_type' => 'warning',
            ]);
        }

        if (! $user) {
            return back()->with([
                'message' => 'کاربری با این شماره موبایل پیدا نشد.',
                'message_type' => 'warning',
            ]);
        }

        $newPassword = $this->generatePassword();

        Log::info('SMS generatePassword', [
                'newPassword' => $newPassword,
            ]);

        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        $smsText = "سامانه حسابداری آنلاین - منصوری\n\n"
            . "رمز ورود شما به سیستم:\n"
            . "{$newPassword}\n\n"
            . "لطفا بعد از ورود به سامانه رمز جدید ایجاد کنید.";

        $sent = $smsService->send(
            $user->mobile,
            $smsText
        );

        if (! $sent) {
            return back()->with([
                'message' => 'خطا در ارسال پیامک. لطفاً دوباره تلاش کنید.',
                'message_type' => 'danger',
            ]);
        }

        return redirect()
            ->route('login')
            ->with([
                'message' => 'رمز عبور جدید برای شما ارسال شد.',
                'message_type' => 'success',
            ]);
    }

    private function generatePassword(): string
    {
        return (string) random_int(10000000, 99999999);
    }

    private function normalizeMobile(string $value): string
    {
        $mobile = trim($value);

        $mobile = str_replace(
            [' ', '-', '(', ')'],
            '',
            $mobile
        );

        if (str_starts_with($mobile, '+98')) {
            $mobile = '0' . substr($mobile, 3);
        } elseif (str_starts_with($mobile, '0098')) {
            $mobile = '0' . substr($mobile, 4);
        } elseif (
            str_starts_with($mobile, '98') &&
            strlen($mobile) === 12
        ) {
            $mobile = '0' . substr($mobile, 2);
        }

        return $mobile;
    }
}
