<?php
session_start();
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit(); }

require_once 'config/database.php';
require_once 'models/Student.php';

$db=(new Database())->connect();
$student=new Student($db);

$limit=5;
$page=isset($_GET['page'])?$_GET['page']:1;
$start=($page-1)*$limit;

if(isset($_GET['search']) && $_GET['search']!=""){
    $result=$student->search($_GET['search']);
}else{
    $result=$student->readPaginated($start,$limit);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body{display:flex;}
.sidebar{
width:220px;background:#1e293b;color:white;height:100vh;padding:20px;
}
.sidebar a{color:#cbd5e1;display:block;padding:10px;text-decoration:none;}
.sidebar a:hover{background:#334155;color:white;}
.main{flex:1;padding:20px;background:#f1f5f9;}
.card-box{background:white;padding:20px;border-radius:10px;}
</style>
</head>

<body>

<div class="sidebar">
<h4>Admin Panel</h4>
<a href="#"><i class="fa fa-home"></i> Dashboard</a>
<a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main">

<h3>Students</h3>

<a href="create.php" class="btn btn-success mb-3">+ Add Student</a>

<?php if(isset($_SESSION['success'])): ?>
<div class="alert alert-success">
<?= $_SESSION['success']; unset($_SESSION['success']); ?>
</div>
<?php endif; ?>

<form method="GET" class="mb-3">
<input type="text" name="search" class="form-control" placeholder="Search...">
</form>

<div class="card-box">

<table class="table table-hover text-center">
<thead class="table-dark">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Action</th></tr>
</thead>

<tbody>
<?php while($row=$result->fetch(PDO::FETCH_ASSOC)): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><?= htmlspecialchars($row['course']) ?></td>
<td>
<a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
<a href="controllers/studentController.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</div>

</div>

</body>
</html>