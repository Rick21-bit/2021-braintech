<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit;
}

require_once "../lib/db.php";

$id = (int)($_GET['id'] ?? 0);
$db = getDB();
$stmt = $db->prepare("DELETE FROM posts WHERE id = :id");
$stmt->bindValue(':id', $id, SQLITE3_INTEGER);
$stmt->execute();

header("Location: dashboard.php");
exit;
