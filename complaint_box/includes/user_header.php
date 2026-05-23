<?php
if(!isset($_SESSION)) session_start();
if(!isset($_SESSION['email']) || $_SESSION['role']!="student" && $_SESSION['role']!="teacher"){
    header("Location: ../auth/login.php"); exit;
}
?>
<div class="sidebar">
    <h2><?php echo ucfirst($_SESSION['role']); ?> Dashboard</h2>
   <a href="dashboard.php">Dashboard</a>
<a href="file_complaint.php">File Complaint</a>
<a href="view_complaint.php">View Complaints</a>
<a href="profile.php">Profile</a>
<a href="feedback.php">Feedback</a>
<a href="../auth/logout.php">Logout</a>
</div>