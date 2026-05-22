<?php
include 'Task2_db.php';
if($_SERVER['REQUEST_METHOD']=='POST')
{
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=password_hash($_POST['password'],PASSWORD_DEFAULT);
    $sql="INSERT INTO users(username,email, password) VALUES ('$name','$email','$password')";
    if (mysqli_query($conn, $sql))
    {
        echo "Row added successfully<br>";
        header("Location: Task2_login.php");
    }
    else{echo "Error adding row: " . mysqli_error($conn);}
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Task 2 Registration</title>
    </head>
    <body>
        <h2>Register</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Name" required><br>
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Register</button>
        </form>
        <p>Already registered? <a href="Task2_login.php">Login here</a></p>
    </body>
</html>