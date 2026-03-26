<?php
include('../db_con.php');
session_start();
use FontLib\Table\Type\post;

if(isset($_POST['add_admin'])){
 
    $nome_admin = $_POST['nome_admin'];
    $email_admin = $_POST['email_admin'];
    $pass_admin = password_hash($_POST['pass_admin'],PASSWORD_DEFAULT);
    


    $add_admin_sql="INSERT INTO admin (nome, email, palavra_passe,data_criacao)
    VALUES
    ('$nome_admin' , '$email_admin',  '$pass_admin',CURRENT_DATE);
    ";
    if(mysqli_query($con, $add_admin_sql)){
        echo "<script>alert('admin  adicionado com sucesso!'); window.location.href='manage_admin.php';</script>";
       
        exit();

    }


}
?>


<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PREY! | Adicionar admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../style.scss">
    <style>
        form { border: 2px solid #dee2e6; border-radius: 16px; background-color: #fff; }
        #imagePreview {
            max-width: 100%;
            height: 200px;
            object-fit: cover;
            display: none;
            border-radius: 8px;
            margin-top: 10px;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body class="bg-light">

<?php include("side-nav.php"); ?>

<main class="main-content p-4">
    <div class="container">
        <div class="mb-4">
            <a href="manage_admin.php" class="btn btn-link text-muted p-0 text-decoration-none">
                <i class="bi bi-arrow-left"></i> Voltar à lista
            </a>
            <h2 class="fw-bold mt-2">Novo adminegory</h2>
        </div>



        <div class="row">
            <div class="col-lg-8 col-md-10">
               <form action="add_admin.php" method="post" class="p-5 shadow-sm">



    <div class="mb-3">
        <label for="nome_admin" class="form-label fw-bold">Nome do Admin</label>
        <input type="text" name="nome_admin" id="nome_admin" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="email_admin" class="form-label fw-bold">Email</label>
        <input type="email" name="email_admin" id="email_admin" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="pass_admin" class="form-label fw-bold">Password</label>
        <input type="password" name="pass_admin" id="pass_admin" class="form-control" required>
    </div>

    <button type="submit" name="add_admin" class="btn btn-danger w-100 fw-bold py-2 small-font shadow-sm">
        <i class="bi bi-plus-circle me-2"></i> Adicionar Admin
    </button>
</form>

            </div>
        </div>
    </div>
</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>