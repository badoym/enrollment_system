<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AcadLink System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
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
            <img src="{{ asset('images/design-logo.png') }}" alt="Logo" width="105" height="90" class="mt-3 mb-2 mx-auto d-block">
            <h4 class="text-center mt-1 mb-0">AcadLink</h4>
            <h6 class="text-center">Academic Link</h6>
            <br>
            <a href="{{route('dashboard.index')}}">Dashboard</a>
            
            <span class="nav-header">Master Data</span>
            <a href="{{route('college.index')}}" >College</a>
            <a href="{{route('course.index')}}">Course</a>
            <a href="{{route('teacher.index')}}">Teacher</a>

            <span class="nav-header">Academic Module</span>
            <a href="{{route('schoolyear.index')}}" class="active">School Year & Semester</a>
            <a href="{{route('subject.index')}}">Subjects</a>
            <a href="{{ route('student.index') }}">Students</a>

            <span class="nav-header">Reports</span>
            <a href="">Report</a>
        </div>
        <div class="content">
            <div class="d-flex align-items-center gap-2">
                <h3 class="mb-0">Update School Year & Semester Information</h3>|
                <p class="mb-0 fw-lighter">List of School Year and Semester</p>
            </div>
            <hr>
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-end mb-3">
                        <a href="{{route('schoolyear.index')}}" class="btn btn-primary">Go Back</a>
                    </div>
                    <br>
                    <form action="{{route('schoolyear.update', ['schoolyear'=>$school_year])}}" method="post" class="row g-3">
                        @csrf
                        @method('put')
                        <div class="col-6">
                            <label for="schoolyear" class="form-label">School Year</label>
                            <input type="text" name="schoolyear" class="form-control" id="schoolyear" value="{{$school_year->schoolyear}}">
                        </div>
                        <div class="col-md-6">
                            <label for="semester" class="form-label">Semester</label>
                            <select name="semester" id="semester" class="form-select">
                                <option disabled {{ $school_year->semester ? '' : 'selected' }}>Choose Status</option>
                                <option value="First Semester" {{ $school_year->semester == 'First Semester' ? 'selected' : '' }}>First Semester</option>
                                <option value="Second Semester" {{ $school_year->semester == 'Second Semester' ? 'selected' : '' }}>Second Semester</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <input type="hidden" name="status" class="form-control" id="status" value="1">
                        </div>
                        <div class="col-12 d-flex justify-content-end mb-3">
                            <button type="submit" class="btn btn-primary">Update SchoolYear</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>