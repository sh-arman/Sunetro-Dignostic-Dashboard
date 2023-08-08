<?php

namespace App\Models;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Model;

class DischargeCertificate extends Model
{
    public function discharge_doctor_name()
    {
        return $this->hasOne(Doctor::class,'id', 'doctor_id');
    }
}
