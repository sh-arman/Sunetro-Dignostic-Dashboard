<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Doctor extends Model
{
    protected $fillable = [
        'doctor_name',
        'phone',
        'gender',
        'nid',
        'department_id',
        'designation',
        'specialist',
        'email',
        'password',
        'date_of_birth',
        'bio',
        'address',
        'education',
        'picture',
        'signature',
        'status'
    ];
    public function age()
    {
        return Carbon::parse($this->attributes['date_of_birth'])->age;
    }
}
