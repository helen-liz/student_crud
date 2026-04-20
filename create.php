<?php session_start(); if(!isset($_SESSION['user'])) header("Location: login.php"); ?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex justify-content-center align-items-center vh-100 bg-light">

<div class="card p-4" style="width:400px;">
<h3>Add Student</h3>

<form method="POST" action="controllers/studentController.php">
<input type="text" name="name" class="form-control mb-2" placeholder="Name">
<input type="email" name="email" class="form-control mb-2" placeholder="Email">
<input type="text" name="course" class="form-control mb-3" placeholder="Course">
<button name="create" class="btn btn-success w-100">Save</button>
</form>

</div>
</body>
</html>