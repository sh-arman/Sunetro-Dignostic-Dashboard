<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\billing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('dashboard');
    }

    public function settings(Request $request)
    {
        $email = $request->session()->get("admin");
        $password = $request->session()->get("password");
        return view("settings", compact("email", "password"));
    }

    public function settings1(Request $request)
    {
        if ($request->pass2 == $request->pass3) {
            $user = User::find(Auth::id());
            $user->email = $request->email;
            $user->password = Hash::make($request->pass2);
            $user->save();
            return redirect("/login");
        } else {
            return redirect()->back();
        }

    }

    public function dashboard()
    {
        $today = date("Y-m-d");
        $appointment = count(Appointment::where('app_date', $today)->get());
        $next_appointment = count(Appointment::where([
            ['app_date', '>', $today]
        ])->get());
        $today_bill = count(billing::where('date', $today)->get());
        $today_amount = DB::select("select sum(p_total) as purchase_total, sum(discount) as total_discount,
         sum(paid) as total_paid,sum(due) as total_due from billings where date='$today'");
        $total_expense = DB::select("select sum(amount) as total_expense from income_expenses where type=2 and date='$today'");

        $all_amount = DB::select("select sum(p_total) as purchase_total, sum(discount) as total_discount,
         sum(paid) as total_paid,sum(due) as total_due from billings");
        $all_expense = DB::select("select sum(amount) as total_expense from income_expenses where type=2 ");


        return view('dashboard_v2', compact("all_expense", "all_amount", "appointment", "next_appointment", "today_bill", "today_amount", "total_expense"));
    }

    public function dashboard_search(Request $request)
    {
        $from_date= date("Y-m-d",strtotime($request->from_date));
        $to_date= date("Y-m-d",strtotime($request->to_date));

        $all_amount = DB::select("select sum(p_total) as purchase_total, sum(discount) as total_discount,
         sum(paid) as total_paid,sum(due) as total_due from billings where date between '$from_date' and '$to_date' ");
        return view("dashboard_summary",compact("all_amount"));

    }
}
