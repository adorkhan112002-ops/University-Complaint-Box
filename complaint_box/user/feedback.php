<?php
session_start();
include("../config/db.php");

$user_id=$_SESSION['id'];
$role=$_SESSION['role'];

if(isset($_POST['submit'])){
    $cid=$_POST['cid'];
    $fb=$_POST['fb'];

    $stmt=$conn->prepare("INSERT INTO feedback(complaint_id,user_id,role,feedback_text)
    VALUES(?,?,?,?)");

    $stmt->bind_param("ssss",$cid,$user_id,$role,$fb);
    $stmt->execute();

    header("Location: feedback.php");
}

$stmt=$conn->prepare("SELECT * FROM complaints WHERE user_id=? AND role=? AND status='Resolved'");
$stmt->bind_param("ss",$user_id,$role);
$stmt->execute();
$result=$stmt->get_result();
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

<h2>Feedback</h2>

<?php while($row=$result->fetch_assoc()){ ?>
<form method="POST">
<p><?php echo $row['title']; ?></p>
<p><?php echo $row['complaint_id']; ?></p>
<input type="hidden" name="cid" value="<?php echo $row['complaint_id']; ?>">
<textarea name="fb" required></textarea>
<button class="btn" name="submit">Submit</button>
</form>
<hr>
<?php } ?>

</div>
</div>

</body>
</html>