<?php
if(!isset($_SESSION)) session_start();
if(!isset($_SESSION['email']) || $_SESSION['role']!="admin"){
    header("Location: ../auth/login.php"); exit;
}
?>
<div class="sidebar">
    <h2>Admin Dashboard</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="view_complaint.php">View Complaints</a>
    <a href="feedback.php">Feedback</a>
    <a href="profile.php">Profile</a>
    <a href="../auth/logout.php">Logout</a>
</div>