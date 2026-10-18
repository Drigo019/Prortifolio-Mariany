<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <table border="1" style="width: 100%; height: 100%; margin-bottom: 20px; background-color: #f2f2f2;">
        <tr style="font-size: 24px; font-weight: bold; ">
            <td align="left" style="border: 0; width: 20px; margin-right: 10px;"> 
                <button onclick="window.location.href='inicio.html'" style="font-size: 16px; cursor: pointer;">Perfil</button>
            </td>
            <td align="center" style="border: 0;">
                <div>
                    Mariany Cristina
                </div>
            </td>
        </tr>
    </table>
    <div>
        <div>
            
            <main class="conteudo">
                <section class="galeria">
                    <p align="center" style="font-size: 20px; margin-bottom: 20px;">
                        Momentos especiais transformados em lembranças!
                    </p>
                    
                    <div class="layout_galeria">

                        <!-- Foto fixa à esquerda -->
                        <div class="foto fundo">
                            <img src="foto3.jpeg" alt="Foto de fundo" >
                        </div>

                        <!-- Fotos carregadas automaticamente da pasta -->
                        <div class="galeria_fotos">
                            <?php
                            $pasta = __DIR__ . '/fotos/';
                            $extensoes = ['jpg', 'jpeg', 'png', 'webp'];

                            if (is_dir($pasta)) {
                                $arquivos = scandir($pasta);
                                $quantidade = 0;

                                foreach ($arquivos as $arquivo) {
                                    if ($arquivo === '.' || $arquivo === '..') {
                                        continue;
                                    }

                                    $extensao = strtolower(
                                        pathinfo($arquivo, PATHINFO_EXTENSION)
                                    );

                                    if (
                                        in_array($extensao, $extensoes, true) &&
                                        is_file($pasta . $arquivo)
                                    ) {
                                        $url = 'fotos/' . rawurlencode($arquivo);

                                        echo '<div class="foto">';
                                        echo '<img src="' .
                                            htmlspecialchars($url, ENT_QUOTES, 'UTF-8') .
                                            '" alt="Fotografia do portfólio" loading="lazy">';
                                        echo '</div>';

                                        $quantidade++;
                                    }
                                }

                                if ($quantidade === 0) {
                                    echo '<p>Nenhuma foto encontrada na pasta.</p>';
                                }
                            } else {
                                echo '<p>A pasta de fotos não foi encontrada.</p>';
                            }
                            ?>
                        </div>

                    </div>

                </section>
            </main>
        </div>
    </div>
    <footer class="rodape">
        <div class="rodape_container">
            <!-- INFORMAÇÕES DO RESPONSÁVEL -->
            <div class="rodape_coluna">
                <h3>Responsável</h3>
                <p><strong>Nome:</strong> Mariany Cristina Guerra </p>
            </div>
            <!-- CONTATO -->
            <div class="rodape_coluna">
                <h3>Contato</h3>
                <p>📱 (19) 99118-1980 </p>
                <p>📧 guerramariany84@gmail.com </p>
            </div>   
        </div>
        <div class="rodape_inferior">
            <p>
                © 2026 Mariany Cristina. Todos os direitos reservados.
            </p>
        </div>
    </footer>
</body>
</html>