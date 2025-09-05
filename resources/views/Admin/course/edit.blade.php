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
            <a href="{{route('course.index')}}" class="active">Course</a>
            <a href="{{route('teacher.index')}}">Teacher</a>

            <span class="nav-header">Academic Module</span>
            <a href="{{route('schoolyear.index')}}">School Year & Semester</a>
            <a href="{{route('subject.index')}}">Subjects</a>
            <a href="{{route('student.index')}}">Students</a>

            <span class="nav-header">Reports</span>
            <a href="">Report</a>
        </div>
        <div class="content">
            <div class="d-flex align-items-center gap-2">
                <h3 class="mb-0">Update Course Information</h3>|
                <p class="mb-0 fw-lighter">Please fill-up all the fields</p>
            </div>
            <hr>
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-end mb-3">
                        <a href="{{route('course.index')}}" class="btn btn-primary">Go Back</a>
                    </div>
                    <br>
                    <form action="{{route('course.update', ['course'=>$course])}}" method="post" class="row g-3">
                        @csrf
                        @method('put')
                        <div class="col-9">
                            <label for="inputAddress" class="form-label">Course</label>
                            <input type="text" name="course" class="form-control" id="inputAddress" value="{{$course->course}}">
                        </div>
                        <div class="col-3">
                            <label for="inputAddress" class="form-label">Abbrevation</label>
                            <input type="text" name="abbr" class="form-control" id="inputAddress" value="{{$course->abbr}}">
                        </div>
                        <div class="col-md-4">
                            <label for="section" class="form-label">College</label>
                            <select name="college" id="chairperson" class="form-select">
                                <option disabled {{ $course->college ? '' : 'selected' }}>Choose College</option>
                                @foreach($colleges as $college)
                                    <option value="{{ $college->id }}"
                                        {{ old('college', $course->college) == $college->id ? 'selected' : '' }}>
                                        {{ $college->collegename }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-4">
                            <label for="inputAddress" class="form-label">Description</label>
                            <input type="text" name="description" class="form-control" id="inputAddress" value="{{$course->description}}">
                        </div>
                        <div class="col-4">
                            <label for="inputAddress" class="form-label">Duration</label>
                            <input type="text" name="duration" class="form-control" id="inputAddress" value="{{$course->duration}}">
                        </div>
                        <div class="col-6">
                            <input type="hidden" name="status" class="form-control" id="inputAddress" value="{{$course->status}}">
                        </div>

                        <div class="col-12 d-flex justify-content-end mb-3">
                            <button type="submit" class="btn btn-primary">Update Course</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>