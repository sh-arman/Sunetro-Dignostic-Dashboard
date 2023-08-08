<?php

namespace App\Http\Controllers;
use App\Models\Menu;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MenuController extends Controller
{
    public function all_menu()
    {
        $menus = Menu::latest()->get();
        return view('menu.menu', compact('menus'));
    }

    public function create()
    {
        $menu = Menu::get();
	    return view('menu.add_menu')->with('menu', $menu);
    }
    public function store_menu(Request $request)
    {

        Menu::insert([
            'menu_name' => $request->menu_name,
            'icon'=>$request->icon,
            'submenu'=> $request->submenu,
            'url'=> $request->uri,
            'status'=> $request->status,
            'created_at' => Carbon::now()
        ]);
        toastr()->success('New Menu Created Successfully.');
        return redirect()->route('menu');
    }
    public function delete_menu($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();
        toastr()->error(' Menu Deleted Successfully.');
        return Redirect()->back();
    }
    public function edit_menu($id)
    {
        $menus = Menu::find($id);
        $main_menus = Menu::get();
        return view('menu.update_menu',compact('menus','main_menus'));
    }
    public function update_menu(Request $request, $id)
    {

        $menu=Menu::find($id);
        $menu->update([
            'menu_name' => $request->menu_name,
            'icon'=>$request->icon,
            'submenu'=> $request->submenu,
            'url'=> $request->uri,
            'status'=> $request->status,
            'updated_at' => Carbon::now()
        ]);
        toastr()->info(' Menu Update Successfully.');
        return Redirect()->route('menu');

    }
}
