<?php
session_start();
include("../db_con.php");
include("functions.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch categories
$sql_cat = mysqli_query($con, "SELECT id_categoria, nome_categoria FROM categoria");

$error_msg = "";
$product = null;

/* ===============================
   LOAD PRODUCT DATA
================================ */
if (isset($_GET['update_id'])) {
    $update_id = mysqli_real_escape_string($con, $_GET['update_id']);

    $query = mysqli_query($con, "
        SELECT p.*, pi.caminho_imagem
        FROM produto p
        LEFT JOIN produto_imagem pi ON p.id_produto = pi.id_produto
        WHERE p.id_produto = '$update_id'
        LIMIT 1
    ");

    $product = mysqli_fetch_assoc($query);

    if (!$product) {
        header("Location: manage_products.php");
        exit();
    }
}

/* ===============================
   UPDATE PRODUCT
================================ */
if (isset($_POST['btn_update'])) {

    $id     = mysqli_real_escape_string($con, $_POST['id_produto']);
    $nome   = mysqli_real_escape_string($con, $_POST['nome']);
    $preco  = $_POST['preco'];
    $stock  = $_POST['stock'];
    $id_cat = $_POST['id_categoria'];
    $desc   = mysqli_real_escape_string($con, $_POST['descricao']);

    // Optional image upload
    $path_db = null;
    if (!empty($_FILES['imagem']['name'])) {
        $path_db = handleImageUpload($_FILES['imagem']);
        if (!$path_db) {
            $error_msg = "Falha no upload da imagem.";
        }
    }

    if (!$error_msg) {

        // Update product table
        $query_update = "
            UPDATE produto SET
                nome = '$nome',
                preco = '$preco',
                stock = '$stock',
                id_categoria = '$id_cat',
                descricao_produto = '$desc'
            WHERE id_produto = '$id'
        ";

        if (mysqli_query($con, $query_update)) {

            // Update image ONLY if new one uploaded
            if ($path_db) {

                $check_img = mysqli_query($con, "
                    SELECT * FROM produto_imagem WHERE id_produto = '$id'
                ");

                if (mysqli_num_rows($check_img) > 0) {
                    mysqli_query($con, "
                        UPDATE produto_imagem
                        SET caminho_imagem = '$path_db'
                        WHERE id_produto = '$id'
                    ");
                } else {
                    mysqli_query($con, "
                        INSERT INTO produto_imagem (id_produto, caminho_imagem)
                        VALUES ('$id', '$path_db')
                    ");
                }
            }

            echo "<script>
                alert('Produto atualizado com sucesso!');
                window.location.href='manage_products.php';
            </script>";
            exit();

        } else {
            $error_msg = "Erro ao atualizar produto: " . mysqli_error($con);
        }
    }
}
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
            <h2 class="fw-bold mt-2">Novo Produto</h2>
        </div>

        <?php if ($error_msg): ?>
            <div class="alert alert-danger shadow-sm"><?= $error_msg ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-8 col-md-10">
               <form action="edit_product.php" method="post" enctype="multipart/form-data" class="p-5 shadow-sm">

    <div class="mb-3">
        <label class="form-label fw-bold">ID do Produto</label>
        <input type="text" name="id_produto" class="form-control"
               value="<?= htmlspecialchars($product['id_produto']) ?>" readonly>
        <div class="form-text">O ID do produto não pode ser alterado.</div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Nome do Produto</label>
        <input type="text" name="nome" class="form-control"
               value="<?= htmlspecialchars($product['nome']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Imagem do Produto</label>
        <input type="file" name="imagem" id="imagem" class="form-control" accept="image/*">
        <img id="imagePreview"
             src="<?= $product['caminho_imagem'] ? '../'.$product['caminho_imagem'] : '#' ?>"
             style="<?= $product['caminho_imagem'] ? 'display:block' : 'display:none' ?>"
             class="mt-2 rounded" height="200">
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Descrição</label>
        <textarea name="descricao" class="form-control" rows="4"><?= htmlspecialchars($product['descricao_produto']) ?></textarea>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Preço (€)</label>
            <input type="number" name="preco" step="0.01" class="form-control"
                   value="<?= $product['preco'] ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Stock</label>
            <input type="number" name="stock" class="form-control"
                   value="<?= $product['stock'] ?>" required>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label fw-bold">Categoria</label>
        <select name="id_categoria" class="form-select" required>
            <?php while ($cat = mysqli_fetch_array($sql_cat)): ?>
                <option value="<?= $cat['id_categoria'] ?>"
                    <?= $cat['id_categoria'] == $product['id_categoria'] ? 'selected' : '' ?>>
                    <?= $cat['nome_categoria'] ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <button type="submit" name="btn_update" class="btn rounded-pill small-font  w-100 fw-bold py-2">
        <i class="bi bi-check-circle me-2"></i> Guardar Alterações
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



