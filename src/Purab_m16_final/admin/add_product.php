<?php
session_start();
include("../db_con.php");
include("functions.php"); // Include the helper file

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch categories for the dropdown
$sql_cat = mysqli_query($con, "SELECT id_categoria, nome_categoria FROM categoria");
$error_msg = "";

if (isset($_POST['btn_save'])) {
    // 1. Collect and sanitize form data
   $id = mysqli_real_escape_string($con, strtoupper($_POST['id_produto']));
    $nome   = mysqli_real_escape_string($con, $_POST['nome']);
    $preco  = $_POST['preco'];
    $stock  = $_POST['stock'];
    $id_cat = $_POST['id_categoria'];
    $desc   = mysqli_real_escape_string($con, $_POST['descricao']);
    $admin_id = $_SESSION['admin_id'];



    

    // 2. Call the function to handle image upload
    $path_db = handleImageUpload($_FILES['imagem']);

    if ($path_db) {
        // 3. Insert into the 'produto' table
        $query_prod = "INSERT INTO produto (id_produto, nome, preco, stock, id_categoria, descricao_produto, id_admin) 
                       VALUES ('$id', '$nome', '$preco', '$stock', '$id_cat', '$desc', '$admin_id')";
        
        if (mysqli_query($con, $query_prod)) {
            // 4. Insert into the 'produto_imagem' table
            $query_img = "INSERT INTO produto_imagem (id_produto, caminho_imagem) 
                          VALUES ('$id', '$path_db')";
            
            if (mysqli_query($con, $query_img)) {
                echo "<script>alert('Produto adicionado com sucesso!'); window.location.href='manage_products.php';</script>";
                exit();
            } else {
                $error_msg = "Erro ao guardar imagem na base de dados: " . mysqli_error($con);
            }
        } else {
            $error_msg = "Erro ao guardar produto: " . mysqli_error($con);
        }
    } else {
        $error_msg = "Falha no upload da imagem. Por favor, verifique o ficheiro.";
    }
}
$last_product_id=mysqli_query($con,"SELECT id_produto 
FROM produto 
ORDER BY CAST(SUBSTRING(id_produto, 2) AS UNSIGNED) DESC LIMIT 1");

$last_product_id = mysqli_fetch_array($last_product_id);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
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
            <a href="manage_products.php" class="btn btn-link text-muted p-0 text-decoration-none">
                <i class="bi bi-arrow-left"></i> Voltar à lista
            </a>
            <h2 class="fw-bold mt-2">Novo Categoria</h2>
        </div>

        <?php if ($error_msg): ?>
            <div class="alert alert-danger shadow-sm"><?= $error_msg ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-8 col-md-10">
                <form action="add_product.php" method="post" enctype="multipart/form-data" class="p-5 shadow-sm">

                    <div class="mb-3">
                        <label for="id_produto" class="form-label fw-bold">ID do Produto</label>
                        <input type="text" name="id_produto" id="id_produto" class="form-control" placeholder=" Ultimo id= <?= $last_product_id['id_produto'] ?>"required>
                    </div>

                    <div class="mb-3">
                        <label for="nome" class="form-label fw-bold">Nome do Produto</label>
                        <input type="text" name="nome" id="nome" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="imagem" class="form-label fw-bold">Imagem do Produto</label>
                        <input type="file" name="imagem" id="imagem" class="form-control" accept="image/*" required>
                        <img id="imagePreview" src="#" alt="Pré-visualização">
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label fw-bold">Descrição</label>
                        <textarea name="descricao" id="descricao" class="form-control" rows="4"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="preco" class="form-label fw-bold">Preço (€)</label>
                            <input type="number" name="preco" id="preco" step="1" class="form-control" placeholder="0.00" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="stock" class="form-label fw-bold">Unidades em Stock</label>
                            <input type="number" name="stock" id="stock" class="form-control" placeholder="0" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="id_categoria" class="form-label fw-bold">Categoria</label>
                        <select name="id_categoria" id="id_categoria" class="form-select" required>
                            <option value="" disabled selected>-- Selecionar Categoria --</option>
                            <?php while ($cat = mysqli_fetch_array($sql_cat)): ?>
                                <option value="<?= $cat['id_categoria'] ?>"><?= $cat['nome_categoria'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <button type="submit" name="btn_save" class="btn btn-danger w-100 fw-bold py-2 shadow-sm">
                        <i class="bi bi-plus-circle me-2"></i> Adicionar Produto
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