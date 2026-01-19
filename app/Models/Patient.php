<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Patient  extends Authenticatable
{
    use HasFactory;

    protected $table = "patients";

    protected $fillable =
    ['name',
    'midical_id',
    'nid',
    'address',
    'birthdate',
    'tall',
    'wieght',
    'blood',
    'gender',
    'phone',
    'email',
    'role_id',
   ];


}
