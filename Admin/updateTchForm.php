<?php
session_start();
if (!$_SESSION['adminuser']) {
    header("Location: adminLogin.php");
    exit();
}

require("connect.php");

if (isset($_POST['id'], $_POST['tchName'], $_POST['tchEmail'])) {
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['tchName']);
    $email = mysqli_real_escape_string($conn, $_POST['tchEmail']);
    $password = isset($_POST['tchPass']) ? $_POST['tchPass'] : '';

    if (!empty($password)) {
        $hashedPass = $password; // يمكنك استبداله بالتشفير لاحقاً
        $sql = "UPDATE teachers SET name = '$name', email = '$email', password = '$hashedPass' WHERE id = $id";
    } else {
        $sql = "UPDATE teachers SET name = '$name', email = '$email' WHERE id = $id";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: edit_teacher_form.php?id=$id&updated=1");
        exit();
    } else {
        header("Location: edit_teacher_form.php?id=$id&error=1");
        exit();
    }

} else {
    header("Location: edit_teacher_form.php?id=" . intval($_POST['id']) . "&invalid=1");
    exit();
}
?>
