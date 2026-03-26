<?php
session_start();
include("db_con.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;

     
}

$user_id=$_SESSION['user_id'];
if (isset($_POST['update_profile'])) {
    $user_id = (int)$_SESSION['user_id'];
    $nome  = mysqli_real_escape_string($con, $_POST['nome']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $nif = mysqli_real_escape_string($con, $_POST['nif']);
   

    $sql = "
UPDATE cliente
SET nome = '$nome', email = '$email',nif='$nif'
WHERE id_cliente = $user_id
";

    if (mysqli_query($con, $sql)) {

        header("Location: profile.php?success=1");
        $_SESSION['profile_change_success']=1;
    } else {
        die("Erro atualizar perfil: " . mysqli_error($con));
    }
}



// updating the adderss
if (isset($_POST['update_address']) and isset($_SESSION['user_id'])) {
    $rua    = mysqli_real_escape_string($con, $_POST['rua']);
    $cidade = mysqli_real_escape_string($con, $_POST['cidade']);
    $postal = mysqli_real_escape_string($con, $_POST['postal']);
    $local  = mysqli_real_escape_string($con, $_POST['local']);
    $pais   = mysqli_real_escape_string($con, $_POST['pais']);


    echo $postal;


    $postal_sql = "INSERT IGNORE INTO codigo_postal_geral 
    (codigo_postal, cidade, localidade, pais)
    VALUES ('$postal', '$cidade', '$local', '$pais');
    
    ";
   

    $endereco_sql = "UPDATE endereco 
    set rua = '$rua',codigo_postal ='$postal'
    where id_cliente = $user_id
    
    ";

    if (mysqli_query($con,$postal_sql) and mysqli_query($con,$endereco_sql)) {
        $_SESSION['address_change_success']=1;
        header('Location: profile.php');
        exit();

    }
    else {
         $_SESSION['address_change_success']=0;
         header('Location: profile.php');
        exit();

        
    }
}
