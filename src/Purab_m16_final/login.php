<?php

use FontLib\Table\Type\loca;

session_start();
include("db_con.php");

$email_error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user_email = mysqli_real_escape_string($con, $_POST['user_email']);
    $user_pass  = mysqli_real_escape_string($con, $_POST['user_pass']);




    // check admin

    $sql_admin = "
    SELECT id_admin, nome,email, palavra_passe,role
    FROM admin
    WHERE email = '$user_email'
    LIMIT 1
";

    $res_admin = mysqli_query($con, $sql_admin);

    if (mysqli_num_rows($res_admin) === 1) {
        $admin = mysqli_fetch_assoc($res_admin);

        if ($admin["palavra_passe"] === $user_pass) {

            $_SESSION['admin_id'] = $admin['id_admin'];
            $_SESSION['admin_name'] = $admin['nome'];
            $_SESSION['role'] = $admin['role'];

            header('location: admin/dashboard.php');


            exit;
        }
    }

















    // Check user
    $sql = "SELECT id_cliente, email, palavra_passe 
            FROM cliente 
            WHERE email = '$user_email'  and status =1
            LIMIT 1";

    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        // Check password
        if ($user_pass == $row['palavra_passe']) {

            $_SESSION['user_id'] = $row['id_cliente'];
            $user_id = (int) $row['id_cliente'];

            //  Check if cart exists
            $result_cart = mysqli_query(
                $con,
                "SELECT id_carrinho FROM carrinho WHERE id_cliente = $user_id"
            );

            if (mysqli_num_rows($result_cart) > 0) {

                $row_cart = mysqli_fetch_assoc($result_cart);
                $_SESSION['cart'] = $row_cart['id_carrinho'];
            } else {

                // Create new cart
                mysqli_query(
                    $con,
                    "INSERT INTO carrinho (id_cliente, data_criacao) 
                     VALUES ($user_id, NOW())"
                );

                $_SESSION['cart'] = mysqli_insert_id($con);
            }

            header('Location: index.php');
            exit();
        } else {
            $email_error = "Senha incorreta.";
        }
    } else {
        $email_error = "Email não encontrado, ou U are temp banned";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PREY | Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sigmar&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100..900&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.scss">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.min.css">

    <style>
        body {
            background: url('./img/banner-login.jpg') no-repeat center center/cover;
            position: relative;
            min-height: 100vh;
        }


        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 0;
        }


        .container {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 90vh;
        }


        .card {
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 30px;
            width: 100%;
            max-width: 400px;
        }


        .form-label,
        .mt-3 a {
            color: white !important;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.2) !important;
            color: white !important;
            border: none;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }



        h1 {
            color: white !important;
        }
    </style>


</head>

<body>
    <?php include('navbar.php') ?>
    <div class="container mt-5">



        <div class="card p-5" style="border-radius: 20px;">
            <?php if ($email_error): ?>
                <div class="alert alert-danger">
                    <?php echo $email_error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <h1 class=" font mb-4 ">Login</h1>
                <div data-mdb-input-init class="form-outline mb-4">
                    <label class="form-label" for="user_email">Seu Email</label>
                    <input type="email" id="user_email" class="form-control form-control-lg" name="user_email" />

                </div>
                <div data-mdb-input-init class="form-outline mb-4">
                    <label class="form-label" for="user_pass">Senha</label>
                    <input type="password" id="user_pass" class="form-control form-control-lg" name="user_pass" />

                </div>

                <button type="submit" class="btn rounded-pill">Login</button>
                <p class="mt-3 text-light">Não tem account? <a href="sign_up.php">Register Aqui</a></p>
            </form>
        </div>


    </div>
</body>

</html>