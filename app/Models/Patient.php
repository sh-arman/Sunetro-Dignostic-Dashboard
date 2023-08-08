<?php

namespace App\Models;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'id',
        'patient_name',
        'phone',
        'gender',
        'date_of_birth',
        'email',
        'nid',
        'blood_group',
        'picture',
        'address',
        'guardian_name',
        'g_relation',
        'g_phone',
        'g_nid',
        'pre_address',
        'per_address'
    ];
    public function age()
    {
        return Carbon::parse($this->attributes['date_of_birth'])->age;
    }
}
