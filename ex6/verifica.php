<?php

function procurarNome($nomeProcurado) {
   
    $nomes = ["Maria", "João", "Ana", "Pedro", "Carlos"];

    foreach ($nomes as $nome) {
        if (strcasecmp($nomeProcurado, $nome) == 0) {
            return "O nome $nomeProcurado foi encontrado na lista.";
        }
    }

    return "O nome $nomeProcurado não consta na lista.";
}

if (isset($_POST['nome'])) {
    $nome = trim($_POST['nome']);
    echo "<h2>Resultado</h2>";
    echo procurarNome($nome);
} else {
    echo "Nenhum nome foi enviado!";
}
?>