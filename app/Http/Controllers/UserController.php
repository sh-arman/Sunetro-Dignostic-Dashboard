<?php

namespace App\Http\Controllers;
use DB;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use App\Services\PayUService\Exception;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('users.users', compact('users'));
    }
    public function create_users()
    {
        return view('users.add_users');
    }
    public function store_users(Request $request)
    {

        try {

            User::insert([
                'name' => $request ->name,
                'email' => $request ->email,
                'password' => $request ->password,
                'users_type' => $request ->users_type,
                'status' => $request ->status,
                'created_at' => Carbon::now()
            ]);
            toastr()->success('New User Created Successfully.');
            return redirect()->route('users');

        } catch (\Exception $e) {

            toastr()->success('This Email is Already Exist. Please Try Another');
            return redirect()->route('users');
        }
    }
    public function delete_users($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        toastr()->error(' User Deleted Successfully.');
        return Redirect()->back();
    }
    public function edit_users($id)
    {
        $users = User::find($id);
        return view('users.update_users',compact('users'));
    }
    public function update_users(Request $request, $id)
    {

        try {
            $users=User::find($id);
            // DD($request->all());
            $users->name = $request ->name;
            $users->email = $request ->email;
            $users->password = $request ->password;
            $users->users_type = $request ->users_type;
            $users->status = $request ->status;
            $users->updated_at =Carbon::now();

            $users->save();
            toastr()->info(' User Updated Successfully.');
            return Redirect()->route('users');

        } catch (\Exception $e) {

            toastr()->success('This Email is Already Exist. Please Try Another');
            return redirect()->route('users');
        }

    }
}
