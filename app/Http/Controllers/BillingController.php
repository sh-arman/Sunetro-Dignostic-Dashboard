<?php

namespace App\Http\Controllers;

use App\Models\billing;
use App\Models\Doctor;
use App\Models\package;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BillingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $bill_list = DB::select("select *,sum(paid) as t_paid,sum(discount) as t_discount from billings group by bill_id order by id desc");
        return view("bill_list", compact("bill_list"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $doctor = Doctor::all();
        $package = package::groupBy('p_name')->get();
        $service = Service::all();
        return view("billing", compact("doctor", "service", "package"));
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
        //dd($request->all());
        $id = DB::select("SHOW TABLE STATUS LIKE 'billings'");
        $next_id = $id[0]->Auto_increment;
        $bill_id = 'B-' . date("Y-m") . '-' . $next_id;

        if (!empty($request->item_name)) {
            for ($i = 0; $i < count($request->item_name); $i++) {

                $bill = new billing();
                $bill->bill_id = $bill_id;
                $bill->patient_id = $request->patient_id;
                $bill->fullname = $request->fullname;
                $bill->phone = $request->phone;
                $bill->address = $request->address;
                $bill->doctor_id = $request->doctor_id;
                $bill->date = $request->date;
                $bill->trans_date = date('Y-m-d');
                $bill->item_name = $request->item_name[$i];
                $bill->item_id = $request->item_id[$i];
                $bill->quantity = $request->quantity[$i];
                $bill->unit_price = $request->unit_price[$i];
                $bill->p_total = $request->p_total[$i];
                $bill->sub_total = $request->sub_total;
                $bill->ref_name = $request->ref_name;
                $bill->collector_name = Auth::user()->name;
                if ($i == 0) {
                    $bill->discount = $request->discount;
                    $bill->final_total = $request->final_total;
                    $bill->paid = $request->paid;
                    $bill->due = $request->due;
                } else {
                    $bill->discount = 0;
                    $bill->final_total = 0;
                    $bill->paid = 0;
                    $bill->due = 0;
                }


                $bill->save();
            }
        }
        $to = $request->phone;

        // $message = "Hello Sir, Your Bill: " . $bill_id . " has been generated. Bill Amount " . $request->sub_total . " tk. You paid " . $request->paid . " tk & your due " . $request->due . " tk. \n Maa Hospital";
        // $token = "2bc03f6503201af3b20462355ec8c621";
        // $url = "http://api.smscpanel.net/api.php";

        // $data = array(
        //     'to' => "$to",
        //     'message' => "$message",
        //     'token' => "$token"
        // ); // Add parameters in key value
        // $ch = curl_init(); // Initialize cURL
        // curl_setopt($ch, CURLOPT_URL, $url);
        // curl_setopt($ch, CURLOPT_ENCODING, '');
        // curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // $smsresult = curl_exec($ch);

        return redirect("/invoice/" . $next_id);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\billing $billing
     * @return \Illuminate\Http\Response
     */
    public function show(billing $billing)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\billing $billing
     * @return \Illuminate\Http\Response
     */
    public function edit(billing $billing)
    {
        //
        $bill_invoice = billing::where("bill_id", $billing->bill_id)->delete();
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\billing $billing
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, billing $billing)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\billing $billing
     * @return \Illuminate\Http\Response
     */
    public function destroy(billing $billing)
    {
        //
    }

    public function invoice($id)
    {
        $invoice = billing::find($id);
        $invoice_arr = billing::where('bill_id', $invoice->bill_id)->where([
            ['item_name', '!=', 'PAID']
        ])->get();
        return view("invo", compact("invoice", "invoice_arr"));
    }

    public function collect_payment()
    {

        return view("collect_payment");
    }

    public function getBillInfo(Request $request)
    {

        $bill_list = DB::select("select billings.*,sum(discount) as t_discount, sum(paid)  as t_paid from billings where bill_id='$request->biil_id' group by bill_id");
        return view("bill_info_for_collection", compact("bill_list"));
    }

    public function store_collection_payment(Request $request)
    {
        $bill = new billing();
        $bill->bill_id = $request->bill_id;
        $bill->fullname = $request->fullname;
        $bill->phone = $request->phone;
        $bill->address = $request->address;
        $bill->doctor_id = $request->doctor_id;
        $bill->date = date("Y-m-d");
        $bill->item_name = "PAID";
        $bill->item_id = 0;
        $bill->quantity = 0;
        $bill->unit_price = 0;
        $bill->p_total = 0;
        $bill->sub_total = 0;
        $bill->discount = $request->discount;
        $bill->final_total = $request->total;
        $bill->paid = $request->paid;
        $bill->collector_name = Auth::user()->name;
        $bill->trans_date = date('Y-m-d');
        $bill->due = 0;


        $bill->save();

        $to = $request->phone;

        $message = "Dear sir recently you paid " . $request->paid . " tk as per your due for Bill: " . $request->bill_id . ". \n Maa Hospital";
        $token = "2bc03f6503201af3b20462355ec8c621";
        $url = "http://api.smscpanel.net/api.php";

        $data = array(
            'to' => "$to",
            'message' => "$message",
            'token' => "$token"
        ); // Add parameters in key value
        $ch = curl_init(); // Initialize cURL
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $smsresult = curl_exec($ch);


        toastr()->success("Collection Complete");
        return redirect()->back();
    }

    public function pay_list()
    {
        $bill = billing::where("item_name", "PAID")->orderBy("id", "desc")->get();
        return view("pay_list", compact("bill"));
    }

    public function collection_delete($id)
    {
        //
        $bill = billing::find($id)->delete();
        return redirect()->back();
    }

    public function bill_details($id)
    {
        $invoice = billing::with('doctor_info')->where("bill_id", $id)->first();
        $invoice_arr = billing::where('bill_id', $invoice->bill_id)->where([
            ['item_name', '!=', 'PAID']
        ])->get();
        $bill_arr = billing::where('bill_id', $invoice->bill_id)->where([
            ['item_name', '=', 'PAID']
        ])->get();
        return view("bill_details", compact("invoice", "invoice_arr", "bill_arr"));
    }
}
