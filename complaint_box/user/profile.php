<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../assets/style.css">
<script src="../assets/script.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

<?php include("../includes/user_header.php"); ?>

<div class="main">
<div class="card">

<h2>Profile</h2>

<p>ID: <?php echo $_SESSION['id']; ?></p>
<p>Email: <?php echo $_SESSION['email']; ?></p>
<p>Role: <?php echo $_SESSION['role']; ?></p>

</div>
</div>

</body>
</html>