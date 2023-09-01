<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Department;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class PatientController extends Controller
{
    public function all_patient()
    {


        $patients = Patient::latest()->get();
        return view('patient.patient', compact('patients'));
    }

    public function create_patient()
    {
        return view('patient.add_patient');
    }

    public function store(Request $request)
    {

        $id = DB::select("SHOW TABLE STATUS LIKE 'patients'");
        $next_id = $id[0]->Auto_increment;
        $connect = Http::get('https://druglix.ma-his.com/api/create_customer/' . $next_id . '_' . $request->patient_name . '_' . $request->phone . '_' . $request->address);
        $patients = new Patient();
        $patients->patient_name = $request->patient_name;
        $patients->phone = $request->phone;
        $patients->gender = $request->gender;
        $patients->date_of_birth = $request->date_of_birth;
        $patients->email = $request->email;
        $patients->nid = $request->nid;
        $patients->blood_group = $request->blood_group;
        $patients->address = $request->address;
        $patients->guardian_name = $request->guardian_name;
        $patients->g_relation = $request->g_relation;
        $patients->g_phone = $request->g_phone;
        $patients->g_nid = $request->g_nid;
        $patients->pre_address = $request->pre_address;
        $patients->per_address = $request->per_address;


        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '1.' . $extension;
            $file->move('image/', $filename);
            $patients->picture = $filename;
        }
        $patients->created_at = Carbon::now();

        $patients->save();
        toastr()->success(' New Patient Created Successfully.');


        return redirect()->route('patient');
    }

    public function detail_patient($id)
    {
        $patients = Patient::find($id);
        $appointment = Appointment::where("patient_id", $patients->id)->get();
        return view('patient.patient_profile', compact('patients', 'appointment'));
    }

    public function delete_patient($id)
    {
        $connect = Http::get('https://druglix.ma-his.com/api/delete_customer/' . $id);

        $patient = Patient::findOrFail($id);
        $patient->delete();
        toastr()->error('Patient Deleted Successfully.');
        return Redirect()->back();
    }

    public function edit_patient($id)
    {
        $patients = Patient::find($id);
        return view('patient.update_patient', compact('patients'));
    }

    public function update_patient(Request $request, $id)
    {
        $connect = Http::get('https://druglix.ma-his.com/api/edit_customer/' . $id . '/' . $id . '_' . $request->patient_name . '_' . $request->phone . '_' . $request->address);

        $patients = Patient::find($id);

        $patients->patient_name = $request->patient_name;
        $patients->phone = $request->phone;
        $patients->gender = $request->gender;
        $patients->date_of_birth = $request->date_of_birth;
        $patients->email = $request->email;
        $patients->nid = $request->nid;
        $patients->blood_group = $request->blood_group;
        $patients->address = $request->address;
        $patients->guardian_name = $request->guardian_name;
        $patients->g_relation = $request->g_relation;
        $patients->g_phone = $request->g_phone;
        $patients->g_nid = $request->g_nid;
        $patients->pre_address = $request->pre_address;
        $patients->per_address = $request->per_address;


        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '1.' . $extension;
            $file->move('image/', $filename);
            $patients->picture = $filename;
        }
        $patients->updated_at = Carbon::now();

        $patients->save();
        toastr()->info('Patient Update Successfully.');
        return Redirect()->route('patient');
    }

    public function search_patient(Request $request)
    {
        $get_id = explode("-", $request->searchField);
        if (isset($get_id[1]))
            $result = DB::select("select * from  patients where id='$get_id[1]' group by patient_name");
        else
            $result = DB::select("select * from  patients where phone like '%$get_id[0]%' or patient_name like '%$get_id[0]%'  group by patient_name");

        return json_encode($result);
    }
    public function search_patient_by_appointment_id(Request $request)
    {
        $app = $request->searchField;
        $app_id = explode("-", $app);
        if (isset($app_id)) {
            $result = DB::select("select * from  appointments where id='$app_id[3]'");

            return json_encode($result);
        }
    }
}
