<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;

class BaseController extends Controller
{

    public function checkGuard($request)
    {
        if ($request->type == 1) {
            $guardName = 'admin';
        } elseif ($request->type == 2) {
            $guardName = 'doctor';
        } elseif ($request->type == 3) {
            $guardName = 'radiologist';
        } else {
            $guardName = null;
        }
        return $guardName;
    }

    public function viewdashboard(Request $request)
    {
        $guardName = $this->checkGuard($request);

        if ($guardName) {
            session(['user' => Auth::guard($guardName)->user()]);
            return redirect()->route($guardName . 's.dashboard');
        } else {
            toastr()->error('Invalid user type.');
            return redirect()->back();
        }
    }

    public function login(Request $request)
    {
        $guardName = $this->checkGuard($request);

        if (!$guardName) {
            toastr()->error('Invalid user type.');
            return redirect()->back();
        }

        if (Auth::guard($guardName)->attempt(['username' => $request->username, 'password' => $request->password])) {
            toastr()->success('Login Success.....');
            return $this->viewdashboard($request);
        } else {
            toastr()->error('Login Failed.....');
            return redirect()->back()->withInput($request->all())->with('message', 'Please Check your Username and password');
        }
    }

    public function logout(Request $request, $type)
    {
        //  return $type;

        Auth::guard($type)->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
        toastr()->success(trans('main_trans.bye'));
        return redirect('/');
    }
}
