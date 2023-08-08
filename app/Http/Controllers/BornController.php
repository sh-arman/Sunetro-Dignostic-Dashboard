<?php

namespace App\Http\Controllers;
use App\Models\Born;
use App\Models\Death;
use App\Models\Doctor;
use App\Models\DischargeCertificate;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BornController extends Controller
{
    public function index()
    {
        $born = Born::all();
        $death = Death::all();
        $discharge = DischargeCertificate::all();
        return view("born.born", compact("born", "death", "discharge"));
    }
    public function create()
    {
        $id = DB::select("SHOW TABLE STATUS LIKE 'borns' ");
        $next_id = $id[0]->Auto_increment;
        $id = DB::select("SHOW TABLE STATUS LIKE 'deaths' ");
        $death_id = $id[0]->Auto_increment;
        $doctor = Doctor::all();
        $doctor1 = Doctor::all();
        return view("born.add_born", compact("next_id", "death_id", "doctor", "doctor1"));
    }
    public function store(Request $request)
    {
        $born = new Born();
        $born->id = $request->id;
        $born->name = $request->name;
	    $born->gender = $request->gender;
	    $born->mother_patient_id = $request->mother_patient_id;
        $born->birth_date = $request->birth_date;
        $born->birth_time= $request->birth_time;
        $born->m_name = $request->m_name;
        $born->m_nid = $request->m_nid;
        $born->m_nationality = $request->m_nationality;
        $born->m_religion = $request->m_religion;
        $born->f_name = $request->f_name;
        $born->f_nid = $request->f_nid;
        $born->f_nationality = $request->f_nationality;
        $born->f_religion = $request->f_religion;
        $born->c_date = $request->c_date;
        $born->pre_address = $request->pre_address;
        $born->per_address = $request->per_address;

        $born->weight = $request->weight;
        $born->pre_village = $request->pre_village;
        $born->pre_p_o = $request->pre_p_o;
        $born->pre_upazila = $request->pre_upazila;
        $born->pre_district = $request->pre_district;

        $born->per_village = $request->per_village;
        $born->per_p_o = $request->per_p_o;
        $born->per_upazila = $request->per_upazila;
        $born->per_district = $request->per_district;

        $born->created_at=Carbon::now();

        $born ->save();
        toastr()->success(' Born Certificate Created Successfully.');
        return redirect()->route('born_profile', $born->id);
    }

    public function destory($id)
    {
        $born = Born::findOrFail($id);
        $born->delete();
        toastr()->error(' Born Certificate Deleted Successfully.');

        return Redirect()->back();
    }

    public function edit($id)
    {
        $born = Born::find($id);
        return view('born.update',compact('born'));
    }

    public function update(Request $request, $id)
    {
        $born = Born::find($id);
        $born->id = $request->id;
        $born->name = $request->name;
	    $born->gender = $request->gender;
	    $born->mother_patient_id = $request->mother_patient_id;
        $born->birth_date = $request->birth_date;
        $born->birth_time= $request->birth_time;
        $born->m_name = $request->m_name;
        $born->m_nid = $request->m_nid;
        $born->m_nationality = $request->m_nationality;
        $born->m_religion = $request->m_religion;
        $born->f_name = $request->f_name;
        $born->f_nid = $request->f_nid;
        $born->f_nationality = $request->f_nationality;
        $born->f_religion = $request->f_religion;
        $born->c_date = $request->c_date;
        $born->pre_address = $request->pre_address;
        $born->per_address = $request->per_address;

        $born->weight = $request->weight;
        $born->pre_village = $request->pre_village;
        $born->pre_p_o = $request->pre_p_o;
        $born->pre_upazila = $request->pre_upazila;
        $born->pre_district = $request->pre_district;

        $born->per_village = $request->per_village;
        $born->per_p_o = $request->per_p_o;
        $born->per_upazila = $request->per_upazila;
        $born->per_district = $request->per_district;

        $born->updated_at=Carbon::now();

        $born ->save();
        toastr()->info(' Born Certificate Update Successfully.');
        return redirect()->route('born');
    }

    public function death_store(Request $request)
    {
        $death = new Death();
        $death->id = $request->id;
        $death->name = $request->name;
	    $death->gender = $request->gender;
	    $death->birth_date = $request->birth_date;
        $death->birth_time= $request->birth_time;
        $death->address = $request->address;
        $death->nationality = $request->nationality;
        $death->religion = $request->religion;
        $death->date = $request->date;
        $death->doctor_id = $request->doctor_id;
        $death->cabin_no = $request->cabin_no;
        $death->bed_no = $request->bed_no;
        $death->death_date = $request->death_date;
        $death->death_time = $request->death_time;
        $death->cause = $request->cause;
        $death->place = $request->place;
        $death->death_body_taken = $request->death_body_taken;
        $death->relation = $request->relation;
        $death->relative_address = $request->relative_address;
        $death->relative_phone = $request->relative_phone;
        $death->relative_nid = $request->relative_nid;
    	$death->issue_date = $request->issue_date;
        $death->created_at=Carbon::now();

        $death ->save();
        toastr()->success(' Death Certificate Created Successfully.');
        return redirect()->route('death_profile', $death->id);
    }


    public function death_destory($id)
    {
        $death = Death::findOrFail($id);
        $death->delete();
        toastr()->error(' Death Certificate Delete Successfully.');
        return Redirect()->back();
    }

    public function death_edit($id)
    {
        $death = Death::find($id);
        $doctor = Doctor::all();
        return view('born.death_update',compact('death','doctor'));
    }


    public function death_update(Request $request, $id)
    {
        $death = Death::find($id);
        $death->id = $request->id;
        $death->name = $request->name;
	    $death->gender = $request->gender;
	    $death->birth_date = $request->birth_date;
        $death->birth_time= $request->birth_time;
        $death->address = $request->address;
        $death->nationality = $request->nationality;
        $death->religion = $request->religion;
        $death->date = $request->date;
        $death->doctor_id = $request->doctor_id;
        $death->cabin_no = $request->cabin_no;
        $death->bed_no = $request->bed_no;
        $death->death_date = $request->death_date;
        $death->death_time = $request->death_time;
        $death->cause = $request->cause;
        $death->place = $request->place;
        $death->death_body_taken = $request->death_body_taken;
        $death->relation = $request->relation;
        $death->relative_address = $request->relative_address;
        $death->relative_phone = $request->relative_phone;
        $death->relative_nid = $request->relative_nid;
    	$death->issue_date = $request->issue_date;
        $death->created_at=Carbon::now();

        $death ->save();
        toastr()->info(' Death Certificate Update Successfully.');
        return redirect()->route('born');
    }
    public function death_profile($id)
    {
        $death = Death::findOrFail($id);
        return view('born.death_certificate',compact('death'));
    }

    public function born_profile($id)
    {
        $born = Born::findOrFail($id);
        return view('born.birth_certificate',compact('born'));
    }

    public function discharge_store(Request $request)
    {
        $discharge = new DischargeCertificate();
        $discharge->p_id = $request->p_id;
        $discharge->name = $request->name;
	    $discharge->gender = $request->gender;
	    $discharge->age = $request->age;
        $discharge->g_name= $request->g_name;
        $discharge->phone = $request->phone;
        $discharge->address = $request->address;
        $discharge->relation = $request->relation;
        $discharge->doctor_id = $request->doctor_id;
        $discharge->cabin_no = $request->cabin_no;
        $discharge->addmission_date = $request->addmission_date;
        $discharge->addmission_time = $request->addmission_time;
        $discharge->discharge_date = $request->discharge_date;
        $discharge->discharge_time = $request->discharge_time;
        $discharge->diagnosis = $request->diagnosis;

        $discharge->created_at=Carbon::now();

        $discharge ->save();
        toastr()->success(' Discharge Certificate Created Successfully.');
        return redirect()->route('discharge_profile', $discharge->id);
    }
    public function discharge_profile($id)
    {
        $discharge = DischargeCertificate::findOrFail($id);
        return view('born.discharge_certificate',compact('discharge'));
    }
    public function discharge_destory($id)
    {
        $discharge = DischargeCertificate::findOrFail($id);
        $discharge->delete();
        toastr()->error(' Discharge Certificate Delete Successfully.');
        return Redirect()->back();
    }

    public function discharge_edit($id)
    {
        $discharge = DischargeCertificate::find($id);
        $doctor = Doctor::all();
        return view('born.discharge_update',compact('discharge','doctor'));
    }

    public function discharge_update(Request $request, $id)
    {
        $discharge = DischargeCertificate::find($id);

        $discharge->p_id = $request->p_id;
        $discharge->name = $request->name;
	    $discharge->gender = $request->gender;
	    $discharge->age = $request->age;
        $discharge->g_name= $request->g_name;
        $discharge->phone = $request->phone;
        $discharge->address = $request->address;
        $discharge->relation = $request->relation;
        $discharge->doctor_id = $request->doctor_id;
        $discharge->cabin_no = $request->cabin_no;
        $discharge->addmission_date = $request->addmission_date;
        $discharge->addmission_time = $request->addmission_time;
        $discharge->discharge_date = $request->discharge_date;
        $discharge->discharge_time = $request->discharge_time;
        $discharge->diagnosis = $request->diagnosis;
        $discharge->created_at=Carbon::now();

        $discharge ->save();
        toastr()->info(' Discharge Certificate Update Successfully.');
        return redirect()->route('born');
    }


}
