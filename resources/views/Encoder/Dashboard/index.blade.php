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

    <link rel="stylesheet" href="{{ asset('css/student/index.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<style>
    .content {
        margin-left: 250px;
        padding: 90px 20px 20px 20px;
    }
    .icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .bg-purple {
        background-color: #c5a3f5;
    }
    .card-shadow {
        box-shadow: 0 4px 12px rgba(110, 110, 110, 0.2); /* darker and deeper */
    }
</style>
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
            <a href="{{route('dashboard.index')}}" class="d-block active">Dashboard</a>
            <a href="{{route('subject.index')}}">Subject</a>
            <a href="{{route('student.index')}}" >Student</a>
            <div class="ms-4 d-block">
                <a href="{{route('student.create')}}" >+ New Student</a>
                <a href="" class="d-block">+ Old Student</a>
            </div>
            <a href="">Print Loadslip</a>
        </div>
        <div class="content">
                        <div class="d-flex align-items-center gap-2">
                <h3 class="mb-0">DASHBOARD </h3>|
                <p class="mb-0 fw-lighter">Summary of All Data</p>
            </div>
            <br>          
            <div class="row g-3">
                <!-- Total Students -->
                <div class="col-md">
                    <div class="card card-shadow p-3 border-0 rounded-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-purple text-white me-3">
                                <i class="bi bi-person-lines-fill"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">10</h5>
                                <small class="text-muted">Total Students</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Personnel -->
                <div class="col-md">
                    <div class="card card-shadow p-3 border-0 rounded-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-info text-white me-3">
                                <i class="bi bi-person-badge-fill"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">10</h5>
                                <small class="text-muted">Personnel</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Department -->
                <div class="col-md">
                    <div class="card card-shadow p-3 border-0 rounded-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-warning text-white me-3">
                                <i class="bi bi-diagram-3-fill"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">10</h5>
                                <small class="text-muted">Department</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- College -->
                <div class="col-md">
                    <div class="card card-shadow p-3 border-0 rounded-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-danger text-white me-3">
                                <i class="bi bi-building"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold"></h5>
                                <small class="text-muted">College</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Course -->
                <div class="col-md">
                    <div class="card card-shadow p-3 border-0 rounded-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-success text-white me-3">
                                <i class="bi bi-journal-bookmark-fill"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">10</h5>
                                <small class="text-muted">Course</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <div class="card shadow-sm">
                <div class="card-body">
                    <br>
                    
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