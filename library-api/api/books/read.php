<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "Book.php";

$db   = (new Database())->getConnection();
$book = new Book($db);
$stmt = $book->readAll();
$num  = $stmt->rowCount();
$arr  = [];

if ($num > 0) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $arr[] = [
            "id"     => $row["id"],
            "title"  => $row["title"],
            "author" => $row["author"],
            "genre"  => $row["genre"],
            "year"   => $row["year"],
            "status" => $row["status"]
        ];
    }
}
http_response_code(200);
echo json_encode(["status" => "success", "total" => $num, "data" => $arr]);
?>
