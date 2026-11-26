<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.announcement.form');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
 public function store(Request $request)
{
    $request->validate([
        'message' => 'required',
        'type'    => 'required',
        'class_id'=> 'nullable|exists:classes,id', // ✅ naya validation
    ]);

    $announcement = new Announcement();
    $announcement->message  = $request->message;
    $announcement->type     = $request->type;
    $announcement->class_id = $request->class_id; // ✅ save class id
    $announcement->save();

    session()->flash('announcement_message', $announcement->message);
    session()->flash('announcement_type', $announcement->type);

    return redirect()->route('announcement.create')->with('success','Announcement Broadcast Successfully');
}



    /**
     * Display the specified resource.
     */
    public function read(){
        $data['announcement'] = Announcement::latest()->get();
        return view('admin.announcement.list', $data);
    }
   

    /**
     * Show the form for editing the specified resource.
     */
   public function edit($id) {
    $announcement = Announcement::find($id);
    
    if (!$announcement) {
        return redirect()->route('announcement.read')
                         ->with('error', 'Announcement not found.');
    }

    return view('admin.announcement.edit_form', compact('announcement'));
}

  

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $request->validate([
        'message' => 'required',
        'type'    => 'required',
        'class_id'=> 'nullable|exists:classes,id',
    ]);

    $announcement = Announcement::find($id);
    $announcement->message  = $request->message;
    $announcement->type     = $request->type;
    $announcement->class_id = $request->class_id;
    $announcement->update();

    return redirect()->route('announcement.read')->with('success','Announcement updated successfully');
}

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $announcement = Announcement::find($id);
        $announcement->delete();
                return redirect()->route('announcement.read')->with('success','Announcement broadcast detail Deleted successfully');

    }
}
