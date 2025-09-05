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

    <!-- Ibutang ni sa <head> para maka-load ang Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<style>

    .icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 10%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .bg-purple {
        background-color: #c5a3f5;
    }
    .card {
        box-shadow: rgba(17, 17, 26, 0.05) 0px 1px 0px, rgba(17, 17, 26, 0.1) 0px 0px 8px;
    }
</style>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <div class="dropdown ms-auto">
                <a class="navbar-brand dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Welcome!, {{ Auth::user()->name }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                    </li>
                    <li>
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
            <a href="" class="active">Dashboard</a>

            <span class="nav-header">Master Data</span>
            <a href="" >College</a>
            <a href="">Course</a>
            <a href="">Teacher</a>

            <span class="nav-header">Academic Module</span>
            <a href="">School Year & Semester</a>
            <a href="">Subjects</a>
            <a href="">Students</a>

            <span class="nav-header">Reports</span>
            <a href="">Report</a>
        </div>
        <div class="content">
            <div class="d-flex align-items-center gap-2">
                <h3 class="mb-0">DASHBOARD </h3>|
                <p class="mb-0 fw-lighter">Summary of All Data</p>
            </div>
            <br> 
            <div class="col-md g-3">
                <div class="card p-3 border-0 rounded-2">
                    <div class="d-flex align-items-center">
                        <div>
                            <h5 class="mb-0 fw-bold"> School Year: {{$currentSchoolYear->schoolyear}} - {{$currentSchoolYear->semester}}</h5>
                        </div>
                    </div>
                </div>
            </div>  
            <br>       
            <div class="row g-3">
                <!-- Total Students -->
                <div class="col-md">
                    <div class="card p-3 border-0 rounded-2">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-primary text-white me-3">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">{{$totalEnrolled}}</h5>
                                <small class="text-muted">Student Enrolled</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Colleges -->
                <div class="col-md">
                    <div class="card p-3 border-0 rounded-2">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-danger text-white me-3">
                                <i class="bi bi-building"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">{{$totalcolleges}}</h5>
                                <small class="text-muted">Colleges</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Courses -->
                <div class="col-md">
                    <div class="card p-3 border-0 rounded-2">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-warning text-white me-3">
                                <i class="bi bi-journal-bookmark-fill"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">{{ $totalCourses }}</h5>
                                <small class="text-muted">Courses</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Subjects -->
                <div class="col-md">
                    <div class="card p-3 border-0 rounded-2">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-info text-white me-3">
                                <i class="bi bi-book-fill"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">{{ $totalSubjects }}</h5>
                                <small class="text-muted">Subjects</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <div class="row g-3">
                @foreach($colleges as $college)
                <div class="col-md">
                <div class="card p-3 border-0">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-primary text-white me-3 d-flex align-items-center justify-content-center position-relative" style="width: 50px; height: 50px;">
                            <span class="fw-bold">
                                {{ $collegeEnrolledCounts[$college->id] ?? 0 }}
                            </span>
                        </div>
                        <div>
                            <small class="text-muted">
                                {{ $college->collegename }}
                            </small>
                        </div>
                    </div>
                </div>
                </div>
                @endforeach
            </div>
            <br>
            <div class="card shadow-sm">
                <div class="card-body">
                    <canvas id="myBarChart" style="min-height: 300px; height: 500px;"></canvas>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('myBarChart').getContext('2d');
    const myBarChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels), // gikan sa controller
            datasets: [{
                label: 'Total Enrolled Students',
                data: @json($chartData), // gikan sa controller
                backgroundColor: [
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(153, 102, 255, 0.7)',
                    'rgba(255, 159, 64, 0.7)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
</html>