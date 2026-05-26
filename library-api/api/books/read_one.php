<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "Book.php";

$db   = (new Database())->getConnection();
$book = new Book($db);
$book->id = isset($_GET["id"]) ? $_GET["id"] : null;

if (!$book->id) { http_response_code(400); echo json_encode(["status"=>"error","message"=>"Missing ID."]); exit(); }

if ($book->readOne()) {
    http_response_code(200);
    echo json_encode(["status"=>"success","data"=>[
        "id"=>$book->id,"title"=>$book->title,"author"=>$book->author,
        "genre"=>$book->genre,"year"=>$book->year,"status"=>$book->status
    ]]);
} else {
    http_response_code(404);
    echo json_encode(["status"=>"error","message"=>"Book not found."]);
}
?>
