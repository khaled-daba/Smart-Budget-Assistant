<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthManager extends Controller
{
    // ✅ عرض صفحة تسجيل الدخول
    public function login()
    {
        return view("auth.login");
    }

    // ✅ معالجة تسجيل الدخول
    public function loginpost(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route("home");
        }

        // ✅ إرسال الخطأ بشكل صحيح إلى الـ view
        return redirect()->back()
            ->withErrors(['email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة'])
            ->withInput();
    }

    // ✅ عرض صفحة التسجيل
    public function register()
    {
        return view('auth.register');
    }

    // ✅ معالجة التسجيل
    public function registerpost(Request $request)
    {
        $request->validate(
            [
                'fullname' => 'required|string|max:100',
                'email' => [
                    'required',
                    'email',
                    'unique:users,email',
                    'regex:/^[a-zA-Z0-9._%+-]*@gmail\.com$/'
                ],
                'password' => [
                    'required',
                    'string',
                    'min:6',
                    'regex:/[0-9]/' // ✅ كلمة السر تحتوي على رقم
                ]
            ],
            [
                'email.regex' => 'يجب أن يكون البريد بصيغة صحيحة وينتهي بـ @gmail.com',
                'password.regex' => 'كلمة السر يجب أن تحتوي على رقم واحد على الأقل'
            ]
        );

        $user = new User();
        $user->name = $request->fullname;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);

        if ($user->save()) {
            return redirect()->route("login")
                ->with("success", "تم التسجيل بنجاح، يمكنك تسجيل الدخول الآن.");
        }

        return redirect()->back()
            ->withErrors(['email' => 'فشل في عملية التسجيل، حاول مرة أخرى.'])
            ->withInput();
    }

    // ✅ تسجيل الخروج
    public function logout()
    {
        Auth::logout();
        return redirect()->route("login");
    }
}
