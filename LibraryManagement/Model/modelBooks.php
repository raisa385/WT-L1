<?php
include_once "db.php";

function getAllBooks(){
    global $conn;
    $sql = "SELECT * FROM books ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
    $books = [];
    if ($result){
        while ($row = mysqli_fetch_assoc($result)) {
            $books[] = $row;
        }
    }
    return $books;
}

function insertBook($title, $author, $category){
    global $conn;
    $title = mysqli_real_escape_string($conn, $title);
    $author = mysqli_real_escape_string($conn, $author);
    $category = mysqli_real_escape_string($conn, $category);
    
    $sql = "INSERT INTO books (bookTitle, author, category, available) VALUES ('$title', '$author', '$category', 'yes')";
    return mysqli_query($conn, $sql);
}

function updateBook($id, $title, $author, $category, $available){
    global $conn;
    $id = (int)$id;
    $title = mysqli_real_escape_string($conn, $title);
    $author = mysqli_real_escape_string($conn, $author);
    $category = mysqli_real_escape_string($conn, $category);
    $available = mysqli_real_escape_string($conn, $available);
    
    $sql = "UPDATE books SET bookTitle='$title', author='$author', category='$category', available='$available' WHERE id=$id";
    return mysqli_query($conn, $sql);
}

function deleteBook($id){
    global $conn;
    $id = (int)$id;
    $sql = "DELETE FROM books WHERE id=$id";
    return mysqli_query($conn, $sql);
}
?>
