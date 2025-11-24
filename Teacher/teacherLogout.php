<?php
session_start();
//destroying the session
session_destroy();

//dedleting the cookies

setcookie('tchEmail', $encodedEmail, time()-3600);
setcookie('tchPass', $encodedPass, time()-3600);

//redirect user to login page
header('location:teacherLogin.php');
exit();


?>