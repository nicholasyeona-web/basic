<?php

$username = isset($_POST['username']) ? $_POST['username'] : null;
$email = isset($_POST['email']) ? $_POST['email'] : null;
$password = isset($_POST['password']) ? $_POST['password'] : null;

$db = new PDO("mysql:host=localhost;dbname=b18_cms", "root", "");

$query = "INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, :role)";

$stmt = $db->prepare($query);
$stmt->execute(array(
    ':username'=>$username,
    ':email'=>$email,
    ':password'=>password_hash($password, PASSWORD_BCRYPT),
    ':role'=>'user'
));



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User registered</title>
</head>
<body>

    <h1>User has been successfully registered.</h1>
    
</body>
</html>