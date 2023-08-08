<?php

namespace App\Http\Controllers;

use App\Models\package;
use App\Models\Service;
use DB;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $packages = package::groupBy('p_name')->get();
        return view("package", compact("packages"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // $service = Service::all();
        $service = DB::select('select * from services where status="Active" ');
        return view("package_add", compact("service"));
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
        for ($i = 0; $i < count($request->item_id); $i++) {
            $package = new package();
            $package->p_name = $request->p_name;
            $package->desc = $request->desc;
            $package->item_id = $request->item_id[$i];
            $package->item_name = $request->item_name[$i];
            $package->qunatity = $request->quantity[$i];
            $package->total = $request->total;
            $package->status = $request->status;
            $package->save();
        }
        return Redirect()->route('package.index');

    }

    /**
     * Display the specified resource.
     *
     * @param \App\package $package
     * @return \Illuminate\Http\Response
     */
    public function show(package $package)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\package $package
     * @return \Illuminate\Http\Response
     */
    public function edit(package $package)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\package $package
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, package $package)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\package $package
     * @return \Illuminate\Http\Response
     */
    public function destroy(package $package)
    {
        //
    }
    public function package_delete($id)
    {
        $data =package::where("p_name",$id)->delete();
        return redirect()->back();
    }
}
