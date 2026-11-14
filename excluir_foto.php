<?php
    require 'conexao.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'] ?? null;

        if ($id) {
            // Buscar o nome da imagem no banco de dados
            $sql = "SELECT imagem FROM fotos WHERE id = ?";
            $stmt = $conexao->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $foto = $resultado->fetch_assoc();

            if ($foto) {
                // Excluir a imagem do diretório
                $caminhoImagem = 'fotos/' . $foto['imagem'];
                if (file_exists($caminhoImagem)) {
                    unlink($caminhoImagem);
                }

                // Excluir o registro do banco de dados
                $sqlExcluir = "DELETE FROM fotos WHERE id = ?";
                $stmtExcluir = $conexao->prepare($sqlExcluir);
                $stmtExcluir->bind_param("i", $id);
                if ($stmtExcluir->execute()) {
                    echo "<script>
                        alert('Foto excluída com sucesso!');
                        window.location.href = 'admin.php';
                    </script>";
                } else {
                    echo "<script>
                        alert('Erro ao excluir a foto!');
                        window.location.href = 'admin.php';
                    </script>";
                }
            } else {
                echo "<script>
                    alert('Foto não encontrada!');
                    window.location.href = 'admin.php';
                </script>";
            }
        } else {
            echo "<script>
                alert('ID inválido!');
                window.location.href = 'admin.php';
            </script>";
        }
    } else {
        echo "<script>
            alert('Método inválido!');
            window.location.href = 'admin.php';
        </script>";
    }