<?php

namespace App\Http\Controllers;

use App\Models\FeeHead;
use Illuminate\Http\Request;

class FeeHeadController extends Controller
{
 
    public function index()
    {
       return view('admin.fee-head.fee-head');
    }

       public function store(Request $request)
    {
        $request->validate([
            'name'=>'required'
        ]);
        $data = new FeeHead();
        $data->name = $request->name;
        $data->save();
        return redirect()->route('fee-head.read')->with('success', 'FeeHead Added Successfully!');
    }

       public function read()
    {
        $data['fee']= FeeHead::latest()->get();

       return view('admin.fee-head.fee-head-list' , $data);
    }

     public function delete($id){
        $data = FeeHead::find($id);
        $data->delete();
        return redirect()->route('fee-head.read')->with('success', 'FeeHead Deleted Successfully');
    }

     public function edit($id)
    {
        $data['fee']= FeeHead::find($id);
        return view('admin.fee-head.edit-fee-head', $data);
    }

      public function update(Request $request)
    {
        $data = FeeHead::find($request->id);
        $data->name= $request->name;
        $data->update();
                return redirect()->route('fee-head.read')->with('success', 'FeeHead Updated Successfully');

    }

}
