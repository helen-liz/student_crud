<?php
session_start();
if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/database.php';
require_once 'models/Student.php';

$db = (new Database())->connect();
$student = new Student($db);

$student->id = $_GET['id'];
$data = $student->getOne();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Edit Student</h2>

<form method="POST" action="controllers/studentController.php">
<input type="hidden" name="id" value="<?= $data['id'] ?>">

<input type="text" name="name" class="form-control mb-2" value="<?= $data['name'] ?>">
<input type="email" name="email" class="form-control mb-2" value="<?= $data['email'] ?>">
<input type="text" name="course" class="form-control mb-2" value="<?= $data['course'] ?>">

<button class="btn btn-primary" name="update">Update</button>
</form>

</body>
</html>