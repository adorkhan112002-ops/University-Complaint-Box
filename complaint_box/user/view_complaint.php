<?php
session_start();
include("../config/db.php");

$user_id=$_SESSION['id'];
$role=$_SESSION['role'];

$result=$conn->query("SELECT * FROM complaints 
WHERE user_id='$user_id' AND role='$role'");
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

<h2>My Complaints</h2>

<table>
<tr>
<th>ID</th>
<th>Title</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['complaint_id']; ?></td>

<td>
<a href="complaint_details.php?id=<?php echo $row['complaint_id']; ?>">
<?php echo $row['title']; ?>
</a>
</td>

<td><?php echo $row['status']; ?></td>

<td>
<form method="POST" action="delete_complaint.php">
    <input type="hidden" name="id" value="<?php echo $row['complaint_id']; ?>">
    <button class="btn" style="background:red;">Delete</button>
</form>
</td>

</tr>
<?php } ?>

</table>
</div>
</div>

</body>
</html>