<?php
    $db='userLoginDB';
    $conn = new mysqli('localhost','root','','');
    if($conn->connect_error){die("connection failed: ".$conn->connect_error);}

    //if db dont exist
    $sql = "CREATE DATABASE IF NOT EXISTS $db";
    if ($conn->query($sql) === TRUE) {echo "Database created successfully<br>";} 
    else{die("Error creating database: " . $conn->error);}

    if($conn->query($sql)===TRUE){mysqli_select_db($conn,$db);}
    else{die("error: ".$conn->error);}

    $sql="CREATE TABLE IF NOT EXISTS users(
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100),
        email VARCHAR(100) UNIQUE,
        password VARCHAR(255)
        )";

    if (mysqli_query($conn, $sql)) { echo "Table created successfully<br>";}
    else{echo "Error creating table: " . mysqli_error($conn);}   
?>