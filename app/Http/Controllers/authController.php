<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use mvc\core\view;

class authController extends Controller
{
    public function login()
    {
        if (isset(Auth::user()->type)) {
            if (Auth::user()->type === "admin") {
                return redirect("dashboard");
            } else {
                return redirect("home");
            }
        } else {
            return view("dashboard.auth.login");
        }
    }
    public function postLogin(Request $request)
    {
        $val = $request->validate(
            [
                "email" => "required|email",
                "password" => "required|min:8"
            ]
        );
        Auth::attempt($val);
        if (Auth::user()->type === "admin") {
            return redirect("dashboard");
        } else if (Auth::user()->type === "user") {
            return redirect("home");
        } else {
            return back()->withErrors("wrong email or password");
        }
    }
    public function register()
    {
        if (Auth::user()) {
            return redirect("dashboard");
        } else {
            return view("dashboard.auth.register");
        }
    }
    public function postregister(Request $request)
    {
        $val = $request->validate(
            [
                "email" => "required|email",
                "name" => "required|max:55",
                "phone" => "required",
                "password" => "required|min:8",
            ]
        );
        $user = new User();
        $user->email = $val["email"];
        $user->name = $val["name"];
        $user->phone = $val["phone"];
        $user->password = $val["password"];
        if ($user->save($val)) {
            if (Auth::attempt($val)) {
                return redirect()->route("verification.notice");
            } else {
                return redirect("/");
            }
        } else {
            return redirect()->back()->withErrors("this is a problem haben in register. try again");
        }
    }
    public function verify(EmailVerificationRequest $request)
    {
        $request->fulfill();
        return view("dashboard.auth.verified");
    }
    public function notice()
    {
        Auth::user()->sendEmailVerificationNotification();
        return view("dashboard.auth.email");
    }
    public function logout()
    {
        Auth::logout();
        return redirect("/");
    }
}
