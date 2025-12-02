<?php
session_start();
$_SESSION = [];
session_unset();
session_destroy();
header("Location: auth.php"); // or login.php
exit();
