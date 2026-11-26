<?php

namespace App\Http\Controllers;

use App\Models\Classes;
use Illuminate\Http\Request;

class ClassesController extends Controller
{
  
    public function index()
    {
        return view('admin.class.class');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required'
        ]);
        $data = new Classes();
        $data->name = $request->name;
        $data->save();
        return redirect()->route('class.read')->with('success', 'Classes Added Successfully!');
    }

     public function read()
    {
        $data['class']= Classes::get();

       return view('admin.class.class_list' , $data);
    }

     public function delete($id){
        $data = Classes::find($id);
        $data->delete();
        return redirect()->route('class.read')->with('success', 'Class Deleted Successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data['class']= Classes::find($id);
        return view('admin.class.class_edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $data = Classes::find($request->id);
        $data->name= $request->name;
        $data->update();
                return redirect()->route('class.read')->with('success', 'Class Updated Successfully');

    }


}
