
<?php
session_start();
if(!isset($_SESSION['userID'])) {
    header("Location: Task2_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Task 2 Dashboard</title>
    </head>
    <body>
        <h1>Welcome, <?=$_SESSION['name']?></h1>
        <p>Last login: <?=isset($_COOKIE['last_login'])?$_COOKIE['last_login']:"First login"?></p>
        <a href="Task2_logout.php">Logout</a>
    </body>
</html>