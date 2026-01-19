<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $table = "images";

    protected $fillable =
    ['name',
    'picture',
    'link',
    'result',
    'diagonosis',
    'description',
    'status',
    'rad_seen',
    'doctor_seen',
    'patient_id',
    'rad_id',
    'doctor_id',
   ];

   public function rads()
   {
       return $this->belongsTo(Radiologist::class,'rad_id');
   }

   public function doctors()
   {
       return $this->belongsTo(Doctor::class,'doctor_id');
   }

   public function patients()
   {
       return $this->belongsTo(Patient::class,'patient_id');
   }

}
