
<?php
include 'db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: courses.php");
    exit;
}

$id = (int) $_GET['id'];
$error = "";

// Get student record
$stmt = mysqli_prepare($con, "SELECT * FROM addstudent WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$student) {
    die("Student record not found.");
}

// Update student
if (isset($_POST['update_student'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $student_id = trim($_POST['student_id']);
    $class = trim($_POST['class']);
    $phone = trim($_POST['phone']);
    $admission_date = !empty($_POST['admission_date'])
        ? $_POST['admission_date'] : null;
    $status = $_POST['status'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {

        $query = "UPDATE addstudent
                  SET student_id=?, name=?, email=?, class=?,
                      phone=?, admission_date=?, status=?
                  WHERE id=?";

        $stmt = mysqli_prepare($con, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "sssssssi",
            $student_id,
            $name,
            $email,
            $class,
            $phone,
            $admission_date,
            $status,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: courses.php?updated=1");
            exit;
        } else {
            $error = "Unable to update student. Student ID may already exist.";
        }

        mysqli_stmt_close($stmt);
    }

    // Keep submitted values if validation/update fails
    $student = array_merge($student, $_POST);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student | StudentHub</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">
    <div class="card p-4 mx-auto" style="max-width:700px;">

        <h3 class="mb-4">Edit Student</h3>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control mb-3"
                value="<?= htmlspecialchars($student['name']) ?>" required>

            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control mb-3"
                value="<?= htmlspecialchars($student['email']) ?>" required>

            <label class="form-label">Student ID</label>
            <input type="text" name="student_id" class="form-control mb-3"
                value="<?= htmlspecialchars($student['student_id']) ?>" required>

            <label class="form-label">Class</label>
            <select name="class" class="form-select mb-3" required>
                <?php foreach (['Grade 9', 'Grade 10', 'Grade 11', 'Grade 12'] as $grade): ?>
                    <option value="<?= $grade ?>"
                        <?= $student['class'] === $grade ? 'selected' : '' ?>>
                        <?= $grade ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control mb-3"
                value="<?= htmlspecialchars($student['phone'] ?? '') ?>">

            <label class="form-label">Admission Date</label>
            <input type="date" name="admission_date" class="form-control mb-3"
                value="<?= htmlspecialchars($student['admission_date'] ?? '') ?>">

            <label class="form-label">Status</label>
            <select name="status" class="form-select mb-4">
                <option value="Active" <?= $student['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
                <option value="Inactive" <?= $student['status'] === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>

            <button type="submit" name="update_student" class="btn btn-primary">
                Update Student
            </button>

            <a href="courses.php" class="btn btn-secondary">Cancel</a>

        </form>
    </div>
</div>

</body>
</html>
