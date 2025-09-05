<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\College;

class CollegeController extends Controller
{
    public function index(){
        $college = College::join('teachers', 'colleges.chairperson', '=', 'teachers.id')
            ->select('colleges.*', 'teachers.firstname', 'teachers.middlename', 'teachers.lastname')
            ->orderBy('colleges.collegename', 'asc')
            ->get();
            
        return view('admin.college.index', ['colleges' => $college]);
    }

    public function toggleStatus($id){
        $college = College::findOrFail($id);
        
        // Toggle the status
        $college->status = ($college->status == 1) ? 2 : 1;
        $college->save();

        return redirect()->back()->with('success', 'College status updated successfully.');
    }

    public function create(){

        $teachers = Teacher::all();
        return view('admin.college.create', compact('teachers'));
    }

    public function store(Request $request){
        $data = $request->validate([
            'collegename' => 'required|string',
            'abbr' => 'required|string',
            'chairperson' => 'required|string',
            'description' => 'required|string',
            'status' => 'required|string'
        ]);

        $newCollege = College::create($data);

        return redirect(route('college.index'))->with('Success', 'College Added Successfully');
    }

    public function edit(College $college){
        
        $teachers = Teacher::all();

        return view('admin.college.edit', compact('college', 'teachers'));
    }

    public function update(Request $request, College $college){
        $data = $request->validate([
            'collegename' => 'required|string',
            'abbr' => 'required|string',
            'chairperson' => 'required|string',
            'description' => 'required|string',
            'status' => 'required|string'
        ]);

        $college->update($data);

        return redirect(route('college.index'))->with('Update', 'College Updated Successfully');
    }

    public function destroy(College $college){
        $college->delete();

        return redirect(route('college.index'))->with('Delete', 'College Delete Successfully');
    }
}
