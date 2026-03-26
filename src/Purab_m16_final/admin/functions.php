<?php
function handleImageUpload($file) {
    if (isset($file) && $file['error'] === UPLOAD_ERR_OK) {
        $diretorio = "../img/";
        if (!is_dir($diretorio)) mkdir($diretorio, 0777, true);

        $nome_final = time() . "_" . basename($file['name']);
        $destino = $diretorio . $nome_final;

        if (move_uploaded_file($file['tmp_name'], $destino)) {
            return "img/" . $nome_final;
        }
    }
    return null;
}
?>