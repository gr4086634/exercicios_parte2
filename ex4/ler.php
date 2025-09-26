<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ler Arquivo</title>
</head>
<body>
    <h2>Conteúdo do arquivo:</h2>
    <pre>
    <?php
    $arquivo = "frases.txt";

    if (file_exists($arquivo)) {
        $conteudo = file_get_contents($arquivo);
        echo htmlspecialchars($conteudo); 
    } else {
        echo "O arquivo não existe. Execute primeiro o 'gravar.php'.";
    }
    ?>
    </pre>
</body>
</html>
