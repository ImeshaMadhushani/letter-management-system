<?php

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);

?>

<style>

/* =========================
   GLOBAL
========================= */

body{
    overflow-x: hidden;
}

/* =========================
   SIDEBAR
========================= */

.sidebar{
    width: 270px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1050;
    background: linear-gradient(180deg,#0f172a,#1e293b);
    overflow-y: auto;
    transition: all 0.3s ease;
    padding-top: 20px;
    box-shadow: 4px 0 15px rgba(0,0,0,0.08);
}

/* Logo */

.sidebar-logo{
    text-align: center;
    margin-bottom: 35px;
    padding: 10px;
}

.sidebar-logo i{
    font-size: 45px;
    color: #60a5fa;
    margin-bottom: 10px;
}

.sidebar-logo h4{
    color: white;
    font-weight: 700;
    margin: 0;
    font-size: 22px;
}

/* Sidebar Links */

.sidebar a{
    display: flex;
    align-items: center;
    gap: 12px;
    color: #cbd5e1;
    text-decoration: none;
    padding: 15px 25px;
    font-size: 15px;
    transition: 0.3s;
    border-left: 4px solid transparent;
}

.sidebar a i{
    width: 20px;
    text-align: center;
    font-size: 16px;
}

/* Hover */

.sidebar a:hover{
    background: rgba(255,255,255,0.08);
    color: white;
    border-left: 4px solid #3b82f6;
}

/* Active */

.sidebar a.active{
    background: rgba(255,255,255,0.08);
    color: white;
    border-left: 4px solid #3b82f6;
}

/* =========================
   MAIN CONTENT
========================= */

.main-content{
    margin-left: 270px;
    padding: 30px;
    transition: 0.3s;
}

/* =========================
   MOBILE TOGGLE
========================= */

.mobile-toggle{
    position: fixed;
    top: 15px;
    left: 15px;
    z-index: 1100;
    width: 46px;
    height: 46px;
    border: none;
    border-radius: 12px;
    background: #2563eb;
    color: white;
    font-size: 18px;
    display: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

/* =========================
   OVERLAY
========================= */

.sidebar-overlay{
    position: fixed;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.45);
    top: 0;
    left: 0;
    z-index: 1040;
    display: none;
}

/* =========================
   SCROLLBAR
========================= */

.sidebar::-webkit-scrollbar{
    width: 5px;
}

.sidebar::-webkit-scrollbar-thumb{
    background: rgba(255,255,255,0.2);
    border-radius: 10px;
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width: 991px){

    .sidebar{
        left: -270px;
    }

    .sidebar.show{
        left: 0;
    }

    .main-content{
        margin-left: 0;
        padding: 80px 20px 20px;
    }

    .mobile-toggle{
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sidebar-overlay.show{
        display: block;
    }
}

/* Small Devices */

@media(max-width: 576px){

    .sidebar{
        width: 250px;
    }

    .main-content{
        padding: 75px 15px 15px;
    }

    .sidebar-logo h4{
        font-size: 20px;
    }

    .sidebar a{
        font-size: 14px;
        padding: 14px 20px;
    }
}

</style>

<!-- =========================
     MOBILE TOGGLE
========================= -->

<button class="mobile-toggle" id="menu-toggle">

    <i class="fa-solid fa-bars"></i>

</button>

<!-- =========================
     SIDEBAR
========================= -->

<div class="sidebar" id="sidebar">

    <!-- Logo -->
    <div class="sidebar-logo">

        <i class="fa-solid fa-envelope-open-text"></i>

        <h4>Letter Management System</h4>
        <small style="color: #60a5fa; font-size: 12px;">Divisional Secretariet Rasnayakapura</small>

    </div>

    <!-- ADMIN MENU -->
    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){ ?>

        <a 
            href="../admin/dashboard.php"
            class="<?php if($current_page=='dashboard.php') echo 'active'; ?>"
        >

            <i class="fa-solid fa-house"></i>
            Dashboard

        </a>

        <a 
            href="../admin/add_letter.php"
            class="<?php if($current_page=='add_letter.php') echo 'active'; ?>"
        >

            <i class="fa-solid fa-file-circle-plus"></i>
            Add Letter

        </a>

        <a 
            href="../admin/letters.php"
            class="<?php if($current_page=='letters.php') echo 'active'; ?>"
        >

            <i class="fa-solid fa-folder-open"></i>
            Manage Letters

        </a>

        <a 
            href="../admin/add_branch.php"
            class="<?php if($current_page=='add_branch.php') echo 'active'; ?>"
        >

            <i class="fa-solid fa-building"></i>
            Add Branch

        </a>

        <a 
            href="../admin/users.php"
            class="<?php if($current_page=='users.php') echo 'active'; ?>"
        >

            <i class="fa-solid fa-users"></i>
            Manage Users

        </a>

    <?php } ?>

    <!-- BRANCH MENU -->
    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'branch'){ ?>

        <a 
            href="../branch/dashboard.php"
            class="<?php if($current_page=='dashboard.php') echo 'active'; ?>"
        >

            <i class="fa-solid fa-house"></i>
            Dashboard

        </a>

        <a 
            href="../branch/view_letters.php"
            class="<?php if($current_page=='view_letters.php') echo 'active'; ?>"
        >

            <i class="fa-solid fa-envelope-open-text"></i>
            View Letters

        </a>

    <?php } ?>

    <!-- LOGOUT -->
    <a href="../auth/logout.php">

        <i class="fa-solid fa-right-from-bracket"></i>
        Logout

    </a>

</div>

<!-- =========================
     OVERLAY
========================= -->

<div class="sidebar-overlay" id="sidebar-overlay"></div>

<!-- =========================
     SCRIPT
========================= -->

<script>

const toggleBtn = document.getElementById('menu-toggle');
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebar-overlay');

toggleBtn.addEventListener('click', () => {

    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');

});

overlay.addEventListener('click', () => {

    sidebar.classList.remove('show');
    overlay.classList.remove('show');

});

</script>