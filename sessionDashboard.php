<?php
    session_start();

    $timeout = 60; // 1 minute

    // check login
    if (!isset($_SESSION['user'])) {
        header("Location: sessionLogin.php");
        exit();
    }

    // check time
    if (time() - $_SESSION['start_time'] > $timeout) {

        session_unset();
        session_destroy();

        header("Location: sessionLogin.php");
        exit();
    }

    $user = $_SESSION['user'];
?>

<!DOCTYPE html>
    <html>
    <head>
        <title>Dashboard</title>
    </head>
    <body>

    <h2>Welcome, <?php echo $user; ?></h2>

        <p>You will be automatically logged out after 1 minute.</p>

        <a href="sessionLogout.php">Logout</a>

    </body>
</html>