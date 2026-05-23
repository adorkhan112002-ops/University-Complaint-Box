<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="../assets/style.css">
<script src="../assets/script.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

<div class="center-page">
<div class="card">

<h2>Register</h2>

<form action="register_process.php" method="POST">
<input type="text" name="id" placeholder="Enter ID" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>

<select name="role" required>
<option value="">Select Role</option>
<option value="student">Student</option>
<option value="teacher">Teacher</option>
</select>

<button class="btn">Register</button>
</form>

</div>
</div>

</body>
</html>