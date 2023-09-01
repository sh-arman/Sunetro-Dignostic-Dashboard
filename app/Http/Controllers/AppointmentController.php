<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $today = date("Y-m-d");
        $dept = DB::select('select * from departments where department_status="Active" ');
        $doctor = DB::select("select `doctors`.* from `doctors` inner join `assign_doctor_schedules`
                        on `doctors`.`id` = `assign_doctor_schedules`.`doctor_id` where
                        '$today' BETWEEN from_date and to_date");
        return view("appointment", compact("doctor", "dept"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $doctor_id = explode("_", $request->doctor_id);
        $runinng_sl = Appointment::where('doctor_id', $doctor_id[0])->where('app_date', date("Y-m-d", strtotime($request->app_date)))->get();

        $assign = new Appointment();
        $assign->doctor_id = $doctor_id[0];
        $assign->dept_id = $request->dept_id;
        $assign->patient_id = isset($request->patient_id) ? $request->patient_id : 0; //0 for Not Register
        $assign->app_date = date("Y-m-d", strtotime($request->app_date));
        $assign->fullname = $request->fullname;
        $assign->age = $request->age;
        $assign->gender = $request->gender;
        $assign->phone = $request->phone;
        $assign->problem = $request->problem;
        $assign->address = $request->address;
        $assign->bp = $request->bp;
        $assign->priority = $request->priority;
        $assign->room_no = $request->room;
        $assign->sl = count($runinng_sl) + 1;
        $assign->save();

        return redirect()->route("prescription", $assign->id);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Appointment $appointment
     * @return \Illuminate\Http\Response
     */
    public function show(Appointment $appointment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Appointment $appointment
     * @return \Illuminate\Http\Response
     */
    public function edit(Appointment $appointment, $id)
    {
        //

        $appointment::find($id)->delete();
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Appointment $appointment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Appointment $appointment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Appointment $appointment
     * @return \Illuminate\Http\Response
     */
    public function destroy(Appointment $appointment)
    {
        //
    }

    public function prescription($id)
    {
        $appointment = Appointment::find($id);
        $doctor = Doctor::find($appointment->doctor_id);
        if ($doctor->template_type == 1) {
            return view("prescriptionSelf", compact("appointment", "doctor"));
        }
        return view("prescription", compact("appointment", "doctor"));
    }

    // public function prescriptionSelf($id)
    // {
    //     $appointment = Appointment::find($id);
    //     $doctor = Doctor::find($appointment->doctor_id);
    //     return view("prescriptionSelf", compact("appointment", "doctor"));
    // }

    public function appointment_list($type = "")
    {
        if ($type == "") {
            $appointment = Appointment::orderBy("id", "desc")->get();
        } else {
            $appointment = Appointment::where("priority", "Emergency")->orderBy("id", "desc")->get();
        }

        return view("appointment_list", compact("appointment"));
    }
}
