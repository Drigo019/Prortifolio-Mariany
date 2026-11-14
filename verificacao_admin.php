<?php
session_start();

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = $_POST['usuario'] ?? '';
    $senha = $_POST['senha'] ?? '';

    // Dados de acesso do administrador
    $usuario_correto = "admin";
    $senha_correta = "123456";

    if ($usuario === $usuario_correto && $senha === $senha_correta) {

        $_SESSION['admin_logado'] = true;

        header("Location: admin.php");
        exit;

    } else {
        $erro = "Nome ou senha incorretos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificação Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="perfil" align="center">

        <h1>Área do Administrador</h1>

        <form method="POST">

            <p>
                <input type="text" name="usuario"
                placeholder="Nome de usuário" required>
            </p>

            <p>
                <input type="password" name="senha"
                placeholder="Senha" required>
            </p>

            <p style="color: red;">
                <?php echo $erro; ?>
            </p>

            <button type="submit" class="botao_fotos">
                Entrar
            </button>

        </form>

    </div>

</body>
</html>