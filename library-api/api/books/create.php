<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once "../../config/database.php";
include_once "Book.php";

$db   = (new Database())->getConnection();
$book = new Book($db);
$data = json_decode(file_get_contents("php://input"));

if (empty($data->title)||empty($data->author)||empty($data->genre)||empty($data->year)||empty($data->status)) {
    http_response_code(400);
    echo json_encode(["status"=>"error","message"=>"All fields required."]);
    exit();
}

$book->title  = $data->title;
$book->author = $data->author;
$book->genre  = $data->genre;
$book->year   = $data->year;
$book->status = $data->status;

if ($book->create()) {
    http_response_code(201);
    echo json_encode(["status"=>"success","message"=>"Book added.","data"=>["id"=>$book->id,"title"=>$book->title]]);
} else {
    http_response_code(500);
    echo json_encode(["status"=>"error","message"=>"Failed to add book."]);
}
?>
