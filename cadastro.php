<?php
include 'conexao.php';
session_start();

$cadastroSucesso = false; // flag pra saber se o cadastro funcionou

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $senha = $_POST["senha"];

    $senha_hashed = password_hash($senha, PASSWORD_DEFAULT);

    $sql_insercao = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
    $stmt = $conexao->prepare($sql_insercao);
    $stmt->bind_param("sss", $nome, $email, $senha_hashed);

    if ($stmt->execute()) {
        $cadastroSucesso = true; // sucesso!
    } else {
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Erro!',
                    text: 'Erro ao cadastrar usuário: " . addslashes($conexao->error) . "',
                    confirmButtonColor: '#3085d6'
                });
              </script>";
    }

    $stmt->close();
    $conexao->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HostCenter - Cadastrar</title>
    <link rel="shortcut icon" href="img/hostcenter-icon.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100..900&family=Plus+Jakarta+Sans:wght@200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/login.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="body-cadastro">
    <section class="secao-cadastro">
        <a href="login.php" class="botao-voltar">
            <i class="fas fa-arrow-left"></i> Voltar
        </a>
        <div class="box-cadastro">
            <img class="logo_login" src="./img/nexa_logo_branca-removebg-preview.png" alt="Logo Nexa">
            <form action="" method="POST">
                <h1>Cadastre-se</h1>
                <label for="nome">Nome</label>
                <input class="inserir" type="text" name="nome" required>

                <label for="email">Email</label>
                <input class="inserir" type="email" name="email" required>

                <label for="senha">Senha</label>
                <input class="inserir" id="senha-campo" type="password" name="senha" required>
                <div id='mostrar2'>
                    <input type='checkbox' onclick='mostrarSenha()'> Mostrar senha
                </div>

                <button id="botao-cadastrar" type="submit">Cadastrar</button>

                <p class="celular2">Já possui uma conta? <a href="./login.php">Entrar</a></p>
            </form>
        </div>
    </section>

    <script>
        function mostrarSenha() {
            var x = document.getElementById("senha-campo");
            x.type = (x.type === "password") ? "text" : "password";
        }

        <?php if ($cadastroSucesso): ?>
            Swal.fire({
                icon: 'success',
                title: 'Cadastro realizado!',
                text: 'Seu cadastro foi concluído com sucesso!',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Ir para o login'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "login.php";
                }
            });
        <?php endif; ?>
    </script>
</body>

</html>
