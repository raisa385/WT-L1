<?php
session_start();
include 'Task2_db.php';

if($_SERVER['REQUEST_METHOD']=='POST')
{
    $email=$_POST['email'];
    $pass=$_POST['password'];

    $result=mysqli_query($conn,"SELECT id, username, password FROM users WHERE email='$email'");
    if($result)
    {
        $row=mysqli_fetch_assoc($result);
        if($row && password_verify($pass, $row['password']))
        {
            $_SESSION['userID']=$row['id'];
            $_SESSION['name']=$row['username'];

            setcookie('email',$email,time()+(86400*30));
            setcookie('last_login',date("Y-m-d H:i:s"),time()+(86400*30));
            header("Location: Task2_dashboard.php");
        }
        else{echo "Invalid credentials";}
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Task 2 Login</title>
    </head>
    <body>
        <h2>Login</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login</button>
        </form>
        <p>New? <a href="Task2_registration.php">Register here</a></p>
    </body>
</html>