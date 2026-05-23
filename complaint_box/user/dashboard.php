<?php
session_start();
include("../config/db.php");
include("../includes/user_header.php");
?>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
    <script src="../assets/script.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>

<?php include("../includes/user_header.php"); ?>
<div class="main">
    <div class="card">
        <h2>Welcome, <?php echo $_SESSION['email']; ?>!</h2>
        <p>Use the sidebar to file complaints, view status, or give feedback.</p>
    </div>
</div>
</body>