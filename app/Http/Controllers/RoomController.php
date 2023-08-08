<?php

namespace App\Http\Controllers;
use DB;
use App\Models\Room;
use App\Models\Department;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RoomController extends Controller
{
    public function all_room()
    {
        $rooms = Room::latest()->get();
        return view('room.room', compact('rooms'));
    }
    public function create()
    {
        $departments = DB::select('select * from departments where department_status="Active" ');
	    return view('room.add_room')->with('departments', $departments);
    }
    public function store_room(Request $request)
    {

        Room::insert([
            'room_no' => $request->room_no,
            'department_id'=>$request->department_id,
            'description'=> $request->description,
            'room_status'=> $request->room_status,
            'created_at' => Carbon::now()
        ]);
        toastr()->success('New Room Created Successfully.');
        return redirect()->route('room');
    }
    public function delete_room($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();
        toastr()->error('Room Deleted Successfully.');
        return Redirect()->back();
    }

    public function edit_room($id)
    {
        $rooms = Room::find($id);
        $departments = DB::select('select * from departments where department_status="Active" ');
        return view('room.update_room',compact('departments','rooms'));
    }
    public function update_room(Request $request, $id)
    {

        $room=Room::find($id);
        // echo($room);
        // Department::whereId($id)->update($validatedData);
        $room->update([
            'room_no' => $request->room_no,
            'department_id'=>$request->department_id,
            'description'=> $request->description,
            'room_status'=> $request->room_status,
            'updated_at' => Carbon::now()
        ]);
        toastr()->info('Room Updated Successfully.');
        return Redirect()->route('room');

    }

}
