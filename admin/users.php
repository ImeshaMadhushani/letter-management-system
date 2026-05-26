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
// CREATE USER
// =========================

if(isset($_POST['save'])){

    $username   = mysqli_real_escape_string($conn, $_POST['username']);
    $password   = $_POST['password'];
    $branch_id  = $_POST['branch_id'];

    // Validation
    if(empty($username) || empty($password) || empty($branch_id)){

        $message = "
        <div class='alert alert-danger'>
            All fields are required.
        </div>";

    }else{

        // Check Existing User
        $check = mysqli_query($conn,"
        SELECT * FROM users
        WHERE username='$username'
        ");

        if(mysqli_num_rows($check) > 0){

            $message = "
            <div class='alert alert-warning'>
                Username already exists.
            </div>";

        }else{

            // Encrypt Password
            $hashedPassword = md5($password);

            // Insert User
            $insert = mysqli_query($conn,"
            INSERT INTO users
            (
                username,
                password,
                role,
                branch_id
            )

            VALUES
            (
                '$username',
                '$hashedPassword',
                'branch',
                '$branch_id'
            )
            ");

            if($insert){

                $message = "
                <div class='alert alert-success'>
                    Branch User Created Successfully.
                </div>";

            }else{

                $message = "
                <div class='alert alert-danger'>
                    Database Error.
                </div>";
            }
        }
    }
}

// =========================
// LOAD BRANCHES
// =========================

$branches = mysqli_query($conn,"
SELECT * FROM branches
ORDER BY branch_name ASC
");

// =========================
// LOAD USERS
// =========================

$userList = mysqli_query($conn,"
SELECT users.*, branches.branch_name
FROM users
LEFT JOIN branches ON users.branch_id = branches.id
WHERE users.role='branch'
ORDER BY users.id DESC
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
   TITLE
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
    background: linear-gradient(135deg,#0f172a,#1e3a8a);
    padding: 28px 20px;
    color: white;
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

.form-control,
.form-select{
    height: 54px;
    border-radius: 14px;
    border: 1px solid #cbd5e1;
    font-size: 15px;
}

.form-control:focus,
.form-select:focus{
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
}

.table td{
    vertical-align: middle;
    font-size: 14px;
}

/* Badge */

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
}

@media(max-width:576px){

    .main-content{
        padding: 15px;
    }

    .page-title{
        font-size: 22px;
    }

    .custom-card-body{
        padding: 20px;
    }

    .form-control,
    .form-select{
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

        <!-- Title -->
        <div class="mb-4">

            <h2 class="page-title">

                <i class="fa-solid fa-users text-primary"></i>
                User Management

            </h2>

            <p class="page-subtitle">

                Create and manage branch user accounts professionally.

            </p>

        </div>

        <!-- Row -->
        <div class="row g-4">

            <!-- Add User -->
            <div class="col-xl-5 col-lg-6">

                <div class="custom-card">

                    <!-- Header -->
                    <div class="custom-card-header">

                        <h4 class="mb-0">

                            <i class="fa-solid fa-user-plus"></i>
                            Create Branch User

                        </h4>

                    </div>

                    <!-- Body -->
                    <div class="custom-card-body">

                        <!-- Message -->
                        <?php echo $message; ?>

                        <!-- Form -->
                        <form method="POST">

                            <!-- Username -->
                            <div class="mb-4">

                                <label class="form-label">

                                    Username

                                </label>

                                <input 
                                    type="text"
                                    name="username"
                                    class="form-control"
                                    placeholder="Enter Username"
                                    required
                                >

                            </div>

                            <!-- Password -->
                            <div class="mb-4">

                                <label class="form-label">

                                    Password

                                </label>

                                <input 
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Enter Password"
                                    required
                                >

                            </div>

                            <!-- Branch -->
                            <div class="mb-4">

                                <label class="form-label">

                                    Select Branch

                                </label>

                                <select 
                                    name="branch_id"
                                    class="form-select"
                                    required
                                >

                                    <option value="">
                                        -- Select Branch --
                                    </option>

                                    <?php while($b=mysqli_fetch_assoc($branches)){ ?>

                                    <option value="<?php echo $b['id']; ?>">

                                        <?php echo $b['branch_name']; ?>

                                    </option>

                                    <?php } ?>

                                </select>

                            </div>

                            <!-- Submit -->
                            <button 
                                type="submit"
                                name="save"
                                class="btn btn-save w-100"
                            >

                                <i class="fa-solid fa-floppy-disk"></i>
                                Create User

                            </button>

                        </form>

                    </div>

                </div>

            </div>

            <!-- User List -->
            <div class="col-xl-7 col-lg-6">

                <div class="custom-card">

                    <!-- Header -->
                    <div class="custom-card-header">

                        <h4 class="mb-0">

                            <i class="fa-solid fa-users"></i>
                            Branch Users

                        </h4>

                    </div>

                    <!-- Body -->
                    <div class="custom-card-body">

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead>

                                    <tr>

                                        <th>#</th>
                                        <th>Username</th>
                                        <th>Branch</th>

                                    </tr>

                                </thead>

                                <tbody>

                                <?php
                                $no = 1;

                                while($user=mysqli_fetch_assoc($userList)){
                                ?>

                                    <tr>

                                        <td>

                                            <?php echo $no++; ?>

                                        </td>

                                        <td>

                                            <i class="fa-solid fa-user text-primary"></i>

                                            <?php echo $user['username']; ?>

                                        </td>

                                        <td>

                                            <span class="branch-badge">

                                                <i class="fa-solid fa-building"></i>

                                                <?php echo $user['branch_name']; ?>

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