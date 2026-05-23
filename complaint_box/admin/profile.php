<?php
session_start();
include("../config/db.php");

$email=$_SESSION['email'];
$res=$conn->query("SELECT * FROM admin WHERE email='$email'");
$row=$res->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Profile</title>
<link rel="stylesheet" href="../assets/style.css">
<script src="../assets/script.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

<?php include("../includes/admin_header.php"); ?>

<div class="main">
<div class="card">

<h2>Admin Profile</h2>

<p>Name: <?php echo $row['name']; ?></p>
<p>Email: <?php echo $row['email']; ?></p>

</div>
</div>

</body>
</html>