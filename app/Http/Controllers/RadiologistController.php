<?php

namespace App\Http\Controllers;

use App\Models\Radiologist;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Response;
use JWTAuth;
use JWTFactory;
use Hash;
use Validator;

class RadiologistController extends Controller
{

    public function rad_dashboard()
    {
        return view('radiologists.dashboard');
    }

    public function history()
    {
        return view('radiologists.history');
    }

    public function xRay()
    {
        return view('radiologists.x-ray');
    }


    public function profile($id)
    {
        $radiologist = Radiologist::findorFail($id);
        return view('radiologists.profile', compact('radiologist'));
    }

    public function index()
    {
        $radiologists=Radiologist::orderByDesc('id')->get();
        return view('radiologists.index',compact('radiologists'));
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|max:50',
            'email' => 'required|email|unique:radiologists,email',
            'username' => 'required|unique:radiologists',
            'phone' => 'required|min:10|max:10|unique:radiologists',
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
        $radiologist=Radiologist::create($input);
        toastr()->success('User Added successfully');
        return redirect()->back();
    }


    public function show(Radiologist $radiologist)
    {
        //
    }


    public function edit(Radiologist $radiologist)
    {
        //
    }

    public function update(Request $request, $id)
    {
        $radiologist = Radiologist::findOrFail($id);
        // ====
        $rules = [
            'name' => 'required|max:50',
            'email' => ['required', 'email', Rule::unique('radiologists')->ignore($id)],
            'phone' => ['required','min:10','max:10',Rule::unique('radiologists')->ignore($id)],
            'username' => ['required', Rule::unique('radiologists')->ignore($id)],
            // 'password' => 'required|min:8|confirmed',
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

        $radiologist->update($input);

         toastr()->success('User Updated Successfully');
         return redirect()->back();
    }


    public function destroy($id)
    {
        $radiologist = Radiologist::findOrFail($id);
        $radiologist->delete();
        toastr()->success('radiologist Deleted Successfully');
        return redirect()->back();
    }
}
