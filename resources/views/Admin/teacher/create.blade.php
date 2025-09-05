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
            <a href="{{route('teacher.index')}}" class="active">Teacher</a>

            <span class="nav-header">Academic Module</span>
            <a href="{{route('schoolyear.index')}}">School Year & Semester</a>
            <a href="{{route('subject.index')}}">Subjects</a>
            <a href="{{ route('student.index') }}">Students</a>
        </div>
        <div class="content">
            <div class="d-flex align-items-center gap-2">
                <h3 class="mb-0">Add Teacher </h3>|
                <p class="mb-0 fw-lighter">Please fill-up all the fields</p>
            </div>
            <hr>
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-end mb-3">
                        <a href="{{route('teacher.index')}}" class="btn btn-primary">Go Back</a>
                    </div>
                    <br>
                    <form action="{{route('teacher.store')}}" method="post" class="row g-3">
                        @csrf
                        @method('post')
                        <div class="col-5">
                            <label for="inputAddress" class="form-label">Firstname</label>
                            <input type="text" name="firstname" class="form-control" id="inputAddress" placeholder="e.g. Juan">
                        </div>
                        <div class="col-5">
                            <label for="inputAddress" class="form-label">Lastname</label>
                            <input type="text" name="lastname" class="form-control" id="inputAddress" placeholder="e.g Dela Cruz">
                        </div>
                        <div class="col-2">
                            <label for="inputAddress" class="form-label">Middlename</label>
                            <input type="text" name="middlename" class="form-control" id="inputAddress" placeholder=".e.g. X">
                        </div>
                        <div class="col-md-6">
                            <label for="section" class="form-label">Gender</label>
                            <select name="gender" id="section" class="form-select">
                                <option selected disabled>Choose Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="inputAddress" class="form-label">Email Address</label>
                            <input type="text" name="emailaddress" class="form-control" id="inputAddress" placeholder=".e.g. juandelacruz@gmail.com">
                        </div>
                        <div class="col-6">
                            <label for="inputAddress" class="form-label">Contact No</label>
                            <input type="text" name="contactno" class="form-control" id="inputAddress" placeholder=".e.g. +639756427046">
                        </div>
                        <div class="col-md-6">
                            <label for="section" class="form-label">Position</label>
                            <select name="position" id="section" class="form-select">
                                <option selected disabled>Choose Position</option>
                                <option value="Part-Time">Part-Time</option>
                                <option value="Part-Time Full-Time">Part-Time Full-Time</option>
                                <option value="Instructor">Instructor</option>
                                <option value="Professor I">Professor I</option>
                                <option value="Professor II">Professor II</option>
                                <option value="Professor III">Professor III</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <input type="hidden" name="status" class="form-control" id="status" value="1">
                        </div>
                        <div class="col-12 d-flex justify-content-end mb-3">
                            <button type="submit" class="btn btn-primary">Add Teacher</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>