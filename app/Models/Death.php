<?php

namespace App\Models;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Model;

class Death extends Model
{
    protected $fillable = [
        'id',
	    'name',
	    'gender',
        'birth_date',
        'birth_time',
        'address',
        'nationality',
        'religion',
        'date',
        'doctor_id',
        'cabin_no',
        'bed_no',
        'death_date',
        'death_time',
        'cause',
        'place',
        'death_body_taken',
        'relation',
        'relative_address',
        'relative_phone',
        'relative_nid',
        'issue_date',
    ];
    public function death_doctor_name()
    {
        return $this->hasOne(Doctor::class,'id', 'doctor_id');
    }

}
