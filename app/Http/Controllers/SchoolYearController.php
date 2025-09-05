<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolYear;

class SchoolYearController extends Controller
{
    public function index(){

        $schoolyears = SchoolYear::orderBy('schoolyear', 'desc')->get();

        return view('admin.schoolyear.index', ['school_years' => $schoolyears]);
    }

    public function toggleStatus($id){
        $schoolyear = SchoolYear::findOrFail($id);
        
        // Toggle the status
        $schoolyear->status = ($schoolyear->status == 1) ? 2 : 1;
        $schoolyear->save();

        return redirect()->back()->with('success', 'Schoo Year status updated successfully.');
    }

    public function create(){
        return view('admin.schoolyear.create');
    }

    public function store(Request $request){
        $data = $request->validate([
            'schoolyear' => 'required|string',
            'semester' => 'required|string',
            'status' => 'required|string',
        ]);

        $newSchoolYear = SchoolYear::create($data);

        return redirect(route('schoolyear.index'))->with('Success', 'SchoolYear Added Successfully');
    }

    public function edit(SchoolYear $schoolyear){
        return view('admin.schoolyear.edit', ['school_year' => $schoolyear]);
    }

    public function update(Request $request, SchoolYear $schoolyear){
        $data = $request->validate([
            'schoolyear' => 'required|string',
            'semester' => 'required|string',
            'status' => 'required|string',
        ]);

        $schoolyear->update($data);

        return redirect(route('schoolyear.index'))->with('Update', 'SchoolYear Updated Successfully');
    }

    public function destroy(SchoolYear $schoolyear){
        $schoolyear->delete();

        return redirect(route('schoolyear.index'))->with('Delete', 'SchoolYear Deleted Successfully');
    }
}
