<?php

namespace App\Http\Controllers;

use App\Models\AssignDoctorSchedule;
use App\Models\Doctor;
use App\Models\Room;
use Illuminate\Http\Request;
use DB;

class AssignDoctorScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        // $schedule = AssignDoctorSchedule::all();
        $schedule = DB::select("select assign_doctor_schedules.*,doctors.doctor_name, group_concat(doctor_schedule) as days,group_concat(assign_doctor_schedules.id) as all_id from assign_doctor_schedules
                        join doctors on assign_doctor_schedules.doctor_id = doctors.id group by from_date,to_date, doctor_id ");

        return view("doctor_schedule.schedule", compact("schedule"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $doctor = DB::select('select * from doctors where status="Active" ');
        $room = DB::select('select * from rooms where room_status="Active" ');
        return view("doctor_schedule.assign_doctor", compact("doctor", "room"));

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
        if (!empty($request->doctor_schedule)) {
            for ($i = 0; $i < count($request->doctor_schedule); $i++) {
                $assign = new AssignDoctorSchedule();
                $assign->doctor_id = $request->doctor_id;
                $assign->from_date = $request->from_date;
                $assign->to_date = $request->to_date;
                $assign->from_time = $request->from_time;
                $assign->to_time = $request->to_time;
                $assign->doctor_schedule = $request->doctor_schedule[$i];
                $assign->room_no = implode(',', $request->room);
                $assign->status = $request->status;
                $assign->save();
            }

        }
        toastr()->success('Doctor Schedule Created Successfully.');
        return redirect()->route('AssignDoctorSchedule.index');
    }

    /**
     * Display the specified resource.
     *
     * @param \App\AssignDoctorSchedule $assignDoctorSchedule
     * @return \Illuminate\Http\Response
     */
    public function show(AssignDoctorSchedule $assignDoctorSchedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\AssignDoctorSchedule $assignDoctorSchedule
     * @return \Illuminate\Http\Response
     */
    public function edit(AssignDoctorSchedule $assignDoctorSchedule)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\AssignDoctorSchedule $assignDoctorSchedule
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AssignDoctorSchedule $assignDoctorSchedule)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\AssignDoctorSchedule $assignDoctorSchedule
     * @return \Illuminate\Http\Response
     */
    public function destroy(AssignDoctorSchedule $assignDoctorSchedule)
    {
        $assign_doctor = AssignDoctorSchedule::find($assignDoctorSchedule);
        $assign_doctor->delete();
        toastr()->error('Assgin Doctor Deleted Successfully.');
        return Redirect()->back();
    }

    public function schedule_delete($id)
    {
       $data =DB::select("delete from `assign_doctor_schedules` where `id` in ($id)");
       return redirect()->back();
    }
}
