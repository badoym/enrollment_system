<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\College;
use App\Models\Course;

class CourseController extends Controller
{
    public function index(){

        $course = Course::join('colleges', 'courses.college', '=', 'colleges.id')
            ->where('colleges.status', 1)
            ->select('courses.*', 'colleges.collegename')
            ->get();

        return view('admin.course.index', ['courses' => $course]);
    }

    public function create(){

        $colleges = College::all();

        return view('admin.course.create', compact('colleges'));
    }

    public function toggleStatus($id){
        $college = Course::findOrFail($id);
        
        // Toggle the status
        $college->status = ($college->status == 1) ? 2 : 1;
        $college->save();

        return redirect()->back()->with('success', 'Course status updated successfully.');
    }

    public function store(Request $request){
        $data = $request->validate([
            'course' => 'required|string',
            'abbr' => 'required|string',
            'college' => 'required|string',
            'description' => 'required|string',
            'duration' => 'required|string',
            'status' => 'required|string'
        ]);

        $newCourse = Course::create($data);

        return redirect(route('course.index'))->with('Success', 'Course Added Successfully');
    }

    public function edit(Course $course){

        $colleges = College::all();

        return view('admin.course.edit', compact('course', 'colleges'));
    }

    public function update(Request $request, Course $course){
        $data = $request->validate([
            'course' => 'required|string',
            'abbr' => 'required|string',
            'college' => 'required|string',
            'description' => 'required|string',
            'duration' => 'required|string',
            'status' => 'required|string'
        ]);

        $course->update($data);

        return redirect(route('course.index'))->with('Update', 'Course Updated Successfully');
    }

    public function destroy(Course $course){
        $course->delete();

        return redirect(route('course.index'))->with('Delete', 'Course Deleted Successfully');
    }
}
