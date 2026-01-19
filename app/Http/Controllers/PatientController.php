<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Response;
use JWTAuth;
use JWTFactory;
use Hash;
use Validator;

class PatientController extends Controller
{

    public function index()
    {
        $patients=Patient::orderByDesc('id')->get();
        return view('patients.index',compact('patients'));
    }

    public function list()
    {
        $patients=Patient::orderByDesc('id')->get();
        return view('patients.patients',compact('patients'));
    }


    public function create()
    {
        return view('patients.create');
    }


    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|max:50',
            'email' => 'required|email|unique:patients,email',
            // 'username' => 'required|unique:patients',
            'midical_id' => 'required|unique:patients',
            'nid' => 'required|unique:patients',
            'phone' => 'required|min:10|max:10|unique:patients',
            // 'password' => 'required|min:8|confirmed',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            toastr()->error('operation Failed.....');
            return redirect()->back()->withInput($request->all())->withErrors($validator);
        }

        // ======
        $input = $request->all();

        $patient=Patient::create($input);
        toastr()->success('User Added successfully');
        return redirect()->back();
    }


    public function show(Patient $patient)
    {
        //
    }


    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patients.edit',compact('patient'));
    }


    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);
        // ====
        $rules = [
            'name' => 'required|max:50',
            'midical_id' => ['required',Rule::unique('patients')->ignore($id)],
            'nid' => ['required', Rule::unique('patients')->ignore($id)],
            'email' => ['required', 'email', Rule::unique('patients')->ignore($id)],
            'phone' => ['required','min:10','max:10',Rule::unique('patients')->ignore($id)],
            // 'username' => ['required', Rule::unique('patients')->ignore($id)],
            // 'password' => 'required|min:8|confirmed',
         ];
      $validator = Validator::make($request->all(), $rules);
      if ($validator->fails()) {
        toastr()->error('operation Failed.....');
          return redirect()->back()->withErrors($validator);
      }

        $input = $request->all();


        $patient->update($input);

         toastr()->success('User Updated Successfully');
         return redirect()->back();
    }


    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();
        toastr()->success('patient Deleted Successfully');
        return redirect()->back();
    }
}
