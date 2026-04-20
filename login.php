<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(120deg,#4f46e5,#9333ea);
}
.center {
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.card-box {
    background:white;
    padding:30px;
    border-radius:12px;
    width:350px;
}
</style>
</head>

<body>
<div class="center">

<div class="card-box">
<h3 class="text-center mb-3">Admin Login</h3>

<?php if(isset($_SESSION['error'])): ?>
<div class="alert alert-danger">
<?= $_SESSION['error']; unset($_SESSION['error']); ?>
</div>
<?php endif; ?>

<form method="POST" action="controllers/loginController.php">
<input type="text" name="username" class="form-control mb-2" placeholder="Username">
<input type="password" name="password" class="form-control mb-3" placeholder="Password">
<button class="btn btn-dark w-100">Login</button>
</form>

</div>

</div>
</body>
</html>