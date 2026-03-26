<?php
include('../db_con.php');
session_start();
use FontLib\Table\Type\post;

if(isset($_POST['add_cat'])){
    $id_cat = $_POST['id_cat'];
    $nome_cat = $_POST['nome_cat'];
    $desc_cat = $_POST['desc_cat'];
    $id_admin = $_SESSION['admin_id'];


    $add_cat_sql="INSERT INTO categoria (id_categoria, nome_categoria, descricao_categoria, id_admin )
    VALUES
    ('$id_cat', '$nome_cat' , '$desc_cat',  $id_admin)

    ";
    if(mysqli_query($con, $add_cat_sql)){
        echo "<script>alert('Categoria  adicionado com sucesso!'); window.location.href='manage_category.php';</script>";
        // header('Location: manage_category.php');
        exit();

    }


}
?>


<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PREY! | Adicionar cat</title>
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
            <a href="manage_category.php" class="btn btn-link text-muted p-0 text-decoration-none">
                <i class="bi bi-arrow-left"></i> Voltar à lista
            </a>
            <h2 class="fw-bold mt-2">Novo Category</h2>
        </div>



        <div class="row">
            <div class="col-lg-8 col-md-10">
                <form action="add_cat.php" method="post" enctype="multipart/form-data" class="p-5 shadow-sm">

                    <div class="mb-3">
                        <label for="id_cat" class="form-label fw-bold">ID do Categoria</label>
                        <input type="text" name="id_cat" id="id_cat" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="nome" class="form-label fw-bold">Nome do cat</label>
                        <input type="text" name="nome_cat" id="nome_cat" class="form-control" required>
                    </div>

                    

                    <div class="mb-3">
                        <label for="descricao" class="form-label fw-bold">Descrição</label>
                        <textarea name="desc_cat" id="descricao" class="form-control" rows="4"></textarea>
                    </div>

         

                   

                    <button type="submit" name="add_cat" class="btn btn-danger w-100 fw-bold py-2 small-font shadow-sm">
                        <i class="bi bi-plus-circle me-2"></i> Adicionar categoria
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    document.getElementById('imagem').onchange = function (evt) {
        const [file] = this.files;
        if (file) {
            const preview = document.getElementById('imagePreview');
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>