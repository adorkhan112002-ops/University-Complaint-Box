<?php
session_start();
include("../config/db.php");

$res = $conn->query("
    SELECT f.complaint_id, c.title, f.feedback_text
    FROM feedback f
    JOIN complaints c ON f.complaint_id = c.complaint_id
");?>
<!DOCTYPE html>
<html>
<head>
<title>Feedback</title>
<link rel="stylesheet" href="../assets/style.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
<script src="../assets/script.js"></script>
</head>
<body>

<?php include("../includes/admin_header.php"); ?>

<div class="main">
<div class="card">

<h2>Feedback</h2>
<table>
<tr>
    <th>Complaint ID</th>
    <th>Complaint Title</th>
    <th>Feedback</th>
</tr>

<?php while($row=$res->fetch_assoc()){ ?>
<tr>
    <td><?php echo $row['complaint_id']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['feedback_text']; ?></td>
</tr>
<?php } ?>
</table>

</div>
</div>

</body>
</html>