<?php

//Start the session
session_start();

//Remove all session variables
session_unset();

//Terminate the session
session_destroy();

//Redirect to login page
header("Location: /SecureApplicationProgrammingProject/pages/login.php");
exit();

?>