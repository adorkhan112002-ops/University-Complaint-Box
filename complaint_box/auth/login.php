<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="../assets/style.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
<script src="../assets/script.js"></script>
</head>
<body>

<div class="center-page">
<div class="card">

<h2>Login</h2>

<form action="login_process.php" method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>

<select name="role" required>
<option value="">Select Role</option>
<option value="student">Student</option>
<option value="teacher">Teacher</option>
<option value="admin">Admin</option>
</select>

<button class="btn">Login</button>
</form>

<p style="margin-top:10px;">
Don't have an account? <a href="register.php">Register</a>
</p>

</div>
</div>

</body>
</html>