<?php
class Book {
    private $conn;
    private $table = "books";

    public $id;
    public $title;
    public $author;
    public $genre;
    public $year;
    public $status;
    public $created_at;

    public function __construct($db) { $this->conn = $db; }

    public function readAll() {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = ? LIMIT 1");
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->title  = $row["title"];
            $this->author = $row["author"];
            $this->genre  = $row["genre"];
            $this->year   = $row["year"];
            $this->status = $row["status"];
            return true;
        }
        return false;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . "
                  (title, author, genre, year, status)
                  VALUES (:title, :author, :genre, :year, :status)";
        $stmt = $this->conn->prepare($query);

        $this->title  = htmlspecialchars(strip_tags($this->title));
        $this->author = htmlspecialchars(strip_tags($this->author));
        $this->genre  = htmlspecialchars(strip_tags($this->genre));
        $this->year   = htmlspecialchars(strip_tags($this->year));
        $this->status = htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(":title",  $this->title);
        $stmt->bindParam(":author", $this->author);
        $stmt->bindParam(":genre",  $this->genre);
        $stmt->bindParam(":year",   $this->year);
        $stmt->bindParam(":status", $this->status);

        if ($stmt->execute()) { $this->id = $this->conn->lastInsertId(); return true; }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table . "
                  SET title=:title, author=:author, genre=:genre, year=:year, status=:status
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        $this->title  = htmlspecialchars(strip_tags($this->title));
        $this->author = htmlspecialchars(strip_tags($this->author));
        $this->genre  = htmlspecialchars(strip_tags($this->genre));
        $this->year   = htmlspecialchars(strip_tags($this->year));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->id     = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":title",  $this->title);
        $stmt->bindParam(":author", $this->author);
        $stmt->bindParam(":genre",  $this->genre);
        $stmt->bindParam(":year",   $this->year);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":id",     $this->id);

        if ($stmt->execute()) return true;
        return false;
    }

    public function delete() {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);
        if ($stmt->execute()) return true;
        return false;
    }
}
?>
