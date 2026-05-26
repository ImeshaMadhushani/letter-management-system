<?php
session_start();
include('../config/db.php');

// Branch Protection
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'branch'){
    header("Location: ../auth/login.php");
    exit();
}

$branch_id = $_SESSION['branch_id'];

// =========================
// UPDATE STATUS
// =========================

if(isset($_GET['complete'])){

    $letter_id = intval($_GET['complete']);

    mysqli_query($conn,"
    UPDATE letters
    SET status='Completed'
    WHERE id='$letter_id'
    AND branch_id='$branch_id'
    ");

    header("Location: view_letters.php");
    exit();
}

// =========================
// SEARCH
// =========================

$search = "";

if(isset($_GET['search'])){

    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $query = mysqli_query($conn,"
    SELECT * FROM letters

    WHERE branch_id='$branch_id'

    AND (
        ref_no LIKE '%$search%'
        OR subject LIKE '%$search%'
        OR sender_name LIKE '%$search%'
    )

    ORDER BY id DESC
    ");

}else{

    $query = mysqli_query($conn,"
    SELECT * FROM letters
    WHERE branch_id='$branch_id'
    ORDER BY id DESC
    ");
}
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

.page-header{
    background: linear-gradient(135deg,#0f172a,#1e3a8a);
    border-radius: 24px;
    padding: 30px;
    color: white;
    margin-bottom: 30px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

.page-title{
    font-size: 32px;
    font-weight: 700;
}

.page-subtitle{
    color: rgba(255,255,255,0.8);
    font-size: 15px;
}

/* =========================
   SEARCH
========================= */

.search-card{
    background: white;
    padding: 22px;
    border-radius: 20px;
    margin-bottom: 25px;
    box-shadow: 0 5px 18px rgba(0,0,0,0.06);
}

.search-box{
    max-width: 420px;
}

.search-box .form-control{
    height: 50px;
    border-radius: 14px;
    border: 1px solid #cbd5e1;
}

.search-box .form-control:focus{
    border-color: #2563eb;
    box-shadow: 0 0 0 0.15rem rgba(37,99,235,0.2);
}

/* Search Button */

.btn-search{
    width: 55px;
    border-radius: 14px;
    border: none;
    background: linear-gradient(135deg,#1e3a8a,#2563eb);
    color: white;
}

.btn-search:hover{
    background: linear-gradient(135deg,#172554,#1d4ed8);
    color: white;
}

/* =========================
   TABLE CARD
========================= */

.table-card{
    background: white;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
}

/* Table Header */

.table-header{
    padding: 22px 25px;
    border-bottom: 1px solid #e2e8f0;
}

.table-header h5{
    margin: 0;
    font-weight: 700;
    color: #1e293b;
}

/* Table Body */

.table-body{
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
   STATUS BADGES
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
   BUTTONS
========================= */

.btn-view{
    background: linear-gradient(135deg,#2563eb,#1d4ed8);
    color: white;
    border-radius: 10px;
    padding: 7px 14px;
    border: none;
    font-size: 13px;
}

.btn-view:hover{
    background: linear-gradient(135deg,#1d4ed8,#1e40af);
    color: white;
}

/* Complete Button */

.btn-success{
    border-radius: 10px;
    padding: 7px 14px;
    font-size: 13px;
    border: none;
    background: linear-gradient(135deg,#059669,#047857);
}

.btn-success:hover{
    background: linear-gradient(135deg,#047857,#065f46);
}

.btn-secondary{
    border-radius: 10px;
    padding: 7px 14px;
    font-size: 13px;
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width:768px){

    .main-content{
        padding: 20px;
    }

    .page-header{
        padding: 25px;
    }

    .page-title{
        font-size: 26px;
    }

    .search-box{
        width: 100%;
        max-width: 100%;
    }
}

@media(max-width:576px){

    .main-content{
        padding: 15px;
    }

    .page-header{
        padding: 22px;
        border-radius: 18px;
    }

    .page-title{
        font-size: 22px;
    }

    .page-subtitle{
        font-size: 14px;
    }

    .table-body{
        padding: 15px;
    }

    .table th,
    .table td{
        font-size: 13px;
    }

    .btn-view{
        font-size: 12px;
        padding: 6px 10px;
    }
}

</style>

<!-- Main Content -->
<div class="main-content">

    <!-- Page Header -->
    <div class="page-header">

        <div class="page-title">

            <i class="fa-solid fa-envelope-open-text"></i>
            Branch Letters

        </div>

        <div class="page-subtitle mt-2">

            View and manage all letters assigned to your branch.

        </div>

    </div>

    <!-- Search -->
    <div class="search-card">

        <form method="GET" class="d-flex search-box">

            <input 
                type="text"
                name="search"
                class="form-control me-2"
                placeholder="Search letters..."
                value="<?php echo $search; ?>"
            >

            <button class="btn btn-search">

                <i class="fa-solid fa-magnifying-glass"></i>

            </button>

        </form>

    </div>

    <!-- Table Card -->
    <div class="table-card">

        <!-- Header -->
        <div class="table-header">

            <h5>

                <i class="fa-solid fa-folder-open text-primary"></i>
                Assigned Letters

            </h5>

        </div>

        <!-- Body -->
        <div class="table-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>#</th>
                            <th>Reference No</th>
                            <th>Subject</th>
                            <th>Sender</th>
                            <th>Method</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                            <th>Scan Copy</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php
                    $no = 1;

                    while($row=mysqli_fetch_assoc($query)){
                    ?>

                        <tr>

                            <td>

                                <?php echo $no++; ?>

                            </td>

                            <td>

                                <?php echo $row['ref_no']; ?>

                            </td>

                            <td>

                                <?php echo $row['subject']; ?>

                            </td>

                            <td>

                                <?php echo $row['sender_name']; ?>

                            </td>

                            <td>

                                <?php echo $row['received_method']; ?>

                            </td>

                            <td>

                                <?php echo $row['received_date']; ?>

                            </td>

                            <!-- Status -->
                            <td>

                                <?php
                                if($row['status'] == 'Pending'){
                                    echo "<span class='badge-pending'>Pending</span>";
                                }else{
                                    echo "<span class='badge-completed'>Completed</span>";
                                }
                                ?>

                            </td>

                            <!-- Action -->
                            <td>

                            <?php if($row['status'] == 'Pending'){ ?>

                                <a 
                                    href="?complete=<?php echo $row['id']; ?>"
                                    class="btn btn-success btn-sm"
                                    onclick="return confirm('Mark this letter as Completed?')"
                                >

                                    <i class="fa-solid fa-circle-check"></i>
                                    Complete

                                </a>

                            <?php }else{ ?>

                                <button class="btn btn-secondary btn-sm" disabled>

                                    <i class="fa-solid fa-check"></i>
                                    Completed

                                </button>

                            <?php } ?>

                            </td>

                            <!-- View -->
                            <td>

                                <a 
                                    href="../uploads/<?php echo $row['scan_copy']; ?>"
                                    target="_blank"
                                    class="btn btn-view btn-sm"
                                >

                                    <i class="fa-solid fa-eye"></i>
                                    View

                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<!-- Footer -->
<?php include('../includes/footer.php'); ?>