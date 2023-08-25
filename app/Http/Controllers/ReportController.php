<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use DB;


class ReportController extends Controller
{
    //
    public function appointmentReport()
    {

        return view("appintment_report");
    }

    public function appiontment_search(Request $request)
    {
        $from_date = date("Y-m-d", strtotime($request->from_date));
        $to_date = date("Y-m-d", strtotime($request->to_date));

        $appointment = Appointment::where([
            ['app_date', '>=',  $from_date],
            ['app_date', '<=',  $to_date]
        ])
            ->select(DB::raw('doctor_id, count(id) as total,app_date'))
            ->groupBy('doctor_id', 'app_date')
            ->get();

        return view("appointment_summary", compact("appointment"));
    }
}
