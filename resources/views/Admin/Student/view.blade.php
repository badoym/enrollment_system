<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AcadLink System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css"><!-- Para modal sa table -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script><!-- Load jQuery first -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script><!-- Load DataTables -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/teacher/index.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
            <a href="{{route('subject.index')}}" >Subjects</a>
            <a href="{{route('student.index')}}" class="active">Students</a>

            <span class="nav-header">Reports</span>
            <a href="" >Report</a>
        </div>
        <div class="content">
            <div class="d-flex align-items-center gap-2">
                <h3 class="mb-0">Students </h3>|
                <p class="mb-0 fw-lighter">List of Student</p>
            </div>
            <hr>
            <div class="card shadow-sm">
                <div class="card-body">
                    <br>
                    <div class="line"></div>
                    <table width="100%" style="margin-bottom:20px;">
                        <tr>
                            <td width="100%" align="center">
                                <img src="{{ asset('images/design-logo.png') }}" alt="Logo" width="80"><br>
                                <h2 style="margin:0; padding:0;">ACADLINK</h2>
                                <h5 style="margin:0; padding:0;">Academic Link</h5>
                                <br>
                            </td>
                        </tr>
                    </table>
                    <table width="100%">
                        <tr>
                            <td width="50%">
                                <table>
                                    <tr>
                                        <td width="150">Student Number:</td>
                                        <td><strong>{{ $student->id }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Name:</td>
                                        <td><strong>{{ $student->firstname }} {{ $student->lastname }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Course:</td>
                                        <td><strong>{{ $student->course_id }}</strong></td>
                                    </tr>
                                </table>
                            </td>
                            <td width="50%">
                                <table>
                                    <tr>
                                        <td width="150">Scholarship:</td>
                                        <td><strong>{{ $student->scholarship ?? 'N/A' }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Amount Paid:</td>
                                        <td><strong>{{ $student->amount_paid ?? 0 }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Year Level & Status:</td>
                                        <td><strong>{{ $student->yearlevel }} - {{ $student->status }}</strong></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                    <div class="line"></div>
                    <br>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Subject</th>
                                <th>Description</th>
                                <th>Sec</th>
                                <th>Day</th>
                                <th>Time</th>
                                <th>Room</th>
                                <th>Units</th>
                                <th>Teacher</th>
                            </tr>
                        </thead>
                        <tbody>
                           <tbody>
                                @foreach($enrollStudents as $index => $enrollStudent)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $enrollStudent->subject}}</td>
                                        <td>This is just an example of Descrition</td>
                                        <td>{{ $enrollStudent->section}}</td>
                                        <td>{{ $enrollStudent->day}}</td>
                                        <td>{{ $enrollStudent->time}}</td>
                                        <td>TBA</td>
                                        <td>{{ $enrollStudent->unit}}</td>
                                        <td>{{ $enrollStudent->firstname}} {{ $enrollStudent->middlename}}. {{ $enrollStudent->lastname}}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function () {
            $('#dataTable').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "pageLength": 10,
                "lengthMenu": [[10, 15, 20, 25, 50, 100], [10, 15, 20, 25, 50, 100]],
                "initComplete": function () {
                    // Add placeholder to the search input
                    var searchInput = $('#dataTable_filter input');
                    searchInput.attr('placeholder', 'Please search by ID No.');
                }
            });
        });
    </script>
</body>
</html>