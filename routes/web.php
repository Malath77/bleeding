<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('login.login');
});

Route::post('/login', 'BaseController@login')->name('login');
Route::get('/logout/{type}', 'BaseController@logout')->name('logout');
Route::get('/dashboard', 'BaseController@viewdashboard')->name('dashboard');

Route::get('/admin/dashboard', 'AdminController@admin_dashboard')->name('admins.dashboard');
Route::get('/doctor/dashboard', 'DoctorController@doctor_dashboard')->name('doctors.dashboard');
Route::get('/radiologist/dashboard', 'RadiologistController@rad_dashboard')->name('radiologists.dashboard');


Route::resource('/admins', 'AdminController');//ok.
Route::resource('/doctors', 'DoctorController');//ok.
Route::resource('/patients', 'PatientController');//ok
Route::resource('/radiologists', 'RadiologistController');//ok
Route::resource('/images', 'ImageController');//ok

// =============================
Route::any('/request/send', 'ImageController@sendRequest')->name('request.send');
Route::any('/request/image/upload/{id}', 'ImageController@upload_image')->name('request.upload_image');
Route::any('/radiologist/images/{id}', 'ImageController@byradiologist')->name('radiologist.images');
Route::any('/doctor/images/waiting/{id}', 'ImageController@waiting_by_doctor')->name('doctor.waiting_images');
Route::any('/doctor/images/replied/{id}', 'ImageController@replied_by_doctor')->name('doctor.replied_images');
Route::any('/doctor/images/seen/{id}', 'ImageController@history_by_doctor')->name('doctor.seen_images');
Route::any('/images/diagnosis/add/{id}', 'ImageController@add_diagnisis')->name('image.add_diagnosis');
Route::any('/images/diagnosis/update/{id}', 'ImageController@update_diagnisis')->name('image.update_diagnosis');

// ===========================

Route::get('/admin/profile/{id}', 'AdminController@profile')->name('admin.profile');
Route::get('/doctor/profile/{id}', 'DoctorController@profile')->name('doctor.profile');
// Route::get('/medical-file', 'DoctorController@medicalFile')->name('medical-file');
Route::get('/radiologist/profile/{id}', 'RadiologistController@profile')->name('radiologist.profile');
Route::get('/x-ray', 'RadiologistController@xRay')->name('x-ray');
Route::get('/history', 'RadiologistController@history')->name('history');


Route::any('/patient/images/{id}', 'ImageController@bypatient')->name('patient.images');
Route::any('/diagonosis/{id}', 'ImageController@add_diagonosis')->name('add.diagonosis');

Route::any('/pdf/generate/{id}', 'ImageController@generate_pdf1')->name('pdf.generate');
Route::get('/medical-file', 'ImageController@medicalFile')->name('medical-file');
Route::get('/patient/list', 'PatientController@list')->name('patient.list');

