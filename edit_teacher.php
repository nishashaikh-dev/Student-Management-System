
<?php
include 'db.php';

$error = "";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid teacher ID.");
}

$id = (int) $_GET['id'];

// Get teacher
$stmt = mysqli_prepare($con, "SELECT * FROM teachers WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$teacher = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$teacher) {
    die("Teacher not found.");
}

// Update teacher
if (isset($_POST['update_teacher'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $designation = trim($_POST['designation']);
    $subject = trim($_POST['subject']);
    $phone = trim($_POST['phone']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email.";
    } else {

        $photo = $teacher['photo'];

        if (isset($_FILES['photo']) &&
            $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
                $error = "Photo upload failed.";
            } else {

                $extension = strtolower(
                    pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION)
                );

                $allowed = ['jpg', 'jpeg', 'png', 'webp', 'jfif'];

                if (!in_array($extension, $allowed)) {
                    $error = "Only JPG, PNG and WEBP allowed.";
                } elseif ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
                    $error = "Photo must be under 5 MB.";
                } elseif (getimagesize($_FILES['photo']['tmp_name']) === false) {
                    $error = "Please select a valid image.";
                } else {

                    if (!is_dir("img/teachers")) {
                        mkdir("img/teachers", 0755, true);
                    }

                    $newPhoto = "img/teachers/" .
                        uniqid("teacher_") . "." . $extension;

                    if (move_uploaded_file(
                        $_FILES['photo']['tmp_name'], $newPhoto
                    )) {
                        $photo = $newPhoto;
                    } else {
                        $error = "Photo upload failed.";
                    }
                }
            }
        }

        if ($error === "") {

            $query = "UPDATE teachers SET
                name=?, email=?, designation=?,
                subject=?, phone=?, photo=?
                WHERE id=?";

            $stmt = mysqli_prepare($con, $query);

            mysqli_stmt_bind_param(
                $stmt,
                "ssssssi",
                $name,
                $email,
                $designation,
                $subject,
                $phone,
                $photo,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: team.php?updated=1");
                exit;
            } else {
                $error = "Update failed. Email may already exist.";
            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Teacher</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card p-4">
        <h3 class="mb-4">Edit Teacher</h3>

        <?php if ($error !== "") { ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <label class="form-label">Teacher Name</label>
            <input type="text" name="name" class="form-control mb-3"
                value="<?= htmlspecialchars($teacher['name']) ?>" required>

            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control mb-3"
                value="<?= htmlspecialchars($teacher['email']) ?>" required>

            <label class="form-label">Designation</label>
            <input type="text" name="designation" class="form-control mb-3"
                value="<?= htmlspecialchars($teacher['designation']) ?>" required>

            <label class="form-label">Subject</label>
            <input type="text" name="subject" class="form-control mb-3"
                value="<?= htmlspecialchars($teacher['subject']) ?>">

            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control mb-3"
                value="<?= htmlspecialchars($teacher['phone']) ?>">

            <label class="form-label">Current Photo</label><br>
            <img src="<?= htmlspecialchars($teacher['photo']) ?>"
                width="100" height="100" style="object-fit:cover"
                class="mb-3"><br>

            <label class="form-label">Change Photo (Optional)</label>
            <input type="file" name="photo"
                class="form-control mb-3"
                accept=".jpg,.jpeg,.png,.webp">

            <button type="submit" name="update_teacher"
                class="btn btn-primary">Update Teacher</button>

            <a href="team.php" class="btn btn-secondary">Cancel</a>

        </form>
    </div>
</div>

</body>
</html>
