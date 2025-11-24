<?php
session_start();
if (!isset($_SESSION['tchuser'])) {
    header("Location: teacherLogin.php");
    exit();
}

require("connect.php");

if (isset($_POST['student_id'], $_POST['course_id'], $_POST['grade'])) {
    $student_id = intval($_POST['student_id']);
    $course_id = intval($_POST['course_id']);
    $grade = mysqli_real_escape_string($conn, $_POST['grade']);
    $teacherId = $_SESSION['tchuser']['id'];

    // تأكد أن المادة تابعة لهذا المعلم
    $checkCourseSql = "SELECT 1 FROM courses WHERE id = $course_id AND teacher_id = $teacherId";
    $courseCheckRes = mysqli_query($conn, $checkCourseSql);
    if (mysqli_num_rows($courseCheckRes) === 0) {
        header("Location: gradeEdit.php?student_id=$student_id&course_id=$course_id&invalid=1");
        exit();
    }

    $sql = "UPDATE grades SET grade = '$grade' WHERE students_id = $student_id AND course_id = $course_id";

    if (mysqli_query($conn, $sql)) {
        header("Location: gradeEdit.php?student_id=$student_id&course_id=$course_id&updated=1");
        exit();
    } else {
        header("Location: gradeEdit.php?student_id=$student_id&course_id=$course_id&error=1");
        exit();
    }
} else {
    $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
    $course_id = isset($_POST['course_id']) ? intval($_POST['course_id']) : 0;
    header("Location: gradeEdit.php?student_id=$student_id&course_id=$course_id&invalid=1");
    exit();
}
?>
