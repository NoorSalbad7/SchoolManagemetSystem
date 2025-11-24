<?php
session_start();
//destroying the session
session_destroy();

//dedleting the cookies
setcookie('stdEmail', $encodedEmail, time()-3600);
setcookie('stdPass', $encodedPass, time()-3600);

//redirect user to login page
header('location:studentLogin.php');
exit();

?>