<?php
session_start();
include("../db_con.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
if(isset($_GET['update_cat_id'])){
    $cat_id=$_GET['update_cat_id'];


$sql_cat = mysqli_query($con,"SELECT * from categoria where id_categoria = '$cat_id'");

$cat=mysqli_fetch_assoc($sql_cat);

}


//    UPDATE cat
if (isset($_POST['btn_update'])) {
    $id_cat = $_POST['id_cat'];
    $nome_cat = $_POST['nome_cat'];
    $desc_cat = $_POST['desc_cat'];
    $id_admin = $_SESSION['admin_id'];

     $query_update = "
            UPDATE categoria SET
                nome_categoria = '$nome_cat',
                descricao_categoria = '$desc_cat'
              
            WHERE id_categoria = '$id_cat'
        ";

        if (mysqli_query($con, $query_update)) {
             echo "<script>
                alert('Categoria atualizado com sucesso!');
                window.location.href='manage_category.php';
            </script>";
            exit();

            


  
}
}
?>


<!DOCTYPE html>
<html lang="pt">
<hea    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PREY! | Adicionar Produto</title>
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
            <h2 class=" mt-2 font">Editar Category</h2>
        </div>



        <div class="row">
            <div class="col-lg-8 col-md-10">
                <form action="edit_cat.php" method="post" enctype="multipart/form-data" class="p-5 shadow-sm">

                    <div class="mb-3">
                        <label for="id_cat" class="form-label fw-bold">ID do Categoria</label>
                        <input type="read-only" name="id_cat" id="id_cat" value="<?= $cat['id_categoria'] ?>" class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="nome" class="form-label fw-bold">Nome do cat</label>
                        <input type="text" name="nome_cat" id="nome_cat" class="form-control" value="<?= $cat['nome_categoria'] ?>" required>
                    </div>

                    

                    <div class="mb-3">
    <label for="descricao" class="form-label fw-bold">Descrição</label>
    <textarea name="desc_cat" id="descricao" class="form-control" rows="4"><?= htmlspecialchars($cat['descricao_categoria']) ?></textarea>
</div>



         

                   

                    <button type="submit" name="btn_update" class="btn rounded-pill w-100 fw-bold py-2 shadow-sm small-font">
                        <i class="bi bi-plus-circle me-2"></i> Atualizar categoria
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


