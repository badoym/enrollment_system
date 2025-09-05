<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\SchoolYear;
use Illuminate\Support\Facades\DB;

class SubjectController extends Controller
{

    public function index() {
        $subject = Subject::join('teachers', 'subjects.teacher_id', '=', 'teachers.id')
            ->leftJoin('enroll_students', 'subjects.id', '=', 'enroll_students.subject_id')
            ->leftJoin('school_years', 'subjects.schoolyear', '=', 'school_years.id')
            ->where('school_years.status', 1)
            ->select(
                'subjects.*',
                'teachers.firstname',
                'teachers.middlename',
                'teachers.lastname',
                'school_years.schoolyear',
                'school_years.semester',
                DB::raw('COUNT(enroll_students.id) as enrolled_count')
            )
            ->groupBy(
                'subjects.id',
                'subjects.subject',
                'subjects.section',
                'subjects.day',
                'subjects.time',
                'subjects.schoolyear',
                'subjects.unit',
                'subjects.limit',
                'subjects.teacher_id',
                'subjects.status',
                'subjects.created_at',
                'subjects.updated_at',

                'teachers.firstname',
                'teachers.middlename',
                'teachers.lastname',

                'school_years.schoolyear',
                'school_years.semester',
            )
            ->orderBy('subjects.subject', 'asc')
            ->get();

        return view('admin.subject.index', ['subjects' => $subject]);
    }

    public function toggleStatus($id){
        $subject = Subject::findOrFail($id);
        
        $subject->status = ($subject->status == 1) ? 2 : 1;
        $subject->save();

        return redirect()->back()->with('success', 'Subject status updated successfully.');
    }

    public function create(){

        $teachers = Teacher::where('status', 1)
            ->get();
        $schoolyears = SchoolYear::where('status', 1)
            ->get();
        return view('admin.subject.create', compact('teachers', 'schoolyears'));
    }

    public function store(Request $request){
        $data = $request->validate([
            'subject' => 'required|string',
            'section' => 'required|string',
            'day' => 'required|string',
            'time' => 'required|string',
            'schoolyear' => 'required|string',
            'unit' => 'required|string',
            'limit' => 'required|string',
            'teacher_id' => 'required|string',
            'status' => 'required|string'

        ]);

        $newSubject = Subject::create($data);

        return redirect(route('subject.index'))->with('Success', 'Subject Added Successfully');
    }

    public function view(Subject $subject){
        
        $subject = Subject::join('teachers', 'subjects.teacher_id', '=', 'teachers.id')
            ->join('school_years', 'subjects.schoolyear', '=', 'school_years.id')
            ->select(
                'subjects.*', 
                'teachers.firstname', 
                'teachers.lastname', 
                'teachers.middlename', 
                'school_years.schoolyear',
                'school_years.semester'
            )
            ->where('subjects.id', $subject->id)
            ->first();

        
        $students = DB::table('enroll_students')
            ->join('student_infos', 'enroll_students.student_id', '=', 'student_infos.id')
            ->join('courses', 'student_infos.course_id', '=', 'courses.id')
            ->select(
                'student_infos.firstname',
                'student_infos.middlename',
                'student_infos.lastname',
                'student_infos.yearlevel',
                'courses.course as coursename', 
            )
            ->where('enroll_students.subject_id', $subject->id)
            ->get();

        return view('admin.subject.view', compact('subject', 'students'));
    }

    public function edit(Subject $subject){
        $schoolyears = SchoolYear::all();
        $teachers = Teacher::all();

        return view('admin.subject.edit', compact('subject', 'schoolyears', 'teachers'));
    }

    public function update(Request $request, Subject $subject){
        $data = $request->validate([
            'subject' => 'required|string',
            'section' => 'required|string',
            'day' => 'required|string',
            'time' => 'required|string',
            'schoolyear' => 'required|string',
            'unit' => 'required|string',
            'limit' => 'required|string',
            'teacher_id' => 'required|string'

        ]);

        $subject->update($data);

        return redirect(route('subject.index'))->with('Update', 'Subject Updated Successfully');

    }
}
