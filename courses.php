<?php
include 'db.php';

$success = "";
$error = "";

// Save Student
if (isset($_POST['save_student'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $student_id = trim($_POST['student_id']);
    $class = trim($_POST['class']);
    $phone = trim($_POST['phone']);
    $admission_date = !empty($_POST['admission_date'])
        ? $_POST['admission_date'] : null;

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {

        $query = "INSERT INTO addstudent
        (student_id, name, email, class, phone, admission_date)
        VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($con, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssss",
            $student_id,
            $name,
            $email,
            $class,
            $phone,
            $admission_date
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: courses.php?success=1");
            exit;
        } else {
            $error = "Unable to save student. Student ID may already exist.";
        }

        mysqli_stmt_close($stmt);
    }
}

if (isset($_GET['success'])) {
    $success = "Student added successfully!";
}

// Success and error messages
if (isset($_GET['deleted'])) {
    $success = "Student deleted successfully!";
}

if (isset($_GET['updated'])) {
    $success = "Student updated successfully!";
}

// Display students
$query = "SELECT * FROM addstudent ORDER BY id DESC";
$result = mysqli_query($con, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($con));
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>StudentHub | Students</title>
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


    <!-- Students Page Header -->
    <div class="container-fluid bg-primary py-5 mb-5 page-header">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="display-3 text-white">Student Management</h1>
                    <p class="text-white mb-0">View, search and organize student records</p>
                </div>
            </div>
        </div>
    </div>
    <div class="container-xxl py-4">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h6 class="section-title text-start text-primary pe-3">STUDENT DIRECTORY</h6>
                    <?php if ($success): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>
                    <h2 class="mb-1">All Students</h2>
                    <p class="text-muted mb-0">Manage student profiles and enrollment details.</p>
                </div><button class="btn btn-primary px-4 py-3" data-bs-toggle="modal"
                    data-bs-target="#addStudentModal"><i class="fa fa-plus me-2"></i>Add New Student</button>
            </div>
            <div class="panel-card">
                <div class="row g-3 mb-3">
                    <div class="col-md-5"><input id="studentSearch" class="form-control"
                            placeholder="Search by name, ID or email..."></div>
                    <div class="col-md-3"><select class="form-select" id="classFilter">
                            <option value="">All Classes</option>
                            <option>Grade 9</option>
                            <option>Grade 10</option>
                            <option>Grade 11</option>
                            <option>Grade 12</option>
                        </select></div>
                    
                </div>
                <div class="table-responsive">
                    <table class="table align-middle dashboard-table" id="studentsTable">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Class</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= htmlspecialchars($row['student_id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['class']) ?></td>
            <td><?= htmlspecialchars($row['phone'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td>
                 
    <a href="edit.php?id=<?= $row['id'] ?>"
       class="btn btn-sm btn-warning">
        <i class="fa fa-edit"></i> Edit
    </a>

    <form action="delete.php" method="POST"
          style="display:inline;"
          onsubmit="return confirm('Are you sure you want to delete this student?');">

        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <button type="submit" name="delete_student"
                class="btn btn-sm btn-danger">
            <i class="fa fa-trash"></i> Delete
        </button>
    </form>
</td>
            
        </tr>
    <?php } ?>
</tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addStudentModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Student</h5><button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form class="row g-3" method="POST" action="">

    <div class="col-md-6">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control"
               placeholder="Enter student name" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control"
               placeholder="name@example.com" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Student ID</label>
        <input type="text" name="student_id" class="form-control"
               placeholder="STU-2026-006" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Class</label>
        <select name="class" class="form-select" required>
            <option value="">Select class</option>
            <option value="Grade 9">Grade 9</option>
            <option value="Grade 10">Grade 10</option>
            <option value="Grade 11">Grade 11</option>
            <option value="Grade 12">Grade 12</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control"
               placeholder="03XX-XXXXXXX">
    </div>

    <div class="col-md-6">
        <label class="form-label">Admission Date</label>
        <input type="date" name="admission_date" class="form-control">
    </div>

    <div class="col-12">
        <button type="submit" name="save_student" class="btn btn-primary">
            Save Student
        </button>
    </div>

</form>  
                </div>
                
            </div>
        </div>
    </div>
    <script>function filterStudents() {const q = document.getElementById('studentSearch').value.toLowerCase(); const c = document.getElementById('classFilter').value; document.querySelectorAll('#studentsTable tbody tr').forEach(r => {const text = r.innerText.toLowerCase(); r.style.display = (text.includes(q) && (!c || r.cells[3].innerText === c)) ? '' : 'none';});} document.getElementById('studentSearch').addEventListener('input', filterStudents); document.getElementById('classFilter').addEventListener('change', filterStudents);</script>
    
    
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