<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Cohort;
use App\Models\Enrollment;
use App\Models\LearningEvent;
use App\Models\User;
use App\Support\CurrentInstitution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'join_code' => ['required', 'string', 'max:16'],
        ], [
            'name.required' => 'اكتب اسمك.',
            'email.required' => 'اكتب الإيميل.',
            'email.email' => 'الإيميل مش مكتوب صح.',
            'email.unique' => 'الإيميل ده مسجّل قبل كده.',
            'password.required' => 'اكتب كلمة المرور.',
            'password.confirmed' => 'كلمتين المرور مش متطابقتين.',
            'password.min' => 'كلمة المرور لازم تكون 8 حروف على الأقل.',
            'join_code.required' => 'اكتب كود الانضمام.',
        ]);

        CurrentInstitution::ensure();
        $code = strtoupper(trim($data['join_code']));

        // القفل بيمنع إن اتنين يدخلوا آخر مكان في نفس اللحظة
        $user = DB::transaction(function () use ($data, $code) {
            $cohort = Cohort::where('join_code', $code)->lockForUpdate()->first();

            if (! $cohort) {
                throw ValidationException::withMessages(['join_code' => 'كود الانضمام مش صحيح.']);
            }

            if (! $cohort->canJoin()) {
                throw ValidationException::withMessages(['join_code' => 'التسجيل في المجموعة دي مقفول أو العدد اكتمل.']);
            }

            // الدور بيتحدد من النظام (طالب)، مش من الفورم
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            $cohort->members()->attach($user->id);

            // الانضمام لمجموعة بيسجّل الطالب في كورسها
            if ($cohort->course_id) {
                Enrollment::firstOrCreate(['student_id' => $user->id, 'course_id' => $cohort->course_id]);
            }

            LearningEvent::record('user.registered', ['cohort_id' => $cohort->id], $user->id);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect(Role::Student->home());
    }
}
