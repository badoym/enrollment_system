<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Teacher;
use App\Models\College;
use App\Models\Course;
use App\Models\Subject;
use App\Models\SchoolYear;
use App\Models\EnrollStudent;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // For cards
        $collegeEnrolledCounts = EnrollStudent::join('student_infos', 'enroll_students.student_id', '=', 'student_infos.id')
            ->join('courses', 'student_infos.course_id', '=', 'courses.id')
            ->join('school_years', 'enroll_students.school_year_id', '=', 'school_years.id')
            ->where('school_years.status', 1)
            ->select(
                'courses.college', 
                DB::raw('COUNT(DISTINCT enroll_students.student_id) as total_enrolled')
            )
            ->groupBy('courses.college')
            ->pluck('total_enrolled', 'courses.college');

        // For bar graph
        $courseEnrolledCounts = EnrollStudent::join('student_infos', 'enroll_students.student_id', '=', 'student_infos.id')
            ->join('school_years', 'enroll_students.school_year_id', '=', 'school_years.id')
            ->join('courses', 'student_infos.course_id', '=', 'courses.id')
            ->where('school_years.status', 1)
            ->select(
                'courses.college',
                'courses.abbr', 
                DB::raw('COUNT(DISTINCT enroll_students.student_id) as total_enrolled')
            )
            ->groupBy('courses.college', 'courses.abbr')
            ->orderBy('courses.abbr', 'asc')
            ->get();

        $labels = $courseEnrolledCounts->pluck('abbr'); // abbreviation names
        $data   = $courseEnrolledCounts->pluck('total_enrolled'); // enrolled counts

        return view('admin.dashboard.index', [
            'totalTeachers'         => Teacher::count(),
            'colleges'              => College::all(),
            'totalcolleges'         => College::count(),
            'totalCourses'          => Course::count(),
            'totalSubjects'         => Subject::join('school_years', 'subjects.schoolyear', '=', 'school_years.id')
                                        ->where('school_years.status', 1)
                                        ->count(),

            'totalEnrolled'         => EnrollStudent::join('school_years', 'enroll_students.school_year_id', '=', 'school_years.id')
                                        ->where('school_years.status', 1)
                                        ->distinct('enroll_students.student_id')
                                        ->count('enroll_students.student_id'),

            'collegeEnrolledCounts' => $collegeEnrolledCounts, // for cards
            'chartLabels'           => $labels, // for graph
            'chartData'             => $data,   // for graph
            'currentSchoolYear'     => SchoolYear::where('status', 1)->first()
        ]);
    }
}
