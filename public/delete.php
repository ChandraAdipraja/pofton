<?php
require "../app/db.php";

$id = $_GET['id'];
$data = $conn->query("SELECT image FROM products WHERE id=$id")->fetch_assoc();

if ($data['image'] && file_exists("uploads/".$data['image'])) {
    unlink("uploads/".$data['image']);
}

$conn->query("DELETE FROM products WHERE id=$id");

header("Location: index.php");
exit;