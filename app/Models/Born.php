<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Born extends Model
{
    protected $fillable = [
        'id',
	    'name',
	    'gender',
        'mother_patient_id',
        'birth_date',
        'birth_time',
        'm_name',
        'm_nid',
        'm_nationality',
        'm_religion',
        'f_name',
        'f_nid',
        'f_nationality',
        'f_religion',
        'c_date',
        'pre_address',
        'per_address',
    ];
}
