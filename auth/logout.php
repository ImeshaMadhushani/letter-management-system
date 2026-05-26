<?php
session_start();

// Remove All Session Variables
session_unset();

// Destroy Session
session_destroy();

// Prevent Browser Cache
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Redirect Delay Message (Optional)
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Logout</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<!-- Auto Redirect -->
<meta http-equiv="refresh" content="2;url=login.php">

<style>

body{
    margin: 0;
    padding: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg,#0f172a,#1e3a8a,#2563eb);
    font-family: 'Segoe UI', sans-serif;
}

/* Card */

.logout-card{
    background: rgba(255,255,255,0.96);
    padding: 45px;
    border-radius: 24px;
    width: 100%;
    max-width: 420px;
    text-align: center;
    box-shadow: 0 12px 35px rgba(0,0,0,0.2);
    animation: fadeIn 0.5s ease;
}

/* Icon */

.logout-icon{
    width: 95px;
    height: 95px;
    background: linear-gradient(135deg,#dc2626,#ef4444);
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: auto auto 25px;
    box-shadow: 0 5px 18px rgba(239,68,68,0.4);
}

.logout-icon i{
    font-size: 42px;
    color: white;
}

/* Text */

.logout-card h2{
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 10px;
}

.logout-card p{
    color: #64748b;
    margin-bottom: 25px;
}

/* Button */

.btn-login{
    background: linear-gradient(135deg,#1e3a8a,#2563eb);
    border: none;
    padding: 12px 22px;
    border-radius: 12px;
    color: white;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
}

.btn-login:hover{
    background: linear-gradient(135deg,#172554,#1d4ed8);
    color: white;
}

/* Animation */

@keyframes fadeIn{

    from{
        opacity: 0;
        transform: translateY(20px);
    }

    to{
        opacity: 1;
        transform: translateY(0);
    }
}

</style>

</head>

<body>

<!-- Logout Card -->
<div class="logout-card">

    <!-- Icon -->
    <div class="logout-icon">

        <i class="fa-solid fa-right-from-bracket"></i>

    </div>

    <!-- Message -->
    <h2>Logged Out</h2>

    <p>
        You have successfully logged out from the
        Letter Management System.
    </p>

    <!-- Button -->
    <a href="login.php" class="btn-login">

        <i class="fa-solid fa-right-to-bracket"></i>
        Login Again

    </a>

</div>

</body>
</html>