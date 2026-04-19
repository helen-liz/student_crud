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

if(isset($_GET['search']) && !empty($_GET['search'])) {
    $result = $student->search($_GET['search']);
} else {
    $result = $student->read();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Students</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Student Management</h2>

<a href="logout.php" class="btn btn-danger mb-2">Logout</a>
<a href="create.php" class="btn btn-primary mb-2">Add Student</a>

<?php if(isset($_SESSION['success'])): ?>
<div class="alert alert-success">
<?= $_SESSION['success']; unset($_SESSION['success']); ?>
</div>
<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>
<div class="alert alert-danger">
<?= $_SESSION['error']; unset($_SESSION['error']); ?>
</div>
<?php endif; ?>

<form method="GET" class="mb-3">
<input type="text" name="search" class="form-control" placeholder="Search...">
</form>

<table class="table table-bordered">
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th>
</tr>

<?php while($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><?= htmlspecialchars($row['course']) ?></td>
<td>
<a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="controllers/studentController.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>