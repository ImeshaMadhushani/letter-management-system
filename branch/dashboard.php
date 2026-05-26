<?php
session_start();
include('../config/db.php');

// Branch Protection
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'branch'){
    header("Location: ../auth/login.php");
    exit();
}

$branch_id = $_SESSION['branch_id'];
$username  = $_SESSION['username'];

// =========================
// TOTAL LETTERS
// =========================

$totalLetters = mysqli_fetch_assoc(
    mysqli_query($conn,"
    SELECT COUNT(*) as total
    FROM letters
    WHERE branch_id='$branch_id'
    ")
);

// =========================
// PENDING LETTERS
// =========================

$pendingLetters = mysqli_fetch_assoc(
    mysqli_query($conn,"
    SELECT COUNT(*) as total
    FROM letters
    WHERE branch_id='$branch_id'
    AND status='Pending'
    ")
);

// =========================
// COMPLETED LETTERS
// =========================

$completedLetters = mysqli_fetch_assoc(
    mysqli_query($conn,"
    SELECT COUNT(*) as total
    FROM letters
    WHERE branch_id='$branch_id'
    AND status='Completed'
    ")
);

// =========================
// RECENT LETTERS
// =========================

$recentLetters = mysqli_query($conn,"
SELECT * FROM letters
WHERE branch_id='$branch_id'
ORDER BY id DESC
LIMIT 5
");
?>

<!-- Header -->
<?php include('../includes/header.php'); ?>

<!-- Sidebar -->
<?php include('../includes/sidebar.php'); ?>

<style>

/* =========================
   GLOBAL
========================= */

body{
    background: #eef2f7;
    font-family: 'Segoe UI', sans-serif;
}

/* Main */

.main-content{
    padding: 30px;
}

/* =========================
   PAGE HEADER
========================= */

.dashboard-header{
    background: linear-gradient(135deg,#0f172a,#1e3a8a);
    border-radius: 24px;
    padding: 35px;
    color: white;
    position: relative;
    overflow: hidden;
    margin-bottom: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

/* Background Circle */

.dashboard-header::before{
    content: "";
    position: absolute;
    width: 250px;
    height: 250px;
    background: rgba(255,255,255,0.05);
    border-radius: 50%;
    top: -100px;
    right: -80px;
}

/* Welcome */

.welcome-title{
    font-size: 34px;
    font-weight: 700;
    margin-bottom: 10px;
}

.welcome-subtitle{
    color: rgba(255,255,255,0.8);
    font-size: 16px;
}

/* =========================
   DASHBOARD CARDS
========================= */

.dashboard-card{
    border-radius: 22px;
    padding: 30px;
    position: relative;
    overflow: hidden;
    color: white;
    transition: 0.3s;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

.dashboard-card:hover{
    transform: translateY(-4px);
}

/* Card Shape */

.dashboard-card::before{
    content: "";
    position: absolute;
    width: 120px;
    height: 120px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
    top: -30px;
    right: -30px;
}

/* Card Colors */

.card-blue{
    background: linear-gradient(135deg,#2563eb,#1d4ed8);
}

.card-orange{
    background: linear-gradient(135deg,#f59e0b,#d97706);
}

.card-green{
    background: linear-gradient(135deg,#059669,#047857);
}

/* Icons */

.card-icon{
    width: 70px;
    height: 70px;
    background: rgba(255,255,255,0.12);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
}

.card-icon i{
    font-size: 30px;
}

/* Card Text */

.dashboard-card h2{
    font-size: 38px;
    font-weight: 700;
    margin: 0;
}

.dashboard-card p{
    margin-top: 8px;
    font-size: 16px;
    opacity: 0.95;
}

/* =========================
   RECENT LETTERS
========================= */

.recent-card{
    background: white;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
}

/* Header */

.recent-header{
    padding: 22px 25px;
    border-bottom: 1px solid #e2e8f0;
}

.recent-header h5{
    margin: 0;
    font-weight: 700;
    color: #1e293b;
}

/* Body */

.recent-body{
    padding: 22px;
}

/* =========================
   TABLE
========================= */

.table{
    margin-bottom: 0;
}

.table th{
    background: linear-gradient(135deg,#1e3a8a,#2563eb);
    color: white;
    border: none;
    font-size: 14px;
    vertical-align: middle;
}

.table td{
    vertical-align: middle;
    font-size: 14px;
}

/* =========================
   BADGES
========================= */

.badge-pending{
    background: #f59e0b;
    color: white;
    padding: 7px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
}

.badge-completed{
    background: #059669;
    color: white;
    padding: 7px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width:768px){

    .main-content{
        padding: 20px;
    }

    .dashboard-header{
        padding: 28px;
    }

    .welcome-title{
        font-size: 28px;
    }

    .dashboard-card{
        padding: 25px;
    }

    .dashboard-card h2{
        font-size: 30px;
    }
}

@media(max-width:576px){

    .main-content{
        padding: 15px;
    }

    .dashboard-header{
        padding: 24px;
        border-radius: 18px;
    }

    .welcome-title{
        font-size: 24px;
    }

    .welcome-subtitle{
        font-size: 14px;
    }

    .dashboard-card{
        padding: 22px;
    }

    .card-icon{
        width: 60px;
        height: 60px;
    }

    .card-icon i{
        font-size: 24px;
    }

    .dashboard-card h2{
        font-size: 26px;
    }

    .table th,
    .table td{
        font-size: 13px;
    }
}

</style>

<!-- Main Content -->
<div class="main-content">

    <!-- Dashboard Header -->
    <div class="dashboard-header">

        <h1 class="welcome-title">

            Welcome,
            <?php echo $username; ?> 👋

        </h1>

        <p class="welcome-subtitle">

            Branch Letter Management Dashboard

        </p>

    </div>

    <!-- Dashboard Cards -->
    <div class="row g-4">

        <!-- Total -->
        <div class="col-lg-4 col-md-6">

            <div class="dashboard-card card-blue">

                <div class="card-icon">

                    <i class="fa-solid fa-envelope"></i>

                </div>

                <h2>

                    <?php echo $totalLetters['total']; ?>

                </h2>

                <p>Total Letters</p>

            </div>

        </div>

        <!-- Pending -->
        <div class="col-lg-4 col-md-6">

            <div class="dashboard-card card-orange">

                <div class="card-icon">

                    <i class="fa-solid fa-clock"></i>

                </div>

                <h2>

                    <?php echo $pendingLetters['total']; ?>

                </h2>

                <p>Pending Letters</p>

            </div>

        </div>

        <!-- Completed -->
        <div class="col-lg-4 col-md-6">

            <div class="dashboard-card card-green">

                <div class="card-icon">

                    <i class="fa-solid fa-circle-check"></i>

                </div>

                <h2>

                    <?php echo $completedLetters['total']; ?>

                </h2>

                <p>Completed Letters</p>

            </div>

        </div>

    </div>

    <!-- Recent Letters -->
    <div class="mt-5">

        <div class="recent-card">

            <!-- Header -->
            <div class="recent-header">

                <h5>

                    <i class="fa-solid fa-envelope-open-text text-primary"></i>
                    Recent Letters

                </h5>

            </div>

            <!-- Body -->
            <div class="recent-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>

                            <tr>

                                <th>Reference No</th>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Status</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php while($row=mysqli_fetch_assoc($recentLetters)){ ?>

                            <tr>

                                <td>

                                    <?php echo $row['ref_no']; ?>

                                </td>

                                <td>

                                    <?php echo $row['subject']; ?>

                                </td>

                                <td>

                                    <?php echo $row['received_date']; ?>

                                </td>

                                <td>

                                    <?php
                                    if($row['status'] == 'Pending'){
                                        echo "<span class='badge-pending'>Pending</span>";
                                    }else{
                                        echo "<span class='badge-completed'>Completed</span>";
                                    }
                                    ?>

                                </td>

                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Footer -->
<?php include('../includes/footer.php'); ?>