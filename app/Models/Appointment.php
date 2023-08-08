<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    //
    public function doctor_details()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id', 'id');
    }
    public function department_details()
    {
        return $this->belongsTo(Department::class, 'dept_id', 'id');
    }

}
