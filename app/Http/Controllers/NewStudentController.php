<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Subject;
use App\Models\StudentInfo;
use App\Models\EnrollStudent;
use App\Models\SchoolYear;
use Illuminate\Support\Facades\DB;

class NewStudentController extends Controller
{
    public function indexs(){

        $student = StudentInfo::join('courses', 'student_infos.course_id', '=', 'courses.id')
            ->leftJoin('enroll_students', 'student_infos.id', '=', 'enroll_students.student_id')
            ->select(
                'student_infos.*',
                'courses.course',
                DB::raw('COUNT(enroll_students.id) as total_subjects')
            )
            ->groupBy(
                'student_infos.id', 
                'courses.course', 
                'student_infos.firstname', 
                'student_infos.lastname', 
                'student_infos.middlename', 
                'student_infos.course_id', 
                'student_infos.yearlevel', 
                'student_infos.status', 
                'student_infos.created_at', 
                'student_infos.updated_at'
                )
            ->orderBy('student_infos.lastname', 'asc')
            ->get();

        return view('encoder.student.index', ['students' => $student]);
    }

    public function index(){

        $courses = Course::all();
        $schoolyears = SchoolYear::where('status', 1)->get();
        $subjects = Subject::join('teachers', 'subjects.teacher_id', '=', 'teachers.id')
            ->select('subjects.*', 'teachers.firstname', 'teachers.lastname', 'teachers.middlename')
            ->get();

        return view('encoder.newstudent.index', compact('courses', 'subjects', 'schoolyears'));
    }

    public function store(Request $request)
    {
        $studentdata = $request->validate([
            'firstname' => 'required|string',
            'middlename' => 'required|string',
            'lastname' => 'required|string',
            'course_id' => 'required|string',
            'yearlevel' => 'required|string',
            'status' => 'required|string',
        ]);

        $subjectIds = $request->input('subject_ids');

        if (empty($subjectIds)) {
            return back()->with('error', 'Please select at least one subject.');
        }

        $newstudent = StudentInfo::create($studentdata);

        $activeSY = SchoolYear::where('status', 1)->first();

        foreach ($subjectIds as $subjectId) {
            EnrollStudent::create([
                'student_id' => $newstudent->id,
                'subject_id' => $subjectId,
                'school_year_id' => $activeSY->id,
            ]);
        }

        return redirect(route('students.index'))->with('success', 'Student Enrolled Successfully');
    }

}
