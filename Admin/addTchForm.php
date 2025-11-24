<?php
session_start();

if (!isset($_SESSION['adminuser'])) {
    header("Location: adminLogin.php");
    exit();
}

require("connect.php");

// التحقق من وصول البيانات المطلوبة
if (isset($_POST['tchID'], $_POST['tchName'], $_POST['tchEmail'], $_POST['tchPass'])) {
    $id       = intval($_POST['tchID']);
    $name     = mysqli_real_escape_string($conn, $_POST['tchName']);
    $email    = mysqli_real_escape_string($conn, $_POST['tchEmail']);
    $password = mysqli_real_escape_string($conn, $_POST['tchPass']);

    // التحقق إذا كان المعلم موجود مسبقًا بالإيميل أو ID
    $check = mysqli_query($conn, "SELECT * FROM teachers WHERE id = $id OR email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        header("Location: addTeacher.php?exists=1");
        exit();
    }

    $sql = "INSERT INTO teachers (id, name, email, password) 
            VALUES ($id, '$name', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        header("Location: teachersForm.php?add=1");
        exit();
    } else {
        header("Location: teachersForm.php?error=1");
        exit();
    }
} else {
    header("Location: teachersForm.php?invalid=1");
    exit();
}
?>
