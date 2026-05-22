<?php
    session_start();

    $username = $_POST['username'];
    $password = $_POST['password'];


    if ($username == "test" && $password == "123") {

        $_SESSION['user'] = $username;
        $_SESSION['start_time'] = time(); // store login time

        header("Location: sessionDashboard.php");
        exit();

    } else {
        echo "Invalid login";
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Session Login</title>
    </head>
    <body>
        <h1>Login</h1><hr>
        <form action="#" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required><br><br>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required><br><br>

            <button type="submit">Login</button>
        </form>
    </body> 
</html>