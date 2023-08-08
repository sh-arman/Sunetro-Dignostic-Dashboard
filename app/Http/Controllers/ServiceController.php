<?php

namespace App\Http\Controllers;
use App\Models\Service;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ServiceController extends Controller
{
    public function all_service()
    {
        $services = Service::latest()->get();
        return view('service.service', compact('services'));
    }
    public function create()
    {
        return view('service.add_service');
    }
    public function store_service(Request $request)
    {

        Service::insert([
            'title' => $request ->title,
	        'description' => $request ->description,
	        'rate' => $request ->rate,
            'status' => $request ->status,
            'created_at' => Carbon::now()
        ]);
        toastr()->success('New Service Created Successfully.');
        return redirect()->route('service');
    }
    public function delete($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();
        toastr()->error('Service Deleted Successfully.');
        return Redirect()->back();
    }
    public function edit_service($id)
    {
        $service = Service::find($id);
        return view('service.update_service',compact('service'));
    }
    public function update_service(Request $request, $id)
    {

        $service=Service::find($id);
        $service->update([
            'title' => $request ->title,
	        'description' => $request ->description,
	        'rate' => $request ->rate,
            'status' => $request ->status,
            'updated_at' => Carbon::now()
        ]);
        toastr()->info('Service Updated Successfully.');
        return Redirect()->route('service');
    }
}
