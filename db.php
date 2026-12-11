<?php

$con = mysqli_connect("localhost", "root", "", "studentmanagesystem");

if (!$con) {
    die("Connection Failed: " . mysqli_connect_error());
}

?>