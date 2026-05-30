<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PatientsController extends Controller
{
    public function index(){
        $patients = \App\Models\Patients::all();
        return view("patients.index",compact("patients"));
    }
    
    // public function create() {
    //     return view("doctors.create");
    // }

    public function create() {
        $users = \App\Models\Users::all();
        return view("patients.create",compact("users"));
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


        \App\Models\Patients::create($post);

        $request->session()->flash('success', "Patients created Successfully");

        return redirect()->route('patients-index');
    }

    public function edit($id) {
        $patients = \App\Models\Patients::find($id);
        return view("patients.edit",compact("patients"));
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

        \App\Models\Patients::where('id',$post['id'])->update($post);

      return  response()->json("patients updated successfully",200);
    }

    public function delete(Request $request, $id)
    {
        \App\Models\Patients::where("id", $id)->delete();
        
        $request->session()->flash('success', "Patients Deleted Successfully");

        return redirect()->route('patients-index');
    }
}
