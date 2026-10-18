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
                    <p class="titulo_galeria" align="center">
                        Momentos especiais transformados em lembranças!
                    </p>
                    <table class="tabela_galeria">
                        <tbody>
                            <tr>
                                <!-- Foto grande: ocupa duas linhas -->
                                <td class="celula_foto_grande" rowspan="2">
                                    <img src="foto3.jpeg" alt="Foto de destaque">
                                </td>
                                <?php
                                $pasta = __DIR__ . '/fotos/';
                                $extensoes = ['jpg', 'jpeg', 'png', 'webp'];
                                $fotos = [];
                                if (is_dir($pasta)) {
                                    foreach (scandir($pasta) as $arquivo) {
                                        $extensao = strtolower(
                                            pathinfo($arquivo, PATHINFO_EXTENSION)
                                        );
                                        if (
                                            in_array($extensao, $extensoes, true) &&
                                            is_file($pasta . $arquivo)
                                        ) {
                                            $fotos[] = $arquivo;
                                        }
                                    }
                                }
                                // Primeiras 3 fotos na primeira linha
                                $primeiras = array_slice($fotos, 0, 3);
                                foreach ($primeiras as $arquivo) {
                                    $url = 'fotos/' . rawurlencode($arquivo);
                                    echo '<td class="celula_foto">';
                                    echo '<img src="' .
                                        htmlspecialchars($url, ENT_QUOTES, 'UTF-8') .
                                        '" alt="Foto do portfólio" loading="lazy">';
                                    echo '</td>';
                                }
                                // Completa a primeira linha se houver menos de 3 fotos
                                for ($i = count($primeiras); $i < 3; $i++) {
                                    echo '<td class="celula_vazia"></td>';
                                }
                                ?>
                            </tr>
                            <tr>
                                <?php
                                // Próximas 3 fotos na segunda linha
                                $segundas = array_slice($fotos, 3, 3);
                                foreach ($segundas as $arquivo) {
                                    $url = 'fotos/' . rawurlencode($arquivo);
                                    echo '<td class="celula_foto">';
                                    echo '<img src="' .
                                        htmlspecialchars($url, ENT_QUOTES, 'UTF-8') .
                                        '" alt="Foto do portfólio" loading="lazy">';
                                    echo '</td>';
                                }
                                for ($i = count($segundas); $i < 3; $i++) {
                                    echo '<td class="celula_vazia"></td>';
                                }
                                ?>
                            </tr>
                            <?php
                            // Demais fotos: quatro por linha, abaixo das primeiras
                            $restantes = array_slice($fotos, 6);
                            foreach (array_chunk($restantes, 4) as $linha) {
                                echo '<tr>';
                                foreach ($linha as $arquivo) {
                                    $url = 'fotos/' . rawurlencode($arquivo);
                                    echo '<td class="celula_foto">';
                                    echo '<img src="' .
                                        htmlspecialchars($url, ENT_QUOTES, 'UTF-8') .
                                        '" alt="Foto do portfólio" loading="lazy">';
                                    echo '</td>';
                                }
                                echo '</tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                    <?php if (empty($fotos)): ?>
                        <p>Nenhuma foto encontrada na pasta fotos.</p>
                    <?php endif; ?>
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