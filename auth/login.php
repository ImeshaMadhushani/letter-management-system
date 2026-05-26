<?php
session_start();
include('../config/db.php');

$message = "";

// Login Process
if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);

    // Check User
    $query = mysqli_query($conn,"
    SELECT * FROM users
    WHERE username='$username'
    AND password='$password'
    ");

    if(mysqli_num_rows($query) > 0){

        $user = mysqli_fetch_assoc($query);

        // Sessions
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['role']      = $user['role'];
        $_SESSION['branch_id'] = $user['branch_id'];
        $_SESSION['username']  = $user['username'];

        // Redirect
        if($user['role'] == 'admin'){

            header("Location: ../admin/dashboard.php");

        }else{

            header("Location: ../branch/dashboard.php");
        }

        exit();

    }else{

        $message = "
        <div class='alert alert-danger'>
            Invalid Username or Password
        </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login - Letter Management System</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

/* Background */

body{
    margin: 0;
    padding: 0;
    min-height: 100vh;
    background: linear-gradient(135deg,#0f172a,#1e3a8a,#2563eb);
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Segoe UI', sans-serif;
}

/* Login Card */

.login-card{
    width: 100%;
    max-width: 430px;
    background: rgba(255,255,255,0.96);
    backdrop-filter: blur(10px);
    border-radius: 24px;
    padding: 40px;
    box-shadow: 0 12px 35px rgba(0,0,0,0.2);
    animation: fadeIn 0.5s ease;
}

/* Logo */

.logo{
    text-align: center;
    margin-bottom: 30px;
}

.logo-circle{
    width: 90px;
    height: 90px;
    margin: auto;
    border-radius: 50%;
    background: linear-gradient(135deg,#1e3a8a,#2563eb);
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 5px 18px rgba(37,99,235,0.4);
}

.logo-circle i{
    font-size: 42px;
    color: white;
}

.logo h2{
    margin-top: 18px;
    font-weight: 700;
    color: #1e293b;
}

.logo p{
    color: #64748b;
}

/* Form */

.form-label{
    font-weight: 600;
    color: #334155;
}

.form-control{
    height: 52px;
    border-radius: 14px;
    border: 1px solid #cbd5e1;
}

.form-control:focus{
    border-color: #2563eb;
    box-shadow: 0 0 0 0.15rem rgba(37,99,235,0.2);
}

/* Input Group */

.input-group-text{
    border-radius: 14px 0 0 14px;
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
}

/* Button */

.btn-login{
    height: 54px;
    border-radius: 14px;
    background: linear-gradient(135deg,#1e3a8a,#2563eb);
    border: none;
    font-size: 17px;
    font-weight: 600;
    transition: 0.3s;
}

.btn-login:hover{
    background: linear-gradient(135deg,#172554,#1d4ed8);
    transform: translateY(-1px);
}

/* Footer */

.footer-text{
    text-align: center;
    margin-top: 25px;
    color: #64748b;
    font-size: 14px;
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

<!-- Login Card -->
<div class="login-card">

    <!-- Logo -->
    <div class="logo">

        <div class="logo-circle">

            <i class="fa-solid fa-envelope-open-text"></i>

        </div>

        <h2>Letter Management</h2>

        <p>
            Divisional Secretariat Office
        </p>

    </div>

    <!-- Message -->
    <?php echo $message; ?>

    <!-- Login Form -->
    <form method="POST">

        <!-- Username -->
        <div class="mb-4">

            <label class="form-label">
                Username
            </label>

            <div class="input-group">

                <span class="input-group-text">

                    <i class="fa-solid fa-user"></i>

                </span>

                <input 
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Enter Username"
                    required
                >

            </div>

        </div>

        <!-- Password -->
        <div class="mb-4">

            <label class="form-label">
                Password
            </label>

            <div class="input-group">

                <span class="input-group-text">

                    <i class="fa-solid fa-lock"></i>

                </span>

                <input 
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter Password"
                    required
                >

            </div>

        </div>

        <!-- Login Button -->
        <button 
            type="submit"
            name="login"
            class="btn btn-primary btn-login w-100"
        >

            <i class="fa-solid fa-right-to-bracket"></i>
            Login to System

        </button>

    </form>

    <!-- Footer -->
    <div class="footer-text">

        © <?php echo date('Y'); ?>
        Divisional Secretariat Letter Management System

    </div>

</div>

</body>
</html>