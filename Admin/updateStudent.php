<?php
session_start();
if (!$_SESSION['adminuser']) {
    header("Location: adminLogin.php");
    exit();
}

require("connect.php");

if (isset($_POST['id'], $_POST['stdName'], $_POST['stdEmail'])) {
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['stdName']);
    $email = mysqli_real_escape_string($conn, $_POST['stdEmail']);
    $password = isset($_POST['stdPass']) ? $_POST['stdPass'] : '';

    if (!empty($password)) {
        $hashedPass = $password; // يمكنك استبداله بالتشفير لاحقًا باستخدام password_hash
        $sql = "UPDATE students SET name = '$name', email = '$email', password = '$hashedPass' WHERE id = $id";
    } else {
        $sql = "UPDATE students SET name = '$name', email = '$email' WHERE id = $id";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: editStudent.php?id=$id&updated=1");
        exit();
    } else {
        header("Location: editStudent.php?id=$id&error=1");
        exit();
    }

} else {
    // في حال عدم وجود البيانات المطلوبة أو id غير موجود
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    header("Location: editStudent.php?id=$id&invalid=1");
    exit();
}
?>
