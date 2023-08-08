<?php

namespace App\Http\Controllers;
use App\Models\Room;
use App\Models\Department;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DepartmentController extends Controller
{
    public function all_department()
    {
        $departments = Department::latest()->get();
        return view('department.department', compact('departments'));
    }
    public function create()
    {
        return view('department.add_department');
    }
    public function store_department(Request $request)
    {

        Department::insert([
            'department_name' => $request ->department_name,
	        'department_description' => $request ->department_description,
	        'department_status' => $request ->department_status,
            'created_at' => Carbon::now()
        ]);
        toastr()->success(' New Department Created Successfully.');
        return redirect()->route('department');
    }
    public function delete($id)
    {
        $department = Department::findOrFail($id);
        $department->delete();
        toastr()->error(' Department Deleted Successfully.');
        return Redirect()->back();
    }
    public function edit_department($id)
    {
        $department = Department::find($id);
        return view('department.update_department',compact('department'));
    }
    public function update_department(Request $request, $id)
    {

        $department=Department::find($id);
        $department->update([
            'department_name' => $request ->department_name,
	        'department_description' => $request ->department_description,
	        'department_status' => $request ->department_status,
            'updated_at' => Carbon::now()
        ]);
        toastr()->info('Department Update Successfully.');
        return Redirect()->route('department');

    }

}
