<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Letter Management System</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background: #f4f6f9;
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}

/* Navbar */

.custom-navbar{
    background: #0d6efd;
    padding: 12px 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.custom-navbar .navbar-brand{
    color: white;
    font-size: 22px;
    font-weight: bold;
}

.custom-navbar .nav-link{
    color: white !important;
    margin-left: 10px;
    transition: 0.3s;
}

.custom-navbar .nav-link:hover{
    color: #dbe9ff !important;
}

/* Container */

.main-container{
    padding: 25px;
}

/* Cards */

.custom-card{
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

/* Buttons */

.btn-custom{
    background: #0d6efd;
    color: white;
    border-radius: 10px;
}

.btn-custom:hover{
    background: #0b5ed7;
    color: white;
}

/* Footer Space */

.page-content{
    min-height: 85vh;
}

</style>

</head>

<body>

<!-- Navbar -->


    <div class="container-fluid">


        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <?php if(isset($_SESSION['role']) && $_SESSION['role']=='admin'){ ?>

                    <li class="nav-item">

                        <a class="nav-link" href="../admin/dashboard.php">

                            <i class="fa-solid fa-house"></i>
                            Dashboard

                        </a>

                    </li>

                <?php } ?>

                <?php if(isset($_SESSION['role']) && $_SESSION['role']=='branch'){ ?>

                    <li class="nav-item">

                        <a class="nav-link" href="../branch/dashboard.php">

                            <i class="fa-solid fa-house"></i>
                            Dashboard

                        </a>

                    </li>

                <?php } ?>

                <?php if(isset($_SESSION['username'])){ ?>

                    <li class="nav-item">

                        <a class="nav-link" href="#">

                            <i class="fa-solid fa-user"></i>

                            <?php echo $_SESSION['username']; ?>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link" href="../auth/logout.php">

                            <i class="fa-solid fa-right-from-bracket"></i>
                            Logout

                        </a>

                    </li>

                <?php } ?>

            </ul>

        </div>

    </div>


<!-- Main Content -->
<div class="page-content">
<div class="container-fluid main-container">