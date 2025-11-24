<?php
session_start();

if (!isset($_SESSION['adminuser'])) {
    header("Location: adminLogin.php");
    exit();
}

require("connect.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // حذف الكورس بناءً على المعرف
    $sql = "DELETE FROM courses WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        header("Location: courses.php?deleted=1");
        exit();
    } else {
        header("Location: courses.php?error=1");
        exit();
    }
} else {
    header("Location: courses.php?invalid=1");
    exit();
}
?>

