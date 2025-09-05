<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentInfo;
use App\Models\EnrollStudent;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index(){
        
        $students = EnrollStudent::join('student_infos', 'enroll_students.student_id', '=', 'student_infos.id')
            ->join('school_years', 'enroll_students.school_year_id', '=', 'school_years.id')
            ->join('courses', 'student_infos.course_id', '=', 'courses.id')
            ->select(
                'student_infos.id',
                'student_infos.firstname',
                'student_infos.middlename',
                'student_infos.lastname',
                'courses.course as course_name',
                'student_infos.yearlevel',
                'student_infos.status',
                \DB::raw('COUNT(enroll_students.subject_id) as total_subjects')
            )
            ->groupBy(
                'student_infos.id',
                'student_infos.firstname',
                'student_infos.middlename',
                'student_infos.lastname',
                'courses.course',
                'student_infos.yearlevel',
                'student_infos.status'
            )
            ->where('school_years.status', 1)
            ->get();
        return view('admin.student.index', compact('students'));
    }

    public function view(StudentInfo $student){

        $enrollStudents = EnrollStudent::join('subjects', 'enroll_students.subject_id', '=', 'subjects.id')
            ->join('school_years', 'enroll_students.school_year_id', '=', 'school_years.id')
            ->join('teachers', 'subjects.teacher_id', '=', 'teachers.id')
            ->where('student_id', $student->id)
            ->get();
        
        return view('admin.student.view', compact('student', 'enrollStudents'));
    }

    public function edit(StudentInfo $student){
        
        return view('admin.student.edit');
    }
}
