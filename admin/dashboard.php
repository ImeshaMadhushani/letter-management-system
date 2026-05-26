<?php
session_start();
include('../config/db.php');

// Admin Protection
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

// Dashboard Counts
$totalLetters = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) as total FROM letters")
);

$totalBranches = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) as total FROM branches")
);

$totalUsers = mysqli_fetch_assoc(
    mysqli_query($conn,"
    SELECT COUNT(*) as total 
    FROM users 
    WHERE role='branch'
    ")
);

$pendingLetters = mysqli_fetch_assoc(
    mysqli_query($conn,"
    SELECT COUNT(*) as total 
    FROM letters 
    WHERE status='Pending'
    ")
);
?>

<!-- Header -->
<?php include('../includes/header.php'); ?>

<!-- Sidebar -->
<?php include('../includes/sidebar.php'); ?>

<style>

/* Dashboard */

body{
    background: #eef2f7;
    font-family: 'Segoe UI', sans-serif;
}

/* Main Content */

.main-content{
    padding: 30px;
}

/* Topbar */

.topbar{
    background: white;
    padding: 20px 25px;
    border-radius: 18px;
    margin-bottom: 30px;
    box-shadow: 0 5px 18px rgba(0,0,0,0.06);
}

.welcome{
    font-size: 24px;
    font-weight: 700;
    color: #1e293b;
}

/* Cards */

.card-box{
    border-radius: 18px;
    padding: 30px;
    color: white;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.card-box:hover{
    transform: translateY(-3px);
}

/* Card Colors */

.bg1{
    background: linear-gradient(135deg,#2563eb,#1d4ed8);
}

.bg2{
    background: linear-gradient(135deg,#059669,#047857);
}

.bg3{
    background: linear-gradient(135deg,#dc2626,#b91c1c);
}

.bg4{
    background: linear-gradient(135deg,#ea580c,#c2410c);
}

/* Card Content */

.card-box i{
    font-size: 40px;
    margin-bottom: 15px;
}

.card-box h2{
    font-size: 34px;
    margin: 0;
    font-weight: 700;
}

.card-box p{
    margin-top: 8px;
    font-size: 16px;
}

/* Overview */

.overview-card{
    border: none;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 5px 18px rgba(0,0,0,0.06);
}

.overview-header{
    background: white;
    padding: 18px 25px;
    border-bottom: 1px solid #e2e8f0;
}

.overview-body{
    background: white;
    padding: 25px;
}

.overview-header h5{
    margin: 0;
    font-weight: 600;
    color: #1e293b;
}

/* Responsive */

@media(max-width:768px){

    .main-content{
        padding: 20px;
    }

    .welcome{
        font-size: 20px;
    }

    .card-box{
        padding: 25px;
    }

    .card-box h2{
        font-size: 28px;
    }
}

@media(max-width:576px){

    .main-content{
        padding: 15px;
    }

    .topbar{
        padding: 18px;
    }

    .card-box{
        padding: 20px;
    }

    .card-box i{
        font-size: 34px;
    }

    .card-box h2{
        font-size: 24px;
    }

    .card-box p{
        font-size: 14px;
    }
}

</style>

<!-- Main Content -->
<div class="main-content">

    <!-- Topbar -->
    <div class="topbar">

        <div class="welcome">

            Welcome Admin 👋

        </div>

        <p class="text-muted mb-0">

            Divisional Secretariat Letter Management Dashboard

        </p>

    </div>

    <!-- Dashboard Cards -->
    <div class="row g-4">

        <!-- Letters -->
        <div class="col-xl-3 col-lg-6 col-md-6">

            <div class="card-box bg1">

                <i class="fa-solid fa-envelope"></i>

                <h2>
                    <?php echo $totalLetters['total']; ?>
                </h2>

                <p>Total Letters</p>

            </div>

        </div>

        <!-- Branches -->
        <div class="col-xl-3 col-lg-6 col-md-6">

            <div class="card-box bg2">

                <i class="fa-solid fa-building"></i>

                <h2>
                    <?php echo $totalBranches['total']; ?>
                </h2>

                <p>Total Branches</p>

            </div>

        </div>

        <!-- Users -->
        <div class="col-xl-3 col-lg-6 col-md-6">

            <div class="card-box bg3">

                <i class="fa-solid fa-users"></i>

                <h2>
                    <?php echo $totalUsers['total']; ?>
                </h2>

                <p>Branch Users</p>

            </div>

        </div>

        <!-- Pending -->
        <div class="col-xl-3 col-lg-6 col-md-6">

            <div class="card-box bg4">

                <i class="fa-solid fa-clock"></i>

                <h2>
                    <?php echo $pendingLetters['total']; ?>
                </h2>

                <p>Pending Letters</p>

            </div>

        </div>

    </div>

    <!-- Overview -->
    <div class="mt-5">

        <div class="overview-card">

            <div class="overview-header">

                <h5>

                    <i class="fa-solid fa-chart-line text-primary"></i>
                    System Overview

                </h5>

            </div>

            <div class="overview-body">

                <p>
                    Welcome to the professional Letter Management System
                    designed for Divisional Secretariat Offices.
                </p>

                <p class="mb-0">
                    Manage incoming letters, branch allocations,
                    office communications, scanned documents,
                    and user accounts securely from this dashboard.
                </p>

            </div>

        </div>

    </div>

</div>

<!-- Footer -->
<?php include('../includes/footer.php'); ?>