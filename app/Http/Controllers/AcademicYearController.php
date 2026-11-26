<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.academic_year');
    }

    /**
     * Store a newly created academic year.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            // 'months' => 'required|array', // commented out
        ]);

        $data = new AcademicYear();
        $data->name = $request->name;
        // $data->months = json_encode($request->months); // commented out
        $data->save();

        return redirect()->route('academic-year.read')->with('success', 'Academic Year Added Successfully!');
    }

    /**
     * Show all academic years.
     */
    public function read()
    {
        $data['academic_year'] = AcademicYear::get();
        return view('admin.academic_year_list', $data);
    }

    /**
     * Delete an academic year.
     */
    public function delete($id)
    {
        $data = AcademicYear::find($id);
        $data->delete();

        return redirect()->route('academic-year.read')->with('success', 'Academic Year Deleted Successfully');
    }

    /**
     * Edit form.
     */
    public function edit($id)
    {
        $data['academic_year'] = AcademicYear::find($id);
        return view('admin.edit_academic_year', $data);
    }

    /**
     * Update an academic year.
     */
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            // 'months' => 'required|array', // commented out
        ]);

        $data = AcademicYear::find($request->id);
        $data->name = $request->name;
        // $data->months = json_encode($request->months); // commented out
        $data->update();

        return redirect()->route('academic-year.read')->with('success', 'Academic Year Updated Successfully');
    }
}
