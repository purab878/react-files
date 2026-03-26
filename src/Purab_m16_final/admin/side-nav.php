<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("../db_con.php");


if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

$admin_name = $_SESSION["admin_name"];



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PREY! | Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../style.scss">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Sigmar&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --main-red: #cc0000;
            --bg-light: #f4f7fe;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            overflow-x: hidden;
        }

        /* --- Sidebar Styles --- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            background: #fff;
            border-right: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        li a {

            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif !important;
        }

        .brand-area {
            padding: 2rem 1.5rem;
            font-family: 'Sigmar', cursive;
            color: var(--main-red);
            font-size: 1.8rem;
            text-decoration: none;
            display: block;
        }

        .nav-link {
            color: #6c757d;
            padding: 0.8rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 8px;
            margin: 0.2rem 1rem;
            transition: 0.2s;
        }

    a.nav-link.blue:hover{
         color: #fcfcfc !important;    }

        .nav-link.active {
            font-weight: 600;
        }

  
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            transition: all 0.3s ease;
        }

    
        .stat-card {
            background: white;
            border: none;
            border-radius: 16px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

    
        @media (max-width: 991.98px) {
            .sidebar {
                left: calc(-1 * var(--sidebar-width));
            }

            .sidebar.active {
                left: 0;
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }

            .mobile-header {
                display: flex !important;
            }
        }

        .mobile-header {
            display: none;
            background: white;
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }

        button.btn.btn-white.bg-white.shadow-sm.rounded-pill.dropdown-toggle {
            color: black;
        }
    </style>
</head>

<body>
    

    <div class="mobile-header justify-content-between align-items-center sticky-top">
        <a class="brand-area p-0 m-0 fs-3" href="#">PREY!</a>
        <button class="btn btn-light" onclick="toggleSidebar()">
            <i class="bi bi-list fs-3"></i>
        </button>
    </div>

    <aside class="sidebar" id="mainSidebar">
        <a href="../index.php" class="brand-area">PREY!</a>

        <nav class="mt-4">
            <ul class="nav flex-column blue">
                <li><a class="nav-link  blue" href="dashboard.php"><i class="bi bi-grid-fill"></i> Dashboard</a></li>
                <li><a class="nav-link  blue" href="order.php"><i class="bi bi-card-list"></i> Encomenda</a></li>
                <li><a class="nav-link blue" href="manage_products.php"><i class="bi bi-box-seam"></i> Products</a></li>
                <li><a class="nav-link blue" href="manage_cliente.php"><i class="bi bi-people"></i> Clients</a></li>
                <li><a class="nav-link blue" href="manage_category.php"><i class="bi bi-tags"></i> Categories</a></li>
                <?php
                if ($_SESSION['role']==='super_admin') {
                    echo ' <li><a class="nav-link blue" href="manage_admin.php"><i class="bi bi-person-fill-gear"></i></i> Admins</a></li>';
                }
                ?>
                <li class="mt-4">
                    <hr class="mx-3">
                </li>
                <li><a class="nav-link " href="../log_out.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
        </nav>
    </aside>

    <main class="main-content">

        <header class=" d-lg-flex justify-content-between align-items-center mb-5">
            <div>
                <h3 class=" font blue mb-0">Visão geral</h3>
                <p class=" small font">Bem vindo, <?= $admin_name ?>!</p>
            </div>

            <div class="dropdown">
                <button class="btn btn-white bg-white shadow-sm rounded-pill  dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi text-danger bi-person-circle me-2 "></i> <span class="small-font"> <?= $admin_name ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="../profile.php small">My Account</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item text-danger small" href="../log_out.php">Logout</a></li>
                </ul>
            </div>
        </header>

       



   

    </main>

   


</body>
</html>