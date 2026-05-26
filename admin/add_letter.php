<?php
session_start();
include('../config/db.php');

// Admin Protection
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

$message = "";

// Save Letter
if(isset($_POST['save'])){

    $ref        = mysqli_real_escape_string($conn, $_POST['ref_no']);
    $subject    = mysqli_real_escape_string($conn, $_POST['subject']);
    $sender     = mysqli_real_escape_string($conn, $_POST['sender']);
    $method     = mysqli_real_escape_string($conn, $_POST['method']);
    $date       = $_POST['date'];
    $branch     = $_POST['branch'];
    $status     = "Pending";

    // File Upload
    $fileName = $_FILES['scan']['name'];
    $tmpName  = $_FILES['scan']['tmp_name'];

    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $allowed = ['jpg','jpeg','png','pdf'];

    // Validation
    if(empty($ref) || empty($subject) || empty($sender)){

        $message = "
        <div class='alert alert-danger'>
            All fields are required.
        </div>";

    }elseif(!in_array($ext, $allowed)){

        $message = "
        <div class='alert alert-warning'>
            Only JPG, PNG, PDF files allowed.
        </div>";

    }else{

        // Rename File
        $newFileName = time().'_'.$fileName;

        move_uploaded_file($tmpName,"../uploads/".$newFileName);

        // Insert Query
        $insert = mysqli_query($conn,"
        INSERT INTO letters
        (
            ref_no,
            subject,
            sender_name,
            received_method,
            received_date,
            branch_id,
            status,
            scan_copy
        )

        VALUES
        (
            '$ref',
            '$subject',
            '$sender',
            '$method',
            '$date',
            '$branch',
            '$status',
            '$newFileName'
        )
        ");

        if($insert){

            $message = "
            <div class='alert alert-success'>
                Letter Added Successfully.
            </div>";

        }else{

            $message = "
            <div class='alert alert-danger'>
                Database Error.
            </div>";
        }
    }
}

// Load Branches
$branches = mysqli_query($conn,"
SELECT * FROM branches
ORDER BY branch_name ASC
");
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
}

/* Header */

.custom-card-header{
    background: linear-gradient(135deg,#0f172a,#1e3a8a);
    padding: 30px 25px;
    color: white;
}

.custom-card-header h4{
    margin: 0;
    font-weight: 600;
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

textarea.form-control{
    height: auto;
}

.form-control:focus,
.form-select:focus{
    border-color: #2563eb;
    box-shadow: 0 0 0 0.15rem rgba(37,99,235,0.2);
}

/* Upload */

.upload-box{
    border: 2px dashed #cbd5e1;
    border-radius: 14px;
    padding: 22px;
    background: #f8fafc;
}

/* =========================
   BUTTON
========================= */

.btn-save{
    height: 56px;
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

    .custom-card-header{
        padding: 25px 20px;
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
}

</style>

<!-- Main Content -->
<div class="main-content">

    <div class="container-fluid">

        <!-- Title -->
        <div class="mb-4">

            <h2 class="page-title">

                <i class="fa-solid fa-envelope-open-text text-primary"></i>
                Add Incoming Letter

            </h2>

            <p class="page-subtitle">

                Register and assign incoming office letters professionally.

            </p>

        </div>

        <!-- Row -->
        <div class="row justify-content-center">

            <div class="col-xl-8 col-lg-9">

                <!-- Card -->
                <div class="custom-card">

                    <!-- Header -->
                    <div class="custom-card-header">

                        <h4>

                            <i class="fa-solid fa-file-circle-plus"></i>
                            Letter Registration Form

                        </h4>

                    </div>

                    <!-- Body -->
                    <div class="custom-card-body">

                        <!-- Message -->
                        <?php echo $message; ?>

                        <!-- Form -->
                        <form method="POST" enctype="multipart/form-data">

                            <div class="row">

                                <!-- Ref -->
                                <div class="col-md-6 mb-4">

                                    <label class="form-label">
                                        Reference Number
                                    </label>

                                    <input 
                                        type="text"
                                        name="ref_no"
                                        class="form-control"
                                        placeholder="Enter Reference Number"
                                        required
                                    >

                                </div>

                                <!-- Date -->
                                <div class="col-md-6 mb-4">

                                    <label class="form-label">
                                        Received Date
                                    </label>

                                    <input 
                                        type="date"
                                        name="date"
                                        class="form-control"
                                        required
                                    >

                                </div>

                            </div>

                            <!-- Subject -->
                            <div class="mb-4">

                                <label class="form-label">
                                    Subject
                                </label>

                                <textarea 
                                    name="subject"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Enter Letter Subject"
                                    required
                                ></textarea>

                            </div>

                            <!-- Sender -->
                            <div class="mb-4">

                                <label class="form-label">
                                    Sender Name
                                </label>

                                <input 
                                    type="text"
                                    name="sender"
                                    class="form-control"
                                    placeholder="Enter Sender Name"
                                    required
                                >

                            </div>

                            <div class="row">

                                <!-- Method -->
                                <div class="col-md-6 mb-4">

                                    <label class="form-label">
                                        Received Method
                                    </label>

                                    <select 
                                        name="method"
                                        class="form-select"
                                    >

                                        <option>Email</option>
                                        <option>Registered Post</option>
                                        <option>Courier</option>
                                        <option>Hand Delivery</option>

                                    </select>

                                </div>

                                <!-- Branch -->
                                <div class="col-md-6 mb-4">

                                    <label class="form-label">
                                        Assign Branch
                                    </label>

                                    <select 
                                        name="branch"
                                        class="form-select"
                                    >

                                        <?php while($b=mysqli_fetch_assoc($branches)){ ?>

                                        <option value="<?php echo $b['id']; ?>">

                                            <?php echo $b['branch_name']; ?>

                                        </option>

                                        <?php } ?>

                                    </select>

                                </div>

                            </div>

                            <!-- Upload -->
                            <div class="mb-4">

                                <label class="form-label">
                                    Upload Scan Copy
                                </label>

                                <div class="upload-box">

                                    <input 
                                        type="file"
                                        name="scan"
                                        class="form-control"
                                        required
                                    >

                                    <small class="text-muted">

                                        Allowed Files: JPG, PNG, PDF

                                    </small>

                                </div>

                            </div>

                            <!-- Submit -->
                            <button 
                                type="submit"
                                name="save"
                                class="btn btn-save w-100"
                            >

                                <i class="fa-solid fa-floppy-disk"></i>
                                Save Letter

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Footer -->
<?php include('../includes/footer.php'); ?>