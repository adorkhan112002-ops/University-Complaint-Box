<?php
session_start();
include("../config/db.php");

if(isset($_POST['submit'])){
    $cid="CMP".time();
    $user_id=$_SESSION['id'];
    $role=$_SESSION['role'];

    $category=$_POST['category'];
    $title=$_POST['title'];
    $desc=$_POST['description'];

    $stmt=$conn->prepare("INSERT INTO complaints
    (complaint_id,user_id,role,category,title,description,status,date_submitted)
    VALUES(?,?,?,?,?,?, 'Pending', NOW())");

    $stmt->bind_param("ssssss",$cid,$user_id,$role,$category,$title,$desc);
    $stmt->execute();

    header("Location: dashboard.php");
}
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

<h2>File Complaint</h2>

<form method="POST">
    <input type="text" value="<?php echo 'CMP'.time(); ?>" readonly>
<select name="category">
<option>Academic</option>
<option>Finance</option>
<option>Administration</option>
<option>IT</option>
<option>Others</option>
</select>

<input type="text" name="title" placeholder="Title" required>
<textarea name="description" required></textarea>

<button class="btn" name="submit">Submit</button>
</form>

</div>
</div>

</body>
</html>