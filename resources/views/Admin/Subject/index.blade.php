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
            <a href="{{route('subject.index')}}" class="active">Subjects</a>
            <a href="{{route('student.index')}}">Students</a>

            <span class="nav-header">Reports</span>
            <a href="{{ route('student.index') }}">Students</a>
        </div>
        <div class="content">
            <div class="d-flex align-items-center gap-2">
                <h3 class="mb-0">Subjects </h3>|
                <p class="mb-0 fw-lighter">List of Subject</p>
            </div>
            <hr>
            @if(session('Success'))
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        Swal.fire({
                            icon: 'success',
                            title: 'Congratulations!',
                            text: '{{ session("Success") }}',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#3085d6'
                        });
                    });
                </script>
            @endif
            @if(session('Update'))
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        Swal.fire({
                            icon: 'success',
                            title: 'Congratulations!',
                            text: '{{ session("Update") }}',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#3085d6'
                        });
                    });
                </script>
            @endif
            @if(session('Delete'))
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        Swal.fire({
                            icon: 'success',
                            title: 'Congratulations!',
                            text: '{{ session("Delete") }}',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#3085d6'
                        });
                    });
                </script>
            @endif
            @if(session('success'))
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        Swal.fire({
                            icon: 'success',
                            title: 'Congratulations!',
                            text: '{{ session("success") }}',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#3085d6'
                        });
                    });
                </script>
            @endif
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-end mb-3">
                        <a href="{{route('subject.create')}}" class="btn btn-primary">+ Subject</a>
                    </div>
                    <br>
                    <table id="dataTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Subject</th>
                                <th scope="col">Section</th>
                                <th scope="col">Day</th>
                                <th scope="col">Time</th>
                                <th scope="col">School Year</th>
                                <th scope="col">Semester</th>
                                <th scope="col">Unit</th>
                                <th scope="col">Limit</th>
                                <th scope="col">Teacher</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subjects as $index => $subject)
                            <tr>
                                <th scope="row">{{$index+1}}</th>
                                <td>{{$subject->subject}}</td>
                                <td>{{$subject->section}}</td>
                                <td>{{$subject->day}}</td>
                                <td>{{$subject->time}}</td>
                                <td>{{$subject->schoolyear}}</td>
                                <td>{{$subject->semester}}</td>
                                <td>{{$subject->unit}} Units</td>
                                <td>{{ $subject->enrolled_count }}/{{ $subject->limit }}</td>
                                <td>{{ $subject->firstname }} {{$subject->middlename}}. {{ $subject->lastname }}</td>
                                <td>
                                    <a href="{{ route('subject.toggleStatus', ['id' => $subject->id]) }}" 
                                        onclick="return confirm('Are you sure you want to change the status?')">
                                        @if($subject->status == 1)
                                            <span class="badge bg-success">Open</span>
                                        @else
                                            <span class="badge bg-secondary">Close</span>
                                        @endif
                                    </a>
                                </td>
                                <td>
                                    <a class="btn btn-primary btn-sm" href="{{route('subject.view', ['subject' => $subject])}}" role="button" title="Edit">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a class="btn btn-secondary btn-sm" href="{{route('subject.edit', ['subject' => $subject])}}" role="button" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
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
                "lengthMenu": [[10, 15, 20, 25, 50, 100], [10, 15, 20, 25, 50, 100]]
            });
        });
    </script>
</body>
</html>