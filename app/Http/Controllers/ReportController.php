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
    public function salesReport()
    {

        return view("sales_report");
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

    public function sales_search(Request $request)
    {
        $from_date = date("Y-m-d", strtotime($request->from_date));
        $to_date = date("Y-m-d", strtotime($request->to_date));

        $bill_list = DB::select("select date,count(bill_id) as total_bill,sum(sub_total) as sub_total ,sum(discount) as t_discount, sum(paid)  as t_paid from billings where date >='$from_date'  and date <='$to_date'   group by date, bill_id ");


        return view("sales_summary", compact("bill_list"));
    }
}
