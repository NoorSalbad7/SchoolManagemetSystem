<?php
session_start();
if (!$_SESSION['adminuser']) {
    header("Location: adminLogin.php");
    exit();
}

require("connect.php");

// التأكد من وصول الـ id عبر GET
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // تنفيذ حذف الطالب من قاعدة البيانات
    $sql = "DELETE FROM students WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        // عند النجاحّ، نرجع لصفحة الطلاب مع رسالة نجاح
        header("Location: students.php?deleted=1");
        exit();
    } else {
        // عند وجود خطأ في حذف السجل
        header("Location: students.php?error=1");
        exit();
    }
} else {
    // إذا لم يُرسل id
    header("Location: students.php?invalid=1");
    exit();
}
?>
