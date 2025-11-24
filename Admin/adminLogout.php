<?php
session_start();
//destroying the session
session_destroy();

//deleting the cookies

setcookie('adminEmail', $encodedEmail, time()-3600);
setcookie('adminPass', $encodedPass, time()-3600);

//redirect user to login page
header('location:adminLogin.php');
exit();

?>