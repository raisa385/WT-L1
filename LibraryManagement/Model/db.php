<?php
    $db='Student_Library';
    $conn = new mysqli('localhost','root','','');
    if($conn->connect_error){die("connection failed: ".$conn->connect_error);}

    //if db dont exist
    $sql = "CREATE DATABASE IF NOT EXISTS $db";
    if ($conn->query($sql) === TRUE) {}
    else{die("Error creating database: " . $conn->error);}

    if($conn->query($sql)===TRUE){mysqli_select_db($conn,$db);}
    else{die("error: ".$conn->error);}

    $sql="CREATE TABLE IF NOT EXISTS books(
        id INT AUTO_INCREMENT PRIMARY KEY,
        bookTitle VARCHAR(100),
        author VARCHAR(100) ,
        category VARCHAR(255),
        available ENUM('yes','no') DEFAULT 'yes')
        ";

    if (mysqli_query($conn, $sql)) {}
    else{echo "Error creating table: " . mysqli_error($conn);}  
?>
