<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

class PasswordResetController extends Controller
{
    public function request()
    {
        return view('auth.forgot-password');
    }

    public function email(Request $request)
    {
        $request->validate(['email' => ['required', 'email']], [
            'email.required' => 'اكتب الإيميل.',
            'email.email' => 'الإيميل مش مكتوب صح.',
        ]);

        Password::sendResetLink($request->only('email'));

        // نفس الرد سواء الإيميل مسجّل أو لأ، عشان محدش يعرف مين مسجّل
        return back()->with('status', 'لو الإيميل ده مسجّل، هيوصلك رابط إعادة تعيين كلمة المرور.');
    }

    public function reset(Request $request, string $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ], [
            'password.confirmed' => 'كلمتين المرور مش متطابقتين.',
            'password.min' => 'كلمة المرور لازم تكون 8 حروف على الأقل.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
                event(new PasswordReset($user));
            },
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages(['email' => 'الرابط غير صالح أو انتهت صلاحيته.']);
        }

        return redirect()->route('login')->with('status', 'تم تغيير كلمة المرور. سجّل دخولك.');
    }
}
