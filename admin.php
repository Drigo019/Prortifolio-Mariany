<?php
require 'conexao.php';

ini_set('session.use_strict_mode', '1');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Strict'
]);

session_start();

if (
    !isset($_SESSION['admin_logado']) ||
    $_SESSION['admin_logado'] !== true
) {

    header("Location: verificacao_admin.php");
    exit;

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="painel_admin">
        <div class="topo_admin">
            <h2>Bem-vinda ao painel administrativo, Mariany Cristina!</h2>
            <div class="botoes_admin">
                <button type="button" onclick="popupNovaFoto()">
                    Nova Foto
                </button>
                <a href="sair_admin.php">
                    <button type="button">Sair</button>
                </a>
            </div>
        </div>
        <h1 class="titulo_admin">Fotos:</h1>
        <div class="lista_fotos_admin">
            <?php
                $sql = "SELECT * FROM fotos ORDER BY id DESC";
                $resultado = mysqli_query($conexao, $sql);

                while ($foto = mysqli_fetch_assoc($resultado)) {
                ?>
                    <div class="card_foto_admin">

                        <img
                            src="fotos/<?php echo htmlspecialchars($foto['imagem'], ENT_QUOTES, 'UTF-8'); ?>"
                            alt="Foto do portfólio"
                            onclick="ampliarImagem(this)"
                        >

                        <h3>
                            <?php echo htmlspecialchars($foto['nome']); ?>
                        </h3>
                        <p>
                            <?php echo htmlspecialchars($foto['descricao']); ?>
                        </p>
                        <form action="excluir_foto.php" method="post"
                            onsubmit="return confirm('Deseja realmente excluir esta foto?');">
                            <input type="hidden" name="id"
                                value="<?php echo (int)$foto['id']; ?>">
                            <button type="submit">Excluir</button>
                        </form>
                    </div>
                <?php
                }
                ?>
        </div>
    </div>
    <!-- POPUP NOVA FOTO -->
    <div id="novaFoto" class="modal_fundo">
        <div class="modal">
            <h2 align="center">Nova Foto</h2>
            <button type="button" class="btn_fechar" onclick="fecharPopupNovaFoto()">X</button>
            <form action="cadastrar_foto.php" method="post" enctype="multipart/form-data">
                <table>
                    <tr>
                        <td colspan="2" align="center">
                            <img id="previewFoto" src="" style="display:none; width:200px; height:200px; object-fit:cover; border-radius:10px; margin-bottom:10px;">
                            <br>
                            <input type="file" name="foto" id="foto" accept="image/*" onchange="mostrarFoto()" required>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Nome: 
                        </td>
                        <td>
                            <input type="text" name="nome" required>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Descrição:
                        </td>
                        <td>
                            <textarea name="descricao" rows="4" required></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" align="center">
                            <button  type="submit">Enviar</button>
                        </td>
                    </tr>
                </table>
            </form>
            <br>
        </div>
    </div>
    <!-- POPUP IMAGEM AMPLIADA -->
    <div id="imagemAmpliada" class="modal_imagem" onclick="fecharImagem()">
        <span class="fecharImagem">&times;</span>
        <img id="imagemGrande" onclick="event.stopPropagation()">
    </div>
    <script src="script.js"></script>
</body>
</html>
<script>
    function popupNovaFoto() {
        document.getElementById("novaFoto").style.display = "flex";
    }
    function fecharPopupNovaFoto() {
        document.getElementById("novaFoto").style.display = "none";
    }
    function mostrarFoto() {
    const arquivo = document.getElementById("foto").files[0];
    const preview = document.getElementById("previewFoto");

    if (arquivo) {
        preview.src = URL.createObjectURL(arquivo);
        preview.style.display = "block";
    } else {
        preview.src = "";
        preview.style.display = "none";
    }
}
</script>