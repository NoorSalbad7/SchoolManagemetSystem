<?php
session_start();

if (!isset($_SESSION['adminuser'])) {
    header("Location: adminLogin.php");
    exit();
}

require("connect.php");

// التحقق من وصول البيانات المطلوبة
if (isset($_POST['stdID'], $_POST['stdName'], $_POST['stdEmail'], $_POST['stdPass'])) {
    $id       = intval($_POST['stdID']);
    $name     = mysqli_real_escape_string($conn, $_POST['stdName']);
    $email    = mysqli_real_escape_string($conn, $_POST['stdEmail']);
    $password = mysqli_real_escape_string($conn, $_POST['stdPass']);

    $sql = "INSERT INTO students (id, name, email, password) 
            VALUES ($id, '$name', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        header("Location: studentsForm.php?add=1");
        exit();
    } else {
        header("Location: studentsForm.php?error=1");
        exit();
    }
} else {
    header("Location: studentsForm.php?invalid=1");
    exit();
}
?>
