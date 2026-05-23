<?php
session_start();
include("../config/db.php");

if(isset($_POST['id'])){
    $cid = $_POST['id'];
    $user_id = $_SESSION['id'];
    $role = $_SESSION['role'];

    $stmt = $conn->prepare("DELETE FROM complaints WHERE complaint_id=? AND user_id=? AND role=?");
    $stmt->bind_param("sss", $cid, $user_id, $role);
    $stmt->execute();
}

header("Location: view_complaint.php");
exit;
?>


