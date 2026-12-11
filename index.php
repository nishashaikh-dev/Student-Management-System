<?php
include 'db.php';

// Total Students
$countQuery = "SELECT COUNT(*) AS total FROM addstudent";
$countResult = mysqli_query($con, $countQuery);
$countData = mysqli_fetch_assoc($countResult);
$totalStudents = $countData['total'];

// Recent 5 Students
$recentQuery = "SELECT * FROM addstudent ORDER BY id DESC LIMIT 5";
$recentResult = mysqli_query($con, $recentQuery);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>StudentHub | Dashboard</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="Manage student records, attendance, fees, teachers and academic reports in one place."
        name="description">

    <!-- Favicon -->

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="index.php" class="navbar-brand d-flex align-items-center px-4 px-lg-3">
            <h3 class="m-0 text-primary"><i class="fa fa-user-graduate me-2"></i>STUDENT<span
                    class="text-warning">HUB</span></h3>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse"
            data-bs-target="#navbarCollapse"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="index.php" class="nav-item nav-link">Dashboard</a><a href="courses.php"
                    class="nav-item nav-link">Students</a><a href="team.html" class="nav-item nav-link">Teachers</a><a
                    href="about.html" class="nav-item nav-link">About System</a><a href="testimonial.php"
                    class="nav-item nav-link">Reports</a><a href="contact.php" class="nav-item nav-link">Contact</a>
            </div><a href="courses.php" class="btn btn-primary py-2 px-lg-3 d-none d-lg-block">Add Student <i
                    class="fa fa-plus ms-2"></i></a>
        </div>
    </nav>
    <!-- Navbar End -->


    <div class="container-fluid page-header py-5 mb-4">
        <div class="container py-3">
            <div class="row align-items-center">
                <div class="col-lg-8"><span class="eyebrow">STUDENT MANAGEMENT SYSTEM</span>
                    <h1 class="display-4 text-white mt-2">Manage Students, Attendance & Fees In One Place</h1>
                    <p class="lead text-white mb-4">Add new students, track attendance, manage fees and view reports —
                        all from one simple dashboard. Designed for schools and colleges to save time and stay
                        organized.</p><a href="courses.php" class="btn btn-primary py-3 px-4 me-2">Add Student</a><a
                        href="testimonial.php" class="btn btn-light py-3 px-4">View Reports</a>
                </div>
                <div class="col-lg-4 text-center d-none d-lg-block"><i
                        class="fa fa-user-graduate dashboard-hero-icon"></i></div>
            </div>
        </div>
    </div>
    <div class="container-xxl py-3">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <div class="dashboard-eyebrow"><span class="eyebrow-dot"></span><span>Dashboard Overview</span>
                    </div>
                    <h2 class="mb-0">Dashboard Summary</h2>
                </div><span class="date-chip"><i class="far fa-calendar-alt me-2"></i>Academic Year 2026</span>
            </div>
            <div class="row g-4 mb-5">
                <div class="col-lg-3 col-sm-6">
                    <div class="stat-card">
                        <div class="stat-icon blue"><i class="fa fa-user-graduate"></i></div>
                        <div>
                            <p>Total Students</p>
                            <h2><?= number_format($totalStudents) ?></h2><small>+8.2% this term</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="stat-card">
                        <div class="stat-icon gold"><i class="fa fa-chalkboard-teacher"></i></div>
                        <div>
                            <p>Total Teachers</p>
                            <h2>64</h2><small>Across all departments</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="fa fa-calendar-check"></i></div>
                        <div>
                            <p>Attendance Today</p>
                            <h2>92%</h2><small>Good attendance rate</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="stat-card">
                        <div class="stat-icon purple"><i class="fa fa-wallet"></i></div>
                        <div>
                            <p>Fees Collected</p>
                            <h2>₨ 8.4M</h2><small>Current academic year</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="panel-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h4 class="mb-1">Recent Students</h4>
                                <p class="text-muted mb-0">Latest student registrations</p>
                            </div><a href="courses.php" class="text-primary fw-bold">View all <i
                                    class="fa fa-arrow-right ms-1"></i></a>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle dashboard-table">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Student ID</th>
                                        <th>Class</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                               <tbody>
    <?php if (mysqli_num_rows($recentResult) > 0) { ?>

        <?php while ($row = mysqli_fetch_assoc($recentResult)) { ?>

            <tr>
                <td>
                    <div class="student-cell">
                        <span><?= htmlspecialchars($row['name']) ?></span>
                    </div>
                </td>

                <td><?= htmlspecialchars($row['student_id']) ?></td>

                <td><?= htmlspecialchars($row['class']) ?></td>

                <td>
                    <span class="status-pill active-status">
                        <?= htmlspecialchars($row['status']) ?>
                    </span>
                </td>
            </tr>

        <?php } ?>

    <?php } else { ?>

        <tr>
            <td colspan="4" class="text-center">
                No students added yet.
            </td>
        </tr>

    <?php } ?>
</tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="panel-card h-100">
                        <h4 class="mb-1">Quick Actions</h4>
                        <p class="text-muted mb-3">Common administration tasks</p><a class="quick-action"
                            href="courses.php"><span class="quick-icon"><i
                                    class="fa fa-user-plus"></i></span><span><b>Add New Student</b><small>Create a
                                    student profile</small></span><i class="fa fa-chevron-right ms-auto"></i></a><a
                            class="quick-action" href="testimonial.php"><span class="quick-icon"><i
                                    class="fa fa-chart-bar"></i></span><span><b>View Reports</b><small>Review academic
                                    summaries</small></span><i class="fa fa-chevron-right ms-auto"></i></a><a
                            class="quick-action" href="team.html"><span class="quick-icon"><i
                                    class="fa fa-users"></i></span><span><b>Manage Teachers</b><small>View teacher
                                    directory</small></span><i class="fa fa-chevron-right ms-auto"></i></a><a
                            class="quick-action" href="contact.php"><span class="quick-icon"><i
                                    class="fa fa-headset"></i></span><span><b>Support</b><small>Contact system
                                    support</small></span><i class="fa fa-chevron-right ms-auto"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Quick Links</h4>
                    <a class="btn btn-link" href="about.html">About the System</a>
                    <a class="btn btn-link" href="contact.php">Contact Us</a>
                    <a class="btn btn-link" href="index.php">Dashboard</a>
                    <a class="btn btn-link" href="courses.php">Courses</a>
                    <a class="btn btn-link" href="team.html">Team</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Contact Us</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Administration Office</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+92 300 0000000</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>support@studenthub.com</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href="https://x.com/"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social" href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href="https://www.youtube.com/"><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-light btn-social" href="https://www.linkedin.com/"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Student Resources</h4>
                    <div class="row g-2 pt-2">
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/course-1.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/course-2.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/course-3.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/course-2.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/course-3.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/course-1.jpg" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Newsletter</h4>
                    <p>Student information and administration tools in one organized platform.</p>
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control border-0 w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                        <button type="button"
                            class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2"><a href="contact.php">SignUp</a></button>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="index.php">StudentHub</a>, All Right Reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="footer-menu">
                            <a href="index.php">Home</a>
                            <a href="testimonial.php">Reports</a>
                            <a href="contact.php">Contact</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>