<?php

namespace App\Http\Controllers;

use App\Models\AssignSubjectToClass;
use App\Models\Timetable;
use App\Models\Day;
use App\Models\Classes;
use App\Models\Subject;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function index()
    {
        $data['days'] = Day::all();
        $data['classes'] = Classes::all();
        $data['subjects'] = Subject::all();
        $data['batches'] = ['First Batch', 'Second Batch', 'Third Batch', 'Fourth Batch']; // ✅ Added batches list
        return view('admin.timetable.create', $data);
    }

    public function store(Request $request)
    {
        // ✅ Validation updated
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'batch'    => 'required|string|max:50',
        ]);

        $class_id = $request->class_id;
        $batch = $request->batch;

        $timetableInput = $request->input('timetable', []);

        if (empty($timetableInput)) {
            return redirect()->back()->with('error', 'No timetable data provided.');
        }

        $created = 0;

        foreach ($timetableInput as $key => $entry) {

            // CASE A: direct single row
            if (is_array($entry) && array_key_exists('start_time', $entry)) {
                $day_id = $entry['day_id'] ?? null;
                $start_time = $entry['start_time'] ?? null;
                $end_time = $entry['end_time'] ?? null;
                $room_no = $entry['room_no'] ?? null;

                if (!empty($start_time)) {
                    Timetable::create([
                        'class_id'   => $class_id,
                        'batch'      => $batch,
                        'day_id'     => $day_id,
                        'subject_id' => $entry['subject_id'] ?? null,
                        'start_time' => $start_time,
                        'end_time'   => $end_time,
                        'room_no'    => $room_no,
                    ]);
                    $created++;
                }

                continue;
            }

            // CASE B: nested day arrays
            if (is_array($entry)) {
                foreach ($entry as $maybeSlotKey => $slot) {
                    if (!is_array($slot)) continue;

                    $day_id = is_numeric($key) ? ($slot['day_id'] ?? null) : $key;
                    $start_time = $slot['start_time'] ?? null;
                    $end_time = $slot['end_time'] ?? null;
                    $room_no = $slot['room_no'] ?? null;

                    if (!empty($start_time)) {
                        Timetable::create([
                            'class_id'   => $class_id,
                            'batch'      => $batch,
                            'day_id'     => $day_id,
                            'subject_id' => $slot['subject_id'] ?? null,
                            'start_time' => $start_time,
                            'end_time'   => $end_time,
                            'room_no'    => $room_no,
                        ]);
                        $created++;
                    }
                }
            }
        }

        if ($created > 0) {
            return redirect()->back()->with('success', "Timetable created successfully for $batch. ($created slots added)");
        }

        return redirect()->back()->with('error', 'No valid slots found to save.');
    }

    public function read(Request $request)
    {
        $data['classes'] = Classes::all();
        $data['batches'] = ['First Batch', 'Second Batch', 'Third Batch', 'Fourth Batch']; // ✅ for filter
        $data['subjects'] = [];

        $timetables = Timetable::with('class', 'subject', 'day');

        if ($request->class_id) {
            $timetables->where('class_id', $request->class_id);
            $data['subjects'] = AssignSubjectToClass::with('subject')
                ->where('class_id', $request->class_id)
                ->get();
        }

        // ✅ Filter by batch
        if ($request->batch) {
            $timetables->where('batch', $request->batch);
        }

        if ($request->subject_id) {
            $timetables->where('subject_id', $request->subject_id);
        }

        $data['timetables'] = $timetables->get();

        return view('admin.timetable.list', $data);
    }

    public function delete($id)
    {
        $data = Timetable::find($id);
        $data->delete();
        return redirect()->route('timetable.read')->with('success', 'Timetable deleted Successfully');
    }

   public function edit($id)
{
    $timetable = Timetable::findOrFail($id);
    $data['timetable'] = $timetable;
    $data['classes'] = Classes::all();
    $data['days'] = Day::all();
    $data['batches'] = ['First Batch', 'Second Batch', 'Third Batch', 'Fourth Batch'];

    return view('admin.timetable.edit', $data);
}

public function update(Request $request, $id)
{
    $request->validate([
        'class_id' => 'required|exists:classes,id',
        'batch'    => 'required|string|max:50',
        'day_id'   => 'required|exists:days,id',
        'start_time' => 'required',
        'end_time'   => 'required',
    ]);

    $timetable = Timetable::findOrFail($id);
    $timetable->update([
        'class_id'   => $request->class_id,
        'batch'      => $request->batch,
        'day_id'     => $request->day_id,
        'start_time' => $request->start_time,
        'end_time'   => $request->end_time,
        'room_no'    => $request->room_no,
    ]);

    return redirect()->route('timetable.read')->with('success', 'Timetable updated successfully.');
}
public function getBatches($class_id)
{
    // Get distinct batches for the selected class
    $batches = Timetable::where('class_id', $class_id)
        ->whereNotNull('batch')
        ->distinct()
        ->pluck('batch');

    return response()->json($batches);
}


}
