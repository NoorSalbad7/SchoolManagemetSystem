<?php
session_start();
if (!isset($_SESSION['adminuser'])) {
    header("Location: adminLogin.php");
    exit();
}

require("connect.php");

if (isset($_POST['id'], $_POST['selectedCourse'], $_POST['selectedTeacher'])) {
    $id = intval($_POST['id']);
    $courseName = mysqli_real_escape_string($conn, $_POST['selectedCourse']);
    $teacherId = intval($_POST['selectedTeacher']);

    $sql = "UPDATE courses SET name = '$courseName', teacher_id = $teacherId WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        header("Location: editCourse.php?id=$id&updated=1");
        exit();
    } else {
        header("Location: editCourse.php?id=$id&error=1");
        exit();
    }
} else {
    // لو ما وصلتنا البيانات المطلوبة نرجع مع invalid
    $redirectId = isset($_POST['id']) ? intval($_POST['id']) : 0;
    header("Location: editCourse.php?id=$redirectId&invalid=1");
    exit();
}
?>
