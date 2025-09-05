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
            <a href="{{route('schoolyear.index')}}" >School Year & Semester</a>
            <a href="{{route('subject.index')}}" class="active">Subjects</a>
            <a href="{{ route('student.index') }}">Students</a>

            <span class="nav-header">Reports</span>
            <a href="">Report</a>
        </div>
        <div class="content">
            <div class="d-flex align-items-center gap-2">
                <h3 class="mb-0">Update Subject Information</h3>|
                <p class="mb-0 fw-lighter">Please fill-up all the fields</p>
            </div>
            <hr>
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-end mb-3">
                        <a href="{{route('subject.index')}}" class="btn btn-primary">Go Back</a>
                    </div>
                    <br>
                    <form action="{{route('subject.update', ['subject'=>$subject])}}" method="post" class="row g-3">
                        @csrf
                        @method('put')
                        <div class="col-6">
                            <label for="inputAddress" class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control" id="inputAddress" value="{{$subject->subject}}">
                        </div>
                        <div class="col-md-6">
                            <label for="section" class="form-label">Section</label>
                            <select name="section" id="section" class="form-select">
                                <option disabled {{ $subject->section ? '' : 'selected' }}>Choose Section</option>
                                <option value=" A" {{ $subject->section == 'SECTION A' ? 'selected' : '' }}>SECTION A</option>
                                <option value=" B" {{ $subject->section == 'SECTION B' ? 'selected' : '' }}>SECTION B</option>
                                <option value=" C" {{ $subject->section == 'SECTION C' ? 'selected' : '' }}>SECTION C</option>
                                <option value=" C" {{ $subject->section == 'SECTION D' ? 'selected' : '' }}>SECTION D</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="section" class="form-label">Day</label>
                            <select name="day" id="day" class="form-select">
                                <option disabled {{ $subject->day ? '' : 'selected' }}>Choose Day</option>
                                <option value="TTH" {{ $subject->day == 'TTH' ? 'selected' : '' }}>TTH</option>
                                <option value="MWF" {{ $subject->day == 'MWF' ? 'selected' : '' }} >MWF</option>
                                <option value="DAILY" {{ $subject->day == 'DAILY' ? 'selected' : '' }} >DAILY</option>
                                <option value="SATURDAY" {{ $subject->day == 'SATURDAY' ? 'selected' : '' }} >SATURDAY</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="inputState" class="form-label">Time</label>
                            <select id="inputState" name="time" class="form-select">
                                <option disabled {{ $subject->time ? '' : 'selected' }}>Choose Time...</option>
                                <option value="7:00 - 8:00 AM" {{ $subject->time == '07:00 - 08:00 AM' ? 'selected' : '' }} >07:00 - 08:00 AM</option>
                                <option value="08:00 - 09:00 AM" {{ $subject->time == '08:00 - 09:00 AM' ? 'selected' : '' }} >08:00 - 09:00 AM</option>
                                <option value="09:00 - 10:00 AM" {{ $subject->time == '09:00 - 10:00 AM' ? 'selected' : '' }} >09:00 - 10:00 AM</option>
                                <option value="10:00 - 11:00 AM" {{ $subject->time == '10:00 - 11:00 AM' ? 'selected' : '' }}>10:00 - 11:00 AM</option>
                                <option value="11:00 - 12:00 AM" {{ $subject->time == '11:00 - 12:00 AM' ? 'selected' : '' }}>11:00 - 12:00 AM</option>
                                <option value="01:00 - 02:00 PM" {{ $subject->time == '01:00 - 02:00 PM' ? 'selected' : '' }}>01:00 - 02:00 PM</option>
                                <option value="02:00 - 03:00 PM" {{ $subject->time == '02:00 - 03:00 PM' ? 'selected' : '' }}>02:00 - 03:00 PM</option>
                                <option value="03:00 - 04:00 PM" {{ $subject->time == '03:00 - 04:00 PM' ? 'selected' : '' }}>03:00 - 04:00 PM</option>
                                <option value="04:00 - 05:00 PM" {{ $subject->time == '04:00 - 05:00 PM' ? 'selected' : '' }}>04:00 - 05:00 PM</option>
                            </select >
                        </div>
                        <div class="col-md-6">
                            <label for="schoolyear" class="form-label">School Year</label>
                            <select id="schoolyear" name="schoolyear" class="form-select">
                                <option selected>Choose School Year...</option>
                                @foreach($schoolyears as $schoolyear)
                                    <option value="{{ $schoolyear->id }}"
                                        {{ old('schoolyear', $subject->schoolyear) == $schoolyear->id ? 'selected' : '' }}>
                                        {{ $schoolyear->schoolyear }} {{ $schoolyear->semester }}
                                    </option>
                                @endforeach
                            </select >
                        </div>
                        <div class="col-3">
                            <label for="unit" class="form-label">Unit</label>
                            <input type="text" name="unit" class="form-control" id="unit"  value="{{$subject->unit}}">
                        </div>
                        <div class="col-3">
                            <label for="limit" class="form-label">Limit</label>
                            <input type="text" name="limit" class="form-control" id="limit"  value="{{$subject->limit}}">
                        </div>
                        <div class="col-md-12">
                            <label for="inputState" class="form-label">Teacher</label>
                            <select id="inputState" name="teacher_id" class="form-select">
                                <option selected>Choose Teacher...</option>
                                    @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}"
                                        {{ old('teacher_id', $subject->teacher_id) == $teacher->id ? 'selected' : ''}} >
                                        {{$teacher->firstname}}
                                    </option>
                                @endforeach
                            </select >
                        </div>
                        <div class="col-3">
                            <input type="hidden" name="status" class="form-control" id="limit" value="2">
                        </div>
                        <div class="col-12 d-flex justify-content-end mb-3">
                            <button type="submit" class="btn btn-primary">Update Subject</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>