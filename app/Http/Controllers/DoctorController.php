<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Response;
use JWTAuth;
use JWTFactory;
use Hash;
use Validator;

class DoctorController extends Controller
{

    public function doctor_dashboard()
    {
        return view('doctors.dashboard');
    }

    public function medicalFile()
    {
        return view('doctors.medical-file');
    }


    public function profile($id)
    {
        $doctor = Doctor::findorFail($id);
        return view('doctors.profile', compact('doctor'));
    }

    public function index()
    {
        $doctors=Doctor::orderByDesc('id')->get();
        return view('doctors.index',compact('doctors'));
    }

    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|max:50',
            'email' => 'required|email|unique:doctors,email',
            'username' => 'required|unique:doctors',
            'phone' => 'required|min:10|max:10|unique:doctors',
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
        $doctor=Doctor::create($input);
        toastr()->success('User Added successfully');
        return redirect()->back();
    }


    public function show(Doctor $doctor)
    {
        //
    }


    public function edit(Doctor $doctor)
    {
        //
    }


    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);
        // ====
        $rules = [
            'name' => 'required|max:50',
            'email' => ['required', 'email', Rule::unique('doctors')->ignore($id)],
            'phone' => ['required','min:10','max:10',Rule::unique('doctors')->ignore($id)],
            'username' => ['required', Rule::unique('doctors')->ignore($id)],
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

        $doctor->update($input);

         toastr()->success('User Updated Successfully');
         return redirect()->back();
    }


    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();
        toastr()->success('doctor Deleted Successfully');
        return redirect()->back();
    }
}
