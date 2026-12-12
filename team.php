<?php
include 'db.php';

$success = "";
$error = "";

// Add Teacher
if (isset($_POST['save_teacher'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $designation = trim($_POST['designation']);
    $subject = trim($_POST['subject']);
    $phone = trim($_POST['phone']);

    $photo = "";

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }

    // Validate and upload photo
    if ($error === "") {

        if (!isset($_FILES['photo']) ||
            $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {

            $error = "Please select a teacher photo.";

        } else {

            $extension = strtolower(
                pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION)
            );

            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'jfif'];

            if (!in_array($extension, $allowed)) {
                $error = "Only JPG, JPEG, PNG, WEBP and JFIF images allowed.";

            } elseif ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
                $error = "Photo size must be less than 5 MB.";

            } elseif (getimagesize($_FILES['photo']['tmp_name']) === false) {
                $error = "Please select a valid image.";

            } else {

                $folder = __DIR__ . "/img/teachers/";

                if (!is_dir($folder)) {
                    mkdir($folder, 0755, true);
                }

                $filename = uniqid("teacher_") . "." . $extension;

                $destination = $folder . $filename;

                if (move_uploaded_file(
                    $_FILES['photo']['tmp_name'],
                    $destination
                )) {
                    $photo = "img/teachers/" . $filename;
                } else {
                    $error = "Photo upload failed. Check folder permissions.";
                }
            }
        }
    }

    // Insert only when all validations pass
    if ($error === "") {

        $query = "INSERT INTO teachers
        (name, email, designation, subject, phone, photo)
        VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($con, $query);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ssssss",
                $name,
                $email,
                $designation,
                $subject,
                $phone,
                $photo
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: team.php?success=1");
                exit;
            } else {
                $error = "Unable to add teacher. Email may already exist.";
            }

            mysqli_stmt_close($stmt);

        } else {
            $error = "Database query failed.";
        }
    }
}

// Success messages
if (isset($_GET['success'])) {
    $success = "Teacher added successfully!";
}

if (isset($_GET['deleted'])) {
    $success = "Teacher deleted successfully!";
}

if (isset($_GET['updated'])) {
    $success = "Teacher updated successfully!";
}

// Display Teachers
$query = "SELECT * FROM teachers ORDER BY id DESC";
$result = mysqli_query($con, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($con));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>StudentHub | Teachers</title>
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
                    class="nav-item nav-link">Students</a><a href="team.php" class="nav-item nav-link">Teachers</a><a
                    href="about.html" class="nav-item nav-link">About System</a><a href="testimonial.php"
                    class="nav-item nav-link">Reports</a><a href="contact.php" class="nav-item nav-link">Contact</a>
            </div><a href="courses.php" class="btn btn-primary py-2 px-lg-3 d-none d-lg-block">Add Student <i
                    class="fa fa-plus ms-2"></i></a>
        </div>
    </nav>
    <!-- Navbar End -->


    <!-- Header Start -->
    <div class="container-fluid bg-primary py-5 mb-5 page-header">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="display-3 text-white animated slideInDown">Teachers Management</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a class="text-white" href="index.php">Home</a></li>
                            <li class="breadcrumb-item"><a class="text-white" href="courses.php">Explore</a></li>
                            <li class="breadcrumb-item text-white active" aria-current="page">Team</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->


    <!-- Team Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Teachers</h6>
                <h1 class="mb-5">Teacher Directory</h1>
            </div>
            <div class="text-center mb-4">
    <button class="btn btn-primary py-2 px-4"
            data-bs-toggle="modal"
            data-bs-target="#addTeacherModal">
        Add Teacher
    </button>
</div>

<?php if ($success != "") { ?>
    <div class="alert alert-success text-center">
        <?= htmlspecialchars($success) ?>
    </div>
<?php } ?>

<?php if ($error != "") { ?>
    <div class="alert alert-danger text-center">
        <?= htmlspecialchars($error) ?>
    </div>
<?php } ?>

<div class="modal fade" id="addTeacherModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add New Teacher</h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form method="POST" action="team.php"
                      enctype="multipart/form-data">

                    <input type="text" name="name"
                           class="form-control mb-3"
                           placeholder="Teacher Name" required>

                    <input type="email" name="email"
                           class="form-control mb-3"
                           placeholder="Email Address" required>

                    <input type="text" name="designation"
                           class="form-control mb-3"
                           placeholder="Designation" required>

                    <input type="text" name="subject"
                           class="form-control mb-3"
                           placeholder="Subject">

                    <input type="text" name="phone"
                           class="form-control mb-3"
                           placeholder="Phone Number">

                    <label class="form-label">Teacher Photo</label>
                    <input type="file" name="photo"
                           class="form-control mb-3"
                           accept=".jpg,.jpeg,.png,.webp,.jfif" required>

                    <button type="submit" name="save_teacher"
                            class="btn btn-primary w-100">
                        Save Teacher
                    </button>

                </form>
            </div>

        </div>
    </div>
</div>

            <div class="row g-4">

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <div class="col-lg-3 col-md-6 wow fadeInUp">

            <div class="team-item bg-light">

                <div class="overflow-hidden">
                    <img class="img-fluid"
                        src="<?= htmlspecialchars($row['photo']) ?>"
                        alt="Teacher"
                        style="width:100%; height:250px; object-fit:cover;">
                </div>

                <div class="text-center p-4">

                    <h5 class="mb-0">
                        <?= htmlspecialchars($row['name']) ?>
                    </h5>

                    <small>
                        <?= htmlspecialchars($row['designation']) ?>
                    </small>

                    <p class="mt-2">
                        <?= htmlspecialchars($row['subject'] ?? '') ?>
                    </p>

                    <p>
                        <?= htmlspecialchars($row['email']) ?>
                    </p>

                    <a href="edit_teacher.php?id=<?= (int)$row['id'] ?>"
                        class="btn btn-sm btn-warning">
                        Edit
                    </a>

                    <form action="delete_teacher.php" method="POST"
                        class="d-inline"
                        onsubmit="return confirm('Delete this teacher?');">

                        <input type="hidden" name="id"
                            value="<?= (int)$row['id'] ?>">

                        <button type="submit"
                            class="btn btn-sm btn-danger">
                            Delete
                        </button>

                    </form>

                </div>
            </div>

        </div>

    <?php } ?>

    <?php if (mysqli_num_rows($result) == 0) { ?>
        <div class="col-12 text-center">
            <p>No teachers added yet.</p>
        </div>
    <?php } ?>

</div>
        </div>
    </div>
    <!-- Team End -->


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
                    <a class="btn btn-link" href="team.php">Team</a>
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