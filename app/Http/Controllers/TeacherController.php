<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index(){

        $teachers = Teacher::all();
        return view('admin.teacher.index', ['teachers' => $teachers]);
    }

    public function toggleStatus($id){
        $college = Teacher::findOrFail($id);
        
        // Toggle the status
        $college->status = ($college->status == 1) ? 2 : 1;
        $college->save();

        return redirect()->back()->with('success', 'Teacher status updated successfully.');
    }

    public function create(){

        return view('admin.teacher.create');
    }

    public function store(Request $request){
        $data = $request->validate([
            'firstname' => 'required|string',
            'lastname' => 'required|string',
            'middlename' => 'required|string',
            'gender' => 'required|string',
            'emailaddress' => 'required|string',
            'contactno' => 'required|string',
            'position' => 'required|string',
            'status' => 'required|string'
        ]);

        $newTeacher = Teacher::create($data);

        return redirect(route('teacher.index'))->with('Success', 'Teacher Added Successfully');

    }

    public function edit(Teacher $teacher){

        return view('admin.teacher.edit', ['teachers' => $teacher]);
    }

    public function update(Request $request, Teacher $teacher){
        $data = $request->validate([
            'firstname' => 'required|string',
            'lastname' => 'required|string',
            'middlename' => 'required|string',
            'gender' => 'required|string',
            'emailaddress' => 'required|string',
            'contactno' => 'required|string',
            'position' => 'required|string',
            'status' => 'required|string'
        ]);

        $teacher->update($data);

        return redirect(route('teacher.index'))->with('Update', 'Teacher Update Successfully');
    }

    public function destroy(Teacher $teacher){
        $teacher->delete();

        return redirect(route('teacher.index'))->with('Delete', 'Teacher Delete Successfully');
    }
}
