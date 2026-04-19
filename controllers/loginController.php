<?php
session_start();
require_once '../config/database.php';

$db = (new Database())->connect();

$username = $_POST['username'];
$password = md5($_POST['password']);

$stmt = $db->prepare("SELECT * FROM users WHERE username=? AND password=?");
$stmt->execute([$username, $password]);

if($stmt->rowCount() > 0) {
    $_SESSION['user'] = $username;
    header("Location: ../index.php");
} else {
    $_SESSION['error'] = "Invalid login!";
    header("Location: ../login.php");
}