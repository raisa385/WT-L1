<?php
include_once "../Model/modelBooks.php";
header('Content-Type: application/json');

function get(){
    $books = getAllBooks();
    echo json_encode(["status" => "success", "data" => $books]);
}

function add($data){
    if(empty($data['title']) || empty($data['author']) || empty($data['category'])){
        echo json_encode(["status" => "error", "message" => "All fields are required"]);
        return;
    }
    $result = insertBook($data['title'], $data['author'], $data['category']);
    if($result){
        echo json_encode(["status" => "success", "message" => "Book added successfully"]);
    }else{
        echo json_encode(["status" => "error", "message" => "Failed to add book"]);
    }
}

function update($data){
    if(empty($data['id']) || empty($data['title']) || empty($data['author']) || empty($data['category']) || empty($data['available'])){
        echo json_encode(["status" => "error", "message" => "All fields are required"]);
        return;
    }
    $result = updateBook($data['id'], $data['title'], $data['author'], $data['category'], $data['available']);
    if($result){
        echo json_encode(["status" => "success", "message" => "Book updated successfully"]);
    }else{
        echo json_encode(["status" => "error", "message" => "Failed to update book"]);
    }
}

function delete($id){
    $result = deleteBook($id);
    if($result){
        echo json_encode(["status" => "success", "message" => "Book deleted successfully"]);
    }else{
        echo json_encode(["status" => "error", "message" => "Failed to delete book"]);
    }
}

$action = $_GET['action'] ?? '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $data = json_decode(file_get_contents('php://input'), true);

    if($action==='add'){add($data);}
    else if($action==='update'){update($data);}
    else if($action==='delete'){delete($data['id']);}
    else{echo json_encode(["status" => "error", "message" => "Invalid action"]);}

}else if($_SERVER['REQUEST_METHOD'] === 'GET'){
    if($action==='fetch'){get();}
    else{echo json_encode(["status" => "error", "message" => "Invalid action"]);}
}
?>
