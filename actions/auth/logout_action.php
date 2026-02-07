<?php
session_start();
session_destroy();//detruit la session en cours
header("Location: /views/auth/login.php");
exit();
?>