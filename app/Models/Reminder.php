<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    //
    public function patient_details()
    {
        return $this->belongsTo(Appointment::class, 'p_id', 'id');
    }
}
