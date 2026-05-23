<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ULAB Complaint Box</title>

<link rel="stylesheet" href="assets/style.css">
<script src="../assets/script.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

<style>
/* HOME PAGE SPECIAL DESIGN */
.home {
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    background: linear-gradient(120deg,#3b82f6,#6366f1);
}

.home-box {
    background:white;
    padding:50px;
    border-radius:15px;
    text-align:center;
    width:500px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.home-box h1 {
    font-size:32px;
    margin-bottom:15px;
}

.home-box p {
    color:#475569;
    margin-bottom:30px;
}

/* BUTTONS */
.home-buttons a {
    display:inline-block;
    padding:12px 30px;
    margin:10px;
    border-radius:8px;
    text-decoration:none;
    color:white;
    font-weight:bold;
    transition:0.3s;
}

.login-btn { background:#3b82f6; }
.register-btn { background:#10b981; }

.login-btn:hover { background:#2563eb; }
.register-btn:hover { background:#059669; }
</style>

</head>
<body>

<div class="home">
    <div class="home-box">
        <img src="assets/logo.png" alt="ULAB Logo" class="logo">
        <h1>Welcome to ULAB Complaint Box</h1>
        <p>Submit, track, and manage complaints.</p>

        <div class="home-buttons">
            <a href="auth/login.php" class="login-btn">Login</a>
            <a href="auth/register.php" class="register-btn">Register</a>
        </div>
    </div>
</div>

</body>
</html>