<?php
session_start();

// التأكد من أن المسؤول مُسجّل دخوله
if (!isset($_SESSION['adminuser'])) {
    header("Location: adminLogin.php");
    exit();
}

require("connect.php");

// التحقق من وصول بيانات الكورس والمعلم
if (isset($_POST['selectedCourse'], $_POST['selectedTeacher'])) {
    $courseName  = mysqli_real_escape_string($conn, trim($_POST['selectedCourse']));
    $teacherName = mysqli_real_escape_string($conn, trim($_POST['selectedTeacher']));

    // جلب معرف المعلم بناءً على اسمه
    $sqlTeacher = "
        SELECT id
        FROM teachers
        WHERE name = '$teacherName'
        LIMIT 1
    ";
    $resTeacher = mysqli_query($conn, $sqlTeacher);

    if ($resTeacher && mysqli_num_rows($resTeacher) === 1) {
        $teacherRow = mysqli_fetch_assoc($resTeacher);
        $teacherId  = intval($teacherRow['id']);

        // إدخال الكورس
        $sqlInsert = "
            INSERT INTO courses (name, teacher_id)
            VALUES ('$courseName', $teacherId)
        ";

        if (mysqli_query($conn, $sqlInsert)) {
            // نجاح الإضافة
            header("Location: coursesForm.php?add=1");
            exit();
        } else {
            // خطأ في تنفيذ استعلام الإضافة
            header("Location: coursesForm.php?error=1");
            exit();
        }
    } else {
        // لم يُعثر على المعلم
        header("Location: coursesForm.php?teacher_not_found=1");
        exit();
    }

} else {
    // البيانات غير كاملة
    header("Location: coursesForm.php?invalid=1");
    exit();
}
?>
