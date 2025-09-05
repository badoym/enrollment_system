<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Teacher;

class TeacherViewController extends Controller
{
    public function index(){
        $subject = Subject::join('teachers', 'subjects.teacher_id', '=', 'teachers.id')
            ->where('teachers.id', 1)
            ->select('subjects.*', 'teachers.firstname', 'teachers.middlename', 'teachers.lastname')
            ->get();

        return view('teacher.subject.index', ['subjects' => $subject]);
    }
}
