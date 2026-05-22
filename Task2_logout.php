<?php
session_start();
session_destroy();
header("Location: Task2_login.php");
?>