<?php
session_start();
include("../config/db.php");

$id=$_GET['id'];
$user_id=$_SESSION['id'];

$stmt=$conn->prepare("SELECT * FROM complaints WHERE complaint_id=? AND user_id=?");
$stmt->bind_param("ss",$id,$user_id);
$stmt->execute();
$res=$stmt->get_result();
$row=$res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../assets/style.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
<script src="../assets/script.js"></script>
</head>
<body>

<?php include("../includes/user_header.php"); ?>

<div class="main">
<div class="card">

<h2>Complaint Details</h2>

<p>ID: <?php echo $row['complaint_id']; ?></p>
<p>Title: <?php echo $row['title']; ?></p>
<p>Description: <?php echo $row['description']; ?></p>
<p>Status: <?php echo $row['status']; ?></p>

</div>
</div>

</body>
</html>