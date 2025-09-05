<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AcadLink System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/teacher/index.css') }}">

</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <div class="dropdown ms-auto">
                <a class="navbar-brand dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Welcome Mark Julius Badoy
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#">Settings</a></li>
                    <li>
                        <form method="POST" action="/logout">
                            @csrf
                            <button type="submit" class="dropdown-item">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main">
        <div class="sidebar">
            <img src="{{ asset('images/design-logo.png') }}" alt="LCC Logo" width="105" height="90" class="mt-3 mb-2 mx-auto d-block">
            <h4 class="text-center mt-1 mb-0">AcadLink</h4>
            <h6 class="text-center">Academic Link</h6>
            <br>
            <a href="{{route('dashboard.index')}}">Dashboard</a>

            <span class="nav-header">Master Data</span>
            <a href="{{route('college.index')}}" >College</a>
            <a href="{{route('course.index')}}">Course</a>
            <a href="{{route('teacher.index')}}">Teacher</a>

            <span class="nav-header">Academic Module</span>
            <a href="{{route('schoolyear.index')}}" >School Year & Semester</a>
            <a href="{{route('subject.index')}}" class="active">Subjects</a>
            <a href="">Students</a>

            <span class="nav-header">Reports</span>
            <a href="{{ route('student.index') }}">Students</a>
        </div>
        <div class="content">
            <div class="d-flex align-items-center gap-2">
                <h3 class="mb-0">Edit Subject </h3>|
                <p class="mb-0 fw-lighter">Edit Subject Information</p>
            </div>
            <hr>
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-end mb-3">
                        <a href="javascript:void(0);" onclick="printDiv('print-area')" class="btn btn-primary">Print</a>
                    </div>
                    <br>
                    <div id="print-area">
                        <div class="container-fluid mt-1">
                            <div class="row">
                                <div class="col-6 spacing-tight">
                                    <p><strong>Subject:</strong> {{ $subject->subject }}</p>
                                    <p><strong>Section:</strong> Section {{ $subject->section }}</p>
                                    <p><strong>Unit:</strong> {{ $subject->unit }}</p>
                                    <p><strong>Day:</strong> {{ $subject->day }}</p>
                                    <p><strong>Time:</strong> {{ $subject->time }}</p>
                                </div>
                                <div class="col-6 spacing-tight">
                                    <p><strong>School Year:</strong> {{ $subject->schoolyear }}</p>
                                    <p><strong>Semester:</strong> {{ $subject->semester }}</p>
                                    <p><strong>Room:</strong> TBA</p>
                                    <p><strong>Teacher:</strong> {{ $subject->firstname }} {{ $subject->middlename }}. {{ $subject->lastname }}</p>
                                </div>
                            </div>

                            <hr>

                            <h6>Student List</h6>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Student Name</th>
                                        <th>Course</th>
                                        <th>Year Level</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($students as $index => $student)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $student->lastname }}, {{ $student->firstname }} {{ $student->middlename }}</td>
                                            <td>{{ $student->coursename ?? 'N/A' }}</td>
                                            <td>
                                                @if($student->yearlevel == 1)
                                                    First Year
                                                @elseif($student->yearlevel == 2)
                                                    Second Year
                                                @elseif($student->yearlevel == 3)
                                                    Third Year
                                                @else
                                                    Fourth Year
                                                @endif
                                            </td>
                                            <td></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">No students enrolled in this subject.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function printDiv(divId) {
            const printContents = document.getElementById(divId).innerHTML;
            const originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            location.reload(); // refresh to restore JS/CSS functionality
        }
    </script>
</body>
</html>