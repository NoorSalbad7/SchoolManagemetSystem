<?php
session_start();

if (!isset($_SESSION['tchuser'])) {
    header("Location: teacherLogin.php");
    exit();
}

require("connect.php");

// التحقق من وصول البيانات المطلوبة
if (isset($_POST['selectedGrade'], $_POST['selectedStd'], $_POST['selectedCrs'])) {
    $gradeInput   = floatval($_POST['selectedGrade']);
    $studentName  = mysqli_real_escape_string($conn, $_POST['selectedStd']);
    $courseName   = mysqli_real_escape_string($conn, $_POST['selectedCrs']);

    // جلب معرف المادة
    $sqlCourse = "SELECT id FROM courses WHERE name = '$courseName'";
    $resCourse = mysqli_query($conn, $sqlCourse);
    $courseRow = mysqli_fetch_assoc($resCourse);
    $courseId  = $courseRow['id'] ?? 0;

    // جلب معرف الطالب
    $sqlStudent = "SELECT id FROM students WHERE name = '$studentName'";
    $resStudent = mysqli_query($conn, $sqlStudent);
    $studentRow = mysqli_fetch_assoc($resStudent);
    $studentId  = $studentRow['id'] ?? 0;

    // التأكد من أن كلا المعرفين تم العثور عليهما
    if ($courseId > 0 && $studentId > 0) {
        $sqlUpdate = "UPDATE grades 
                      SET grade = '$gradeInput' 
                      WHERE course_id = $courseId 
                      AND students_id = $studentId";

        $update = mysqli_query($conn, $sqlUpdate);

        if ($update) {
            header("Location: addGrade.php?correct=auth");
            exit();
        } else {
            header("Location: addGrade.php?error=auth");
            exit();
        }
    } else {
        header("Location: addGrade.php?error=not_found");
        exit();
    }

} else {
    header("Location: addGrade.php?error=invalid");
    exit();
}
?>
