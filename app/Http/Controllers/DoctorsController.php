<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DoctorsController extends Controller
{
    public function index(){
        $doctors = \App\Models\Doctors::all();
        return view("doctors.index",compact("doctors"));
    }
    
    // public function create() {
    //     return view("doctors.create");
    // }

    public function create() {
        $users = \App\Models\Users::all();
        return view("doctors.create",compact("users"));
    }

    // public function store(Request $request) {
    //     $post = $request->all();

    //     \App\Models\Customers::create($post);

    //   return  response()->json("customers created successfully",200);
    // }
    public function store(Request $request)
    {
        $post = $request->all();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = $file->getClientOriginalName();
            $file->storeAs($filename, ['disk' => 'public']);
            $post['image'] = $filename;
        }


        \App\Models\Doctors::create($post);

        $request->session()->flash('success', "Doctors created Successfully");

        return redirect()->route('doctors-index');
    }

    public function edit($id) {
        $doctors = \App\Models\Doctors::find($id);
        return view("doctors.edit",compact("doctors"));
    }

    // public function update(Request $request) {
    //     $post = $request->all();

    //     unset($post['_token']);

    //     \App\Models\Customers::where('id',$post['id'])->update($post);

    //   return  response()->json("customers updated successfully",200);
    // }
    public function update(Request $request) {
        $post = $request->all();

        unset($post['_token']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = $file->getClientOriginalName();
            $file->storeAs($filename, ['disk' => 'public']);
            $post['image'] = $filename;
        }

        \App\Models\Doctors::where('id',$post['id'])->update($post);

      return  response()->json("doctors updated successfully",200);
    }

    public function delete(Request $request, $id)
    {
        \App\Models\Doctors::where("id", $id)->delete();
        
        $request->session()->flash('success', "Doctors Deleted Successfully");

        return redirect()->route('doctors-index');
    }
}
