<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Department;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DoctorController extends Controller
{
    public function index()
    {
        $doctor = Doctor::latest()->get();
        return view('doctor.doctor', compact('doctor'));
    }

    public function create_doctors()
    {
        $departments = DB::select('select * from departments where department_status="Active" ');
        return view('doctor.add_doctor')->with('departments', $departments);
    }

    public function store_doctors(Request $request)
    {


        $doctors = new Doctor();

        $doctors->doctor_name   = $request->doctor_name;
        $doctors->phone         = $request->phone;
        $doctors->gender        = $request->gender;
        $doctors->nid           = $request->nid;
        $doctors->department_id = $request->department_id;
        $doctors->designation   = $request->designation;
        $doctors->specialist    = $request->specialist;
        $doctors->email         = $request->email;
        $doctors->password      = $request->password;
        $doctors->date_of_birth = $request->date_of_birth;
        $doctors->bio           = $request->bio;
        $doctors->address       = $request->address;
        $doctors->education     = $request->education;
        $doctors->status        = $request->status;
        $doctors->template_type = $request->template_type;
        $doctors->visit_fee     = $request->visit_fee;
        $doctors->followup      = $request->followup;
        $doctors->report        = $request->report;


        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '1.' . $extension;
            $file->move('image/', $filename);
            $doctors->picture = $filename;
        }

        if ($request->hasFile('signature')) {
            $file = $request->file('signature');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '1.' . $extension;
            $file->move('image/', $filename);
            $doctors->signature = $filename;
        }
        $doctors->created_at = Carbon::now();

        $doctors->save();
        toastr()->success(' New Doctor Created Successfully.');
        return redirect()->route('doctors');
    }

    public function delete_doctors($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();
        toastr()->error(' Doctor Deleted Successfully.');
        return Redirect()->back();
    }

    public function edit_doctors($id)
    {
        $doctors = Doctor::find($id);
        $departments = Department::get();
        return view('doctor.update_doctors', compact('doctors', 'departments'));
    }

    public function update_doctors(Request $request, $id)
    {


        $doctors = Doctor::find($id);
        // DD($request->all());
        $doctors->doctor_name = $request->doctor_name;
        $doctors->phone = $request->phone;
        $doctors->gender = $request->gender;
        $doctors->nid = $request->nid;
        $doctors->department_id = $request->department_id;
        $doctors->designation = $request->designation;
        $doctors->specialist = $request->specialist;
        $doctors->email = $request->email;
        $doctors->password = $request->password;
        $doctors->date_of_birth = $request->date_of_birth;
        $doctors->bio = $request->bio;
        $doctors->address = $request->address;
        $doctors->education = $request->education;
        $doctors->status = $request->status;
        $doctors->template_type = $request->template_type;
        $doctors->visit_fee     = $request->visit_fee;
        $doctors->followup      = $request->followup;
        $doctors->report        = $request->report;

        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '1.' . $extension;
            $file->move('image/', $filename);
            $doctors->picture = $filename;
        }

        if ($request->hasFile('signature')) {
            $file = $request->file('signature');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '1.' . $extension;
            $file->move('image/', $filename);
            $doctors->signature = $filename;
        }
        $doctors->updated_at = Carbon::now();

        $doctors->save();
        toastr()->info(' Doctor Update Successfully.');
        return redirect()->route('doctors');
    }

    public function profile_doctors($id)
    {
        $doctors = Doctor::find($id);
        $appointment_details  = Appointment::where('doctor_id', $id)->orderBy('id', 'desc')->get();
        return view('doctor.doctor_profile', compact('doctors', 'appointment_details'));
    }

    public function departmentWiseDoctor(Request $request)
    {
        $today = $request->to_date; //date("Y-m-d")
        $day = date('l', strtotime($today));
        $department_id = $request->value;
        $doctor = DB::select("select `doctors`.*,`assign_doctor_schedules`.room_no from `doctors` inner join `assign_doctor_schedules`
                        on `doctors`.`id` = `assign_doctor_schedules`.`doctor_id` where
                        '$today' BETWEEN from_date and to_date and department_id = '$department_id' and doctor_schedule ='$day'");
        return json_encode($doctor);
    }
}
