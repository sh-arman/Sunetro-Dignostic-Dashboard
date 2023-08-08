<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use App\Models\Doctor;
use App\Models\Patient;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SmsReminder extends Controller
{

    public function index()
    {

        $reminder = Reminder::with('patient_details')->where("date", date("Y-m-d"))->get();

        return view('sms.sms_history', compact('reminder'));
    }

    public function doctor_index()
    {
        $doctor = Doctor::get();
        return view('sms.doctor', compact("doctor"));
    }

    public function patient_index()
    {
        $patient = Patient::get();
        return view('sms.patient', compact('patient'));
    }

    public function create()
    {
        return view('sms.reminder');
    }

    public function store(Request $request)
    {
        $reminder = new Reminder();
        $reminder->p_id = $request->patient_id;
        $reminder->date = $request->date;
        $reminder->p_sms = $request->p_sms;
        $reminder->created_at = Carbon::now();

        $reminder->save();
        toastr()->success(' New Reminder Created Successfully.');
        return redirect()->route('sms_history_index');
    }

    public function dlt($id)
    {
        Reminder::find($id)->delete();
        return redirect()->back();
    }


}
