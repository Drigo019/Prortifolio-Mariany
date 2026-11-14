
<?php
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    if (empty($nome) || empty($descricao) || !isset($_FILES['foto'])) {
        die("Preencha todos os campos!");
    }

    $pasta = "fotos/";

    if (!is_dir($pasta)) {
        mkdir($pasta, 0775, true);
    }

    $arquivo = $_FILES['foto'];

    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        die("Erro ao enviar a imagem!");
    }

    // Verificar se é realmente uma imagem
    $tipo = getimagesize($arquivo['tmp_name']);

    if ($tipo === false) {
        die("O arquivo enviado não é uma imagem!");
    }

    $extensao = strtolower(
        pathinfo($arquivo['name'], PATHINFO_EXTENSION)
    );

    $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($extensao, $extensoesPermitidas)) {
        die("Formato não permitido!");
    }

    // Gerar nome único
    $nomeImagem = bin2hex(random_bytes(16)) . "." . $extensao;

    $caminho = $pasta . $nomeImagem;

    if (move_uploaded_file($arquivo['tmp_name'], $caminho)) {

        $sql = "INSERT INTO fotos (nome, descricao, imagem)
                VALUES (?, ?, ?)";

        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("sss", $nome, $descricao, $nomeImagem);

        if ($stmt->execute()) {
            echo "<script>
                alert('Foto cadastrada com sucesso!');
                window.location.href = 'admin.php';
            </script>";
        } else {
            unlink($caminho);
            echo "Erro ao cadastrar no banco de dados!";
        }

        $stmt->close();

    } else {
        echo "Não foi possível salvar a imagem!";
    }
}
?>
