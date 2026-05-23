<?php
include("../config/db.php");

$id=$_POST['id'];
$email=$_POST['email'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);
$role=$_POST['role'];

if($role=="student"){
    $table="students"; $col="student_id";
}else{
    $table="teachers"; $col="teacher_id";
}

$stmt=$conn->prepare("SELECT * FROM $table WHERE $col=? AND email=?");
$stmt->bind_param("ss",$id,$email);
$stmt->execute();
$res=$stmt->get_result();

if($res->num_rows==1){
    $stmt=$conn->prepare("UPDATE $table SET password=?, registered=1 WHERE $col=?");
    $stmt->bind_param("ss",$password,$id);
    $stmt->execute();

    echo "<script>alert('Registered');window.location='login.php';</script>";
}else{
    echo "<script>alert('ID & Email mismatch');window.location='register.php';</script>";
}
?>