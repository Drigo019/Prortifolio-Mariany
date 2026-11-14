<?php
require 'conexao.php';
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
    <div align="center" style=" display: flex; min-height: 100vh; width: 100%;" > 
        <div align="left" style="border: 1px solid; min-height: 100vh; width: 70%">
            <div>
                <h2 align="center">Bem Vinda ao painel administrativo, Mariany Cristina!</h2>
                <p>
                    <button onclick="popupNovaFoto()">Nova Foto</button>
                </p>
            </div>
        </div>
        <div align="center" style="border: 1px solid; min-height: 100vh; width: 30%">
            <h1>Fotos:</h1>
            <?php
                $sql = "SELECT * FROM fotos ORDER BY id DESC";
                $resultado = mysqli_query($conexao, $sql);

                while ($foto = mysqli_fetch_assoc($resultado)) {
                ?>

                    <div style="border: 1px solid; padding: 10px; margin: 10px;">

                        <img src="fotos/<?php echo htmlspecialchars($foto['imagem']); ?>"
                            width="150">

                        <h3>
                            <?php echo htmlspecialchars($foto['nome']); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($foto['descricao']); ?>
                        </p>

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
                        <td colspan="2">
                            <input type="file" name="foto" accept="image/*" required>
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
                            <textarea name="descricao" rows="4" cols="40" required></textarea>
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
</body>
</html>
<script>
    function popupNovaFoto() {
        document.getElementById("novaFoto").style.display = "flex";
    }
    function fecharPopupNovaFoto() {
        document.getElementById("novaFoto").style.display = "none";
    }
</script>