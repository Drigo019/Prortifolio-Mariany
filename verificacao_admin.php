<?php
session_start();
require_once "conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = $_POST['nome'] ?? '';
    $senha = $_POST['senha'] ?? '';

    // Pesquisa o usuário no banco de dados
    $sql = "SELECT * FROM usuario WHERE nome = ?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {

        $dados = $resultado->fetch_assoc();

        // Verifica a senha
        if (password_verify($senha, $dados['senha'])) {

            $_SESSION['admin_logado'] = true;
            $_SESSION['id_usuario'] = $dados['id'];

            session_regenerate_id(true);

            header("Location: admin.php");
            exit;

        } else {
            $erro = "Nome ou senha incorretos!";
        }

    } else {
        $erro = "Nome ou senha incorretos!";
    }

    $stmt->close();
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
                <input type="text" name="nome"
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