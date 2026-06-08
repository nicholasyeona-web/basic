<?php
session_start();

$db = new PDO("mysql:host=localhost;dbname=b18_cms", "root", "");

header('Content-Type: application/json; charset=utf-8');

$action = isset($_REQUESTR['actions']) ? $_REQUEST['action'] : null;

 
switch ($action) {
 case'getAllPosts':
$query = "SELECT * FROM posts ORDER BY id DESC";   
$stmt = $db->prepare($query);
$stmt->execute([]);
$posts = $stmt->fetchAll();
echo json_encode($posts);
break;
}

?>