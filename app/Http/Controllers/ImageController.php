<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\Patient;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\PDF;
use App\PDFGenerate;
use File;
use Validator;

use Dompdf\Options;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\View;

class ImageController extends Controller
{

    public function generate_pdf1($id) //ok
    {

        $image=Image::with('patients')->findOrFail($id);

        $pdf = PDF::loadView('images.pdf1', ['data' => $image])->setOptions(['defaultFont' => 'sans-serif']);
        return $pdf->stream(time().'.pdf');

    }


    public function sendRequest(Request $request) //ok
    {
        $rules = [
            'doctor_id' => 'required',
            'patient_id' => 'required',

         ];
         $validator = Validator::make($request->all(), $rules);
         if ($validator->fails()) {
             toastr()->error('operation Failed.....');
             return redirect()->back()->withErrors($validator);
         }

         $input = $request->all();
        $item = Image::create($input);

          toastr()->success('Request Stored Successfully');
          return redirect()->back();
    }

    public function index() //ok
    {
        $images=Image::where('picture',null)->where('status',0)->orderByDesc('id')->get();
        return view('images.index',compact('images'));
    }


    public function upload_image(Request $request,$id) //ok
    {
        $rules = [
            'picture' => 'required',
            'rad_id' => 'required',
         ];
         $validator = Validator::make($request->all(), $rules);
         if ($validator->fails()) {
             toastr()->error('operation Failed.....');
             return redirect()->back()->withErrors($validator);
         }

         $image=Image::findOrFail($id);

            $input = $request->all();
            $pic = $request->picture;
        if( $pic){
            // $urls = time().$pic->getClientOriginalName();

            $ext=$pic->getClientOriginalExtension();
            $urls = time().'.'.$ext;
            $pic->move('xray_images/',$urls);
            // $pic->move('C:\\xampp\\htdocs\\bleeding\\public\\xray_images\\',$urls);
            $input['picture'] = $urls;
            $input['result'] = "Not Proccessed";
            $link = asset('xray_images/'.$urls);
            // $link = 'C:\\xampp\\htdocs\\bleeding\\public\\xray_images\\'.$urls;
            $input['link']=$link;
            $input['rad_seen']=1;
        };

        $image->update($input);

      toastr()->success('Image Stored Successfully');
      return redirect()->back();
}

   public function waiting_by_doctor($id)
     {
        $images=Image::where('doctor_id',$id)->where('picture',null)->orderByDesc('id')->get();

        return view('images.waitingbydoctor',compact('images'));
     }

     public function replied_by_doctor($id)
     {
        $images=Image::where('doctor_id',$id)->where('picture','!=',null)->where('doctor_seen',0)->orderByDesc('id')->get();

        return view('images.repliedbydoctor',compact('images'));
     }

     public function history_by_doctor($id)
     {
        $images=Image::where('doctor_id',$id)->where('doctor_seen',1)->orderByDesc('id')->get();

        return view('images.seenbydoctor',compact('images'));
     }

     public function byradiologist($id)
     {
         $images=Image::where('rad_id',$id)->where('rad_seen',1)->orderByDesc('id')->get();

         return view('images.byradiologist',compact('images'));
     }

     public function add_diagnisis(Request $request,$id) //ok
     {
         $rules = [
             'diagonosis' => 'required',
             'doctor_id' => 'required',
          ];
          $validator = Validator::make($request->all(), $rules);
          if ($validator->fails()) {
              toastr()->error('operation Failed.....');
              return redirect()->back()->withErrors($validator);
          }

          $image=Image::findOrFail($id);

             $input = $request->all();
            //  $pic = $request->picture;
             $input['doctor_seen']=1;

         $image->update($input);

       toastr()->success('Diagnosis Stored Successfully');
       return redirect()->back();
 }

 public function update_diagnisis(Request $request,$id) //ok
 {
     $rules = [
         'diagonosis' => 'required',
         'doctor_id' => 'required',
      ];
      $validator = Validator::make($request->all(), $rules);
      if ($validator->fails()) {
          toastr()->error('operation Failed.....');
          return redirect()->back()->withErrors($validator);
      }

      $image=Image::findOrFail($id);

         $input = $request->all();
        //  $pic = $request->picture;
        //  $input['doctor_seen']=1;

     $image->update($input);

   toastr()->success('Diagnosis Stored Successfully');
   return redirect()->back();
}

 public function bypatient($id)
 {
     $patient=Patient::findOrFail($id);
     $images=Image::where('patient_id',$id)->where('doctor_seen',1)->orderByDesc('id')->get();

     return view('images.bypatient',compact('images','patient'));
 }

// ============================








    public function create()
    {
        //
    }


    public function store(Request $request) //ok
    {
        $rules = [

            'picture' => 'required',
            'rad_id' => 'required',
            'patient_id' => 'required',

         ];
         $validator = Validator::make($request->all(), $rules);
         if ($validator->fails()) {
             toastr()->error('operation Failed.....');
             return redirect()->back()->withErrors($validator);
         }

            $input = $request->all();
            $pic = $request->picture;
        if( $pic){
            // $urls = time().$pic->getClientOriginalName();

            $ext=$pic->getClientOriginalExtension();
            $urls = time().'.'.$ext;
            $pic->move('xray_images/',$urls);
            // $pic->move('C:\\xampp\\htdocs\\bleeding\\public\\xray_images\\',$urls);
            $input['picture'] = $urls;
            $input['status'] = 0;
            $input['result'] = "Not Proccessed";
            $link = asset('xray_images/'.$urls);
            // $link = 'C:\\xampp\\htdocs\\bleeding\\public\\xray_images\\'.$urls;
            $input['link']=$link;
        };


        $oldpicture = Image::create($input);

          sleep(4);
          $picture = Image::find($oldpicture->id);
          toastr()->success('Picture Stored Successfully');
          return redirect()->back();
    }


    public function show($id)
    {
        $image=Image::findOrFail($id);
        return view('images.show',compact('image'));

    }


    public function edit(Image $image)
    {
        //
    }


    public function update(Request $request, Image $image)
    {
        //
    }


    public function destroy($id)
    {
        $item=Image::findOrFail($id);
        if($item){
            File::delete('xray_images/'.$item->picture);
            $item->delete();
        }
        toastr()->success('Picture Deleted Successfully');
        return redirect()->back();
    }

    public function add_diagonosis(Request $request,$id)
    {
        $item=Image::findOrFail($id);
        if($item){
           $item['diagonosis']=$request->diagonosis;
           $item['doctor_id']=session('user')->id;
            $item->save();
            toastr()->success('Data Stored Successfully');
            return redirect()->back();
        }
        else
        {
            toastr()->success('Operation Failed');
            return redirect()->back();
        }

    }

    public function medicalFile()
    {
        $images=Image::where('diagonosis','!=',null)->orderByDesc('id')->get();
        return view('images.medical_file',compact('images'));
    }

}
