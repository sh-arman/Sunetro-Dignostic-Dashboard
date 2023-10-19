<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\billing;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        $assign->weight = $request->weight;
        $assign->appointment_type = $request->appointment_type;
        $assign->pay_bill = $request->pay_bill;
        $assign->sl = count($runinng_sl) + 1;
        $assign->save();
        $bill_id = "";
        if ($request->pay_bill == "Yes") {
            $doctorInfo = Doctor::find($doctor_id[0]);
            $item_Info = Service::where('itemc_code', $request->appointment_type)->first();

            if (!isset($item_Info->title)) {
                Service::insert([
                    'title' => strtoupper($request->appointment_type),
                    'itemc_code' => $request->appointment_type,
                    'rate' => 0,
                    'status' => 1,
                    'created_at' => date("Y-m-d h:i:s a")
                ]);

                $item_Info = Service::where('itemc_code', $request->appointment_type)->first();
            }


            $id = DB::select("SHOW TABLE STATUS LIKE 'billings'");
            $next_id = $id[0]->Auto_increment;
            $bill_id = 'B-' . date("Y-m") . '-' . $next_id;



            $bill = new billing();
            $bill->bill_id = $bill_id;
            $bill->patient_id = $request->patient_id;
            $bill->fullname = $request->fullname;
            $bill->phone = $request->phone;
            $bill->address = $request->address;
            $bill->doctor_id = $doctor_id[0];
            $bill->date = date('Y-m-d');;
            $bill->trans_date = date('Y-m-d');
            $bill->item_name = $item_Info->title;
            $bill->item_id = $item_Info->id;
            $bill->quantity = 1;
            if ($request->appointment_type == "Appointment") {
                $bill->unit_price = $doctorInfo->visit_fee;
                $bill->p_total = $doctorInfo->visit_fee;
                $bill->sub_total = $doctorInfo->visit_fee;
                $bill->discount = 0;
                $bill->final_total = $doctorInfo->visit_fee;
                $bill->paid = $doctorInfo->visit_fee;
                $bill->due = 0;
            }


            if ($request->appointment_type == "followup") {
                $bill->unit_price = $doctorInfo->followup;
                $bill->p_total = $doctorInfo->followup;
                $bill->sub_total = $doctorInfo->followup;
                $bill->discount = 0;
                $bill->final_total = $doctorInfo->followup;
                $bill->paid = $doctorInfo->followup;
                $bill->due = 0;
            }



            if ($request->appointment_type == "report") {
                $bill->unit_price = $doctorInfo->report;
                $bill->p_total = $doctorInfo->report;
                $bill->sub_total = $doctorInfo->report;
                $bill->discount = 0;
                $bill->final_total = $doctorInfo->report;
                $bill->paid = $doctorInfo->report;
                $bill->due = 0;
            }


            $bill->collector_name = Auth::user()->name;

            $bill->save();
        }

        return redirect()->route("prescription", [$assign->id, $bill_id]);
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

    public function prescription($id, $invoice_id = "")
    {
        $appointment = Appointment::find($id);
        $doctor = Doctor::find($appointment->doctor_id);
        $bill = "";
        if ($invoice_id != "") {
            $bill = billing::where('bill_id', $invoice_id)->first();
        }

        if ($doctor->template_type == 1) {
            return view("prescriptionSelf", compact("appointment", "doctor", "bill"));
        }

        return view("prescription", compact("appointment", "doctor", 'bill'));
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
