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

    
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('css/teacher/index.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <div class="dropdown ms-auto">
                <a class="navbar-brand dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                     Welcome! {{ Auth::user()->name }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <x-dropdown-link :href="route('profile.edit')">
                           {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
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
            <a href="">Dashboard</a>

            <span class="nav-header">Enroll Student</span>
            <a href="" class="active">New Student</a>
            <a href="">Continuing Student</a>

            <span class="nav-header">Print LoadSlip</span>
            <a href="">LoadSlip</a>
        </div>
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
        <div class="content">
            <div class="d-flex align-items-center gap-2">
                <h3 class="mb-0">Add New Student </h3>|
                <p class="mb-0 fw-lighter">Please fill up all fields</p>
            </div>
            <hr>
            <div class="card shadow-sm">
                <div class="card-body">
                    <br>
                    <form action="" method="POST">
                        @csrf

                        <!-- Student Info Inputs -->
                        <div class="row">
                            <div class="col-md-5 mb-3">
                                <label>First Name</label>
                                <input type="text" name="firstname" class="form-control" required>
                            </div>
                            <div class="col-md-5 mb-3">
                                <label>Last Name</label>
                                <input type="text" name="lastname" class="form-control" required>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label>Middle Name</label>
                                <input type="text" name="middlename" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Course</label>
                                <select name="course_id" class="form-select" required>
                                    <option disabled selected>Select Course</option>
                                    @foreach ($courses as $course)
                                        <option value="{{ $course->id }}">{{ $course->course }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>Year Level</label>
                                <input type="text" name="yearlevel" class="form-control" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>Status</label>
                                <select id="inputState" name="status" class="form-select">
                                    <option selected>Choose Status...</option>
                                    <option value="New">New</option>
                                    <option value="Regular">Regular</option>
                                    <option value="Irregular">Irregular</option>
                                    <option value="Transferee">Transferee</option>
                                    <option value="Returnee">Returnee</option>
                                </select >
                            </div>
                        </div>
                        <hr>
                        <br>
                        <!-- Subject Selector -->
                        <div class="row">
                            <div class="col-md-6 mb-3 mx-auto">
                                <select id="section" class="form-select" style="font-family: monospace;">
                                    <option selected disabled>Search for Subject</option>
                                    @foreach($subjects as $subject)
                                        <option 
                                            value="{{ $subject->id }}"
                                            data-subject="{{ $subject->subject }}"
                                            data-section="{{ $subject->section ?? 'A' }}"
                                            data-unit="{{ $subject->unit }}"
                                            data-day="{{ $subject->day }}"
                                            data-time="{{ $subject->time }}"
                                            data-room="TBA"
                                            data-teacher="{{ $subject->firstname ?? 'N/A' }} {{ $subject->middlename ?? 'N/A' }}. {{ $subject->lastname ?? 'N/A' }}"
                                            @if($subject->status != 1) 
                                            disabled @endif
                                        >
                                            {{ $subject->subject }} - SECTION {{ $subject->section }}  &nbsp; &nbsp; &nbsp;|  ({{ $subject->day }} - {{ $subject->time }} ) | 
                                            @if( $subject->status == 1)
                                                Open
                                            @else
                                                Close
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Subject Table -->
                        <table class="table table-hover" id="subject-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Subject</th>
                                    <th>Section</th>
                                    <th>Unit</th>
                                    <th>Day</th>
                                    <th>Time</th>
                                    <th>Room</th>
                                    <th>Teacher</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Dynamic rows will be added here -->
                            </tbody>
                        </table>

                        <!-- Enroll Button -->
                        <div class="col-12 d-flex justify-content-end mb-3">
                            <button type="submit" class="btn btn-primary">Enroll Student</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function () {
        $('.select2').select2({
            placeholder: "Search for Subject",
            allowClear: true,
            width: '100%'
        });
    });
</script>
<script>
    document.getElementById('section').addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        const subject = selected.getAttribute('data-subject');
        const section = selected.getAttribute('data-section');
        const unit = selected.getAttribute('data-unit');
        const day = selected.getAttribute('data-day');
        const time = selected.getAttribute('data-time');
        const room = selected.getAttribute('data-room');
        const teacher = selected.getAttribute('data-teacher');
        const subjectId = selected.value;

        // Prevent duplicate
        if (document.querySelector(`input[value="${subjectId}"]`)) {
            alert("Subject already added.");
            return;
        }

        const tbody = document.querySelector('#subject-table tbody');
        const rowCount = tbody.rows.length + 1;
        const row = `
            <tr>
                <td>${rowCount}</td>
                <td>${subject}</td>
                <td>${section}</td>
                <td>${unit}</td>
                <td>${day}</td>
                <td>${time}</td>
                <td>${room}</td>
                <td>${teacher}</td>
                <td><button type="button" class="btn btn-danger btn-sm remove-subject">Remove</button></td>
            </tr>
            <input type="hidden" name="subject_ids[]" value="${subjectId}">
        `;
        tbody.insertAdjacentHTML('beforeend', row);
    });

    // Remove subject row + hidden input
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-subject')) {
            const row = e.target.closest('tr');
            const index = Array.from(row.parentNode.children).indexOf(row);
            row.remove();

            const inputs = document.getElementsByName('subject_ids[]');
            if (inputs[index]) {
                inputs[index].remove();
            }
        }
    });
</script>
</html>