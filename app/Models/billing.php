<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class billing extends Model
{
    //
    public function doctor_info(){
        return $this->belongsTo("App\Doctor","doctor_id","id");
    }
}
