<?php
session_start();
include('../config/db.php');

// Admin Protection
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

// Search
$search = "";

if(isset($_GET['search'])){

    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $query = mysqli_query($conn,"
    SELECT letters.*, branches.branch_name
    FROM letters
    LEFT JOIN branches ON letters.branch_id = branches.id

    WHERE letters.ref_no LIKE '%$search%'
    OR letters.subject LIKE '%$search%'
    OR branches.branch_name LIKE '%$search%'

    ORDER BY letters.id DESC
    ");

}else{

    $query = mysqli_query($conn,"
    SELECT letters.*, branches.branch_name
    FROM letters
    LEFT JOIN branches ON letters.branch_id = branches.id
    ORDER BY letters.id DESC
    ");
}
?>

<!-- Header -->
<?php include('../includes/header.php'); ?>

<!-- Sidebar -->
<?php include('../includes/sidebar.php'); ?>

<style>

/* =========================
   PAGE
========================= */

body{
    background: #eef2f7;
    font-family: 'Segoe UI', sans-serif;
}

/* Main Content */

.main-content{
    padding: 30px;
}

/* =========================
   PAGE HEADER
========================= */

.page-header{
    background: white;
    padding: 22px 25px;
    border-radius: 18px;
    margin-bottom: 25px;
    box-shadow: 0 5px 18px rgba(0,0,0,0.06);
}

.page-title{
    font-size: 28px;
    font-weight: 700;
    color: #1e293b;
}

/* =========================
   SEARCH
========================= */

.search-box{
    max-width: 360px;
}

.search-box .form-control{
    height: 48px;
    border-radius: 12px;
    border: 1px solid #cbd5e1;
}

.search-box .form-control:focus{
    border-color: #2563eb;
    box-shadow: 0 0 0 0.15rem rgba(37,99,235,0.2);
}

/* Search Button */

.btn-search{
    background: linear-gradient(135deg,#1e3a8a,#2563eb);
    border: none;
    color: white;
    border-radius: 12px;
    width: 52px;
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
    border-radius: 20px;
    padding: 22px;
    box-shadow: 0 5px 18px rgba(0,0,0,0.06);
}

/* Table */

.table{
    margin-bottom: 0;
}

.table th{
    background: linear-gradient(135deg,#1e3a8a,#2563eb);
    color: white;
    border: none;
    vertical-align: middle;
    font-size: 14px;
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

    .page-header{
        flex-direction: column;
        align-items: start !important;
        gap: 15px;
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

    .page-title{
        font-size: 22px;
    }

    .table-card{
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

    <!-- Header -->
    <div class="page-header d-flex justify-content-between align-items-center">

        <div>

            <div class="page-title">

                <i class="fa-solid fa-folder-open text-primary"></i>
                Manage Letters

            </div>

            <small class="text-muted">

                View and manage all incoming office letters

            </small>

        </div>

        <!-- Search -->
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

    <!-- Table -->
    <div class="table-card">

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
                        <th>Branch</th>
                        <th>Status</th>
                        <th>Scan Copy</th>

                    </tr>

                </thead>

                <tbody>

                <?php
                $no = 1;

                while($row = mysqli_fetch_assoc($query)){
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

                        <td>

                            <?php echo $row['branch_name']; ?>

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

<!-- Footer -->
<?php include('../includes/footer.php'); ?>