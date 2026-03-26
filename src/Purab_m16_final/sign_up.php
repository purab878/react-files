<?php
session_start();




?>





<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sigmar&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100..900&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Phudu:wght@300..900&display=swap" rel="stylesheet">

    <!-- CSS custom -->
    <link rel="stylesheet" href="style.scss">

    <!-- icones -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.min.css">

    <style>
        body {
            position: relative;
            background: url('./img/back-form.webp');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        .form-label {
            color: aliceblue !important;
            font-weight: 600;
            font-size: 20px;

        }

        input {
            background-color: transparent !important;
            border: 1px solid rgba(255, 255, 255, 0.8) !important;
            color: whitesmoke !important;

        }

        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: -1;
        }

        h1 {
            color: rgba(255, 255, 255, 0.8) !important;
        }

        .card {
            background: transparent !important;
            border: none;
            box-shadow: none;
        }

        .card {
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card-body {
            background: transparent !important;
        }
    </style>
</head>
<?php
include('navbar.php')
?>

<body>

    <section class=" bg-image m-5">

        <div class="mask d-flex align-items-center h-100 gradient-custom-3">
            <div class="container h-100">
                <div class="row d-flex justify-content-center align-items-center h-100">
                    <div class="col-12 col-md-9 col-lg-7 col-xl-6">
                        <div class="card" style="border-radius: 20px;">
                            <div class="card-body p-5">
                                <h1 class="text-uppercase text-center mb-5 title">Criar uma conta</h1>

                                <form method="post" action="new_user.php">

                                    <div data-mdb-input-init class="form-outline mb-4">
                                        <label class="form-label" for="user_name">Nome</label>
                                        <input type="text" id="user_name" class="form-control form-control-lg" name="user_name" required />

                                    </div>

                                    <div data-mdb-input-init class="form-outline mb-4">
                                        <label class="form-label" for="user_apelido">Apelido</label>
                                        <input type="text" id="user_apelido" class="form-control form-control-lg" name="user_apelido" required />

                                    </div>

                                    <div data-mdb-input-init class="form-outline mb-4">
                                        <label class="form-label" for="user_email">Seu Email</label>
                                        <input type="email" id="user_email" class="form-control form-control-lg" required name="user_email" />

                                    </div>

                                    <div data-mdb-input-init class="form-outline mb-4">
                                        <label class="form-label" for="user_tele">Telefone</label>
                                        <input type="phone" id="user_tele" required class="form-control form-control-lg" name="user_tele" />

                                    </div>

                                    <div data-mdb-input-init class="form-outline mb-4">
                                        <label class="form-label" for="user_pass">Senha</label>
                                        <input type="password" id="user_pass" class="form-control form-control-lg" required name="user_pass" />

                                    </div>



                                    <div class="d-flex justify-content-center">
                                        <button type="submit" name="set_new_user" class="btn rounded-pill">Registrar</button>
                                    </div>

                                    <p class="text-center  text-light mt-5 mb-0">Já tem uma conta?
                                        <a href="login.php" class="fw-bold text-body">
                                            <u class="text-light">Entre aqui</u>
                                        </a>
                                    </p>

                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
    include('footer.php')
    ?>

</body>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const registrationForm = document.querySelector("form");

        registrationForm.addEventListener("submit", function(event) {
            // Get all field values
            let firstName = document.querySelector("input[name='user_name']").value.trim();
            let lastName = document.querySelector("input[name='user_apelido']").value.trim();
            let email = document.querySelector("input[name='user_email']").value.trim();
            let phone = document.querySelector("input[name='user_tele']").value.trim();
            let password = document.querySelector("input[name='user_pass']").value;

            let errorMessage = "";

            // Validation Logic
            if (firstName === "" || lastName === "") {
                errorMessage = "Por favor, preencha o seu nome completo.";
            } else if (!/^\S+@\S+\.\S+$/.test(email)) {
                errorMessage = "Por favor, insira um endereço de email válido.";
            } else if (!/^\d{9,10}$/.test(phone)) {
                errorMessage = "O número de telefone deve conter apenas números (0-9 dígitos).";
            } else if (password === "") {
                errorMessage = "A senha é obrigatória.";
            } else if (password.length < 6) {
                errorMessage = "A senha deve ter pelo menos 6 caracteres.";
            }

            // If there's an error, stop the form from sending
            if (errorMessage !== "") {
                alert(errorMessage);
                event.preventDefault();
            }
        });
    });
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</html>