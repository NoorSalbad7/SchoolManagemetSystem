<?php
session_start();

if (!isset($_SESSION['tchuser'])) {
    header("Location: teacherLogin.php");
    exit();
}

require("connect.php");

$teacherId = $_SESSION['tchuser']['id'];

if (isset($_GET['student_id'], $_GET['course_id'])) {
    $student_id = intval($_GET['student_id']);
    $course_id  = intval($_GET['course_id']);

    // تحقق أن المساق يخص المعلم الحالي
    $checkSQL = "SELECT 1 FROM courses WHERE id = $course_id AND teacher_id = $teacherId";
    $checkResult = mysqli_query($conn, $checkSQL);

    if (mysqli_num_rows($checkResult) > 0) {
        // حذف العلامة
        $sql = "DELETE FROM grades WHERE students_id = $student_id AND course_id = $course_id";

        if (mysqli_query($conn, $sql)) {
            header("Location: viewGrades.php?deleted=1");
            exit();
        } else {
            header("Location: viewGrades.php?error=1");
            exit();
        }
    } else {
        // إذا المساق لا يخص المعلم الحالي
        header("Location: viewGrades.php?invalid=1");
        exit();
    }
} else {
    header("Location: viewGrades.php?invalid=1");
    exit();
}
