<?php
session_start();
include("../config/db.php");

$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role'];

if($role == "student"){
    $table = "students"; 
    $col = "student_id";
}elseif($role == "teacher"){
    $table = "teachers"; 
    $col = "teacher_id";
}else{
    $table = "admin"; 
    $col = "admin_id";
}

$stmt = $conn->prepare("SELECT * FROM $table WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if($user && password_verify($password, $user['password'])){
    
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $role;
    $_SESSION['id'] = $user[$col];   
    if($role == "admin"){
        header("Location: ../admin/dashboard.php");
    }else{
        header("Location: ../user/dashboard.php");
    }
    exit;

}else{
    echo "<script>alert('Login Failed');window.location='login.php';</script>";
}
?>