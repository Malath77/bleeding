<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Response;
use JWTAuth;
use JWTFactory;
use Hash;
use Validator;

class AdminController extends Controller
{

    public function admin_dashboard()
    {
        return view('admins.dashboard');
    }


    public function profile($id)
    {
        $admin = Admin::findorFail($id);
        return view('admins.profile', compact('admin'));
    }


    public function index()
    {
        $admins=Admin::orderByDesc('id')->get();
        $admin_count=$admins->count();
        return view('admins.index',compact('admins','admin_count'));
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|max:50',
            'email' => 'required|email|unique:admins,email',
            'username' => 'required|unique:admins',
            'phone' => 'required|min:10|max:10|unique:admins',
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised()
            ],
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            toastr()->error('operation Failed.....');
            return redirect()->back()->withErrors($validator);
        }

        // ======
        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $admin=Admin::create($input);
        toastr()->success('User Added successfully');
        return redirect()->back();
    }


    public function show(Admin $admin)
    {
        //
    }


    public function edit(Admin $admin)
    {
        //
    }


    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);
        // ====
        $rules = [
            'name' => 'required|max:50',
            'email' => ['required', 'email', Rule::unique('admins')->ignore($id)],
            'phone' => ['required','min:10','max:10',Rule::unique('admins')->ignore($id)],
            'username' => ['required', Rule::unique('admins')->ignore($id)],
            'password' => 'required|min:8|confirmed',
         ];
      $validator = Validator::make($request->all(), $rules);
      if ($validator->fails()) {
        toastr()->error('operation Failed.....');
          return redirect()->back()->withErrors($validator);
      }

        $input = $request->except('password');
        if($request->password)
        {
            $passrules=[
                'password' => [
                    'required',
                    'confirmed',
                    Password::min(8)
                        ->letters()
                        ->mixedCase()
                        ->numbers()
                        ->symbols()
                        ->uncompromised()
                ],
            ];
            $validator = Validator::make($request->all(),$passrules);
            if ($validator->fails()) {
                toastr()->error('operation Failed.....');
                return redirect()->back()->withErrors($validator);
            }
          $input['password'] = bcrypt($request->password);
        }

        $admin->update($input);

         toastr()->success('User Updated Successfully');
         return redirect()->back();
    }


    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();
        toastr()->success('Admin Deleted Successfully');
        return redirect()->back();
    }
}
