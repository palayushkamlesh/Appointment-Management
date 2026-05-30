<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardsController extends Controller
{
    public function index(){
        $dashboards=\App\Models\Dashboards::all();
        return view("dashboards.index",compact("dashboards"));
    }
    
    public function create() {
        return view("dashboards.create");
    }

    public function store(Request $request) {
        $post = $request->all();

        \App\Models\Dashboards::create($post);

      return  response()->json("dashboards created successfully",200);
    }
    
    public function edit($id) {
        $dashboards = \App\Models\Dashboards::find($id);
        return view("dashboards.edit",compact("dashboards"));
    }

    public function update(Request $request) {
        $post = $request->all();

        unset($post['_token']);

        \App\Models\Dashboards::where('id',$post['id'])->update($post);

      return  response()->json("dashboards updated successfully",200);
    }


    public function delete(Request $request, $id)
    {
        \App\Models\Dashboards::where("id", $id)->delete();
        
        $request->session()->flash('success', "Dashboards Deleted Successfully");

        return redirect()->route('dashboards-index');
    }
}
