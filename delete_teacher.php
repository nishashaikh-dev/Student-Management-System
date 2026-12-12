
<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {

    $id = (int) $_POST['id'];

    $stmt = mysqli_prepare($con, "DELETE FROM teachers WHERE id = ?");

    if (!$stmt) {
        die("Prepare Error: " . mysqli_error($con));
    }

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: team.php?deleted=1");
        exit;
    } else {
        die("Delete Error: " . mysqli_stmt_error($stmt));
    }

} else {
    header("Location: team.php");
    exit;
}
?>
