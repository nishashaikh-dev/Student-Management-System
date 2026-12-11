
<?php
include 'db.php';

if (isset($_POST['delete_student']) && isset($_POST['id'])) {

    $id = (int) $_POST['id'];

    if ($id > 0) {

        $query = "DELETE FROM addstudent WHERE id = ?";
        $stmt = mysqli_prepare($con, $query);

        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: courses.php?deleted=1");
            exit;
        }

        mysqli_stmt_close($stmt);
    }
}

header("Location: courses.php");
exit;
?>
