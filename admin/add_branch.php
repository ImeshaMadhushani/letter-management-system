<?php
session_start();
include('../config/db.php');

// Admin Protection
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

$message = "";

// =========================
// SAVE BRANCH
// =========================

if(isset($_POST['save'])){

    $branch = mysqli_real_escape_string($conn, $_POST['branch']);

    if(empty($branch)){

        $message = "
        <div class='alert alert-danger'>
            Branch name is required.
        </div>";

    }else{

        // Duplicate Check
        $check = mysqli_query($conn,"
        SELECT * FROM branches
        WHERE branch_name='$branch'
        ");

        if(mysqli_num_rows($check) > 0){

            $message = "
            <div class='alert alert-warning'>
                Branch already exists.
            </div>";

        }else{

            // Insert Branch
            $insert = mysqli_query($conn,"
            INSERT INTO branches(branch_name)
            VALUES('$branch')
            ");

            if($insert){

                $message = "
                <div class='alert alert-success'>
                    Branch Added Successfully.
                </div>";

            }else{

                $message = "
                <div class='alert alert-danger'>
                    Something went wrong.
                </div>";
            }
        }
    }
}

// =========================
// LOAD BRANCHES
// =========================

$branchList = mysqli_query($conn,"
SELECT * FROM branches
ORDER BY id DESC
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
   PAGE TITLE
========================= */

.page-title{
    font-size: 30px;
    font-weight: 700;
    color: #1e293b;
}

.page-subtitle{
    color: #64748b;
    font-size: 15px;
}

/* =========================
   CARD
========================= */

.custom-card{
    border: none;
    border-radius: 22px;
    overflow: hidden;
    background: white;
    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    height: 100%;
}

/* Header */

.custom-card-header{
    background: linear-gradient(135deg,#1e3a8a,#2563eb);
    padding: 30px 20px;
    color: white;
    text-align: center;
}

/* Icon */

.page-icon{
    width: 80px;
    height: 80px;
    margin: auto;
    border-radius: 50%;
    background: rgba(255,255,255,0.15);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
}

.page-icon i{
    font-size: 34px;
}

/* Body */

.custom-card-body{
    padding: 35px;
}

/* =========================
   FORM
========================= */

.form-label{
    font-weight: 600;
    color: #334155;
    margin-bottom: 8px;
}

.form-control{
    height: 54px;
    border-radius: 14px;
    border: 1px solid #cbd5e1;
    font-size: 15px;
}

.form-control:focus{
    border-color: #2563eb;
    box-shadow: 0 0 0 0.15rem rgba(37,99,235,0.2);
}

/* =========================
   BUTTON
========================= */

.btn-save{
    height: 54px;
    border: none;
    border-radius: 14px;
    background: linear-gradient(135deg,#1e3a8a,#2563eb);
    color: white;
    font-weight: 600;
    font-size: 16px;
    transition: 0.3s;
}

.btn-save:hover{
    background: linear-gradient(135deg,#172554,#1d4ed8);
    transform: translateY(-1px);
    color: white;
}

/* =========================
   ALERT
========================= */

.alert{
    border-radius: 14px;
    font-weight: 500;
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
   BADGE
========================= */

.branch-badge{
    background: #eff6ff;
    color: #2563eb;
    padding: 8px 14px;
    border-radius: 30px;
    font-weight: 600;
    font-size: 13px;
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width:768px){

    .main-content{
        padding: 20px;
    }

    .page-title{
        font-size: 24px;
    }

    .custom-card-body{
        padding: 25px;
    }

    .page-icon{
        width: 70px;
        height: 70px;
    }

    .page-icon i{
        font-size: 28px;
    }
}

@media(max-width:576px){

    .main-content{
        padding: 15px;
    }

    .page-title{
        font-size: 22px;
    }

    .custom-card-header{
        padding: 25px 15px;
    }

    .custom-card-body{
        padding: 20px;
    }

    .form-control{
        height: 50px;
    }

    .btn-save{
        height: 50px;
        font-size: 15px;
    }

    .table th,
    .table td{
        font-size: 13px;
    }
}

</style>

<!-- Main Content -->
<div class="main-content">

    <div class="container-fluid">

        <!-- Page Title -->
        <div class="mb-4">

            <h2 class="page-title">

                <i class="fa-solid fa-building text-primary"></i>
                Branch Management

            </h2>

            <p class="page-subtitle">

                Add and manage office branches professionally.

            </p>

        </div>

        <!-- Row -->
        <div class="row g-4">

            <!-- Add Branch -->
            <div class="col-xl-5 col-lg-6">

                <div class="custom-card">

                    <!-- Header -->
                    <div class="custom-card-header">

                        <div class="page-icon">

                            <i class="fa-solid fa-building"></i>

                        </div>

                        <h4 class="mb-0">

                            Add New Branch

                        </h4>

                    </div>

                    <!-- Body -->
                    <div class="custom-card-body">

                        <!-- Alert -->
                        <?php echo $message; ?>

                        <!-- Form -->
                        <form method="POST">

                            <div class="mb-4">

                                <label class="form-label">

                                    Branch Name

                                </label>

                                <input 
                                    type="text"
                                    name="branch"
                                    class="form-control"
                                    placeholder="Enter Branch Name"
                                    required
                                >

                            </div>

                            <!-- Submit -->
                            <button 
                                type="submit"
                                name="save"
                                class="btn btn-save w-100"
                            >

                                <i class="fa-solid fa-floppy-disk"></i>
                                Save Branch

                            </button>

                        </form>

                    </div>

                </div>

            </div>

            <!-- Branch List -->
            <div class="col-xl-7 col-lg-6">

                <div class="custom-card">

                    <!-- Header -->
                    <div class="custom-card-header">

                        <div class="page-icon">

                            <i class="fa-solid fa-list"></i>

                        </div>

                        <h4 class="mb-0">

                            Branch List

                        </h4>

                    </div>

                    <!-- Body -->
                    <div class="custom-card-body">

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead>

                                    <tr>

                                        <th>#</th>
                                        <th>Branch Name</th>

                                    </tr>

                                </thead>

                                <tbody>

                                <?php
                                $no = 1;

                                while($row=mysqli_fetch_assoc($branchList)){
                                ?>

                                    <tr>

                                        <td>

                                            <?php echo $no++; ?>

                                        </td>

                                        <td>

                                            <span class="branch-badge">

                                                <i class="fa-solid fa-building"></i>

                                                <?php echo $row['branch_name']; ?>

                                            </span>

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

    </div>

</div>

<!-- Footer -->
<?php include('../includes/footer.php'); ?>