<?php

function procurarNome($nomeProcurado) {
    
    $nomes = ["Maria", "João", "Ana", "Pedro", "Carlos"];

    if (in_array(ucfirst(strtolower($nomeProcurado)), $nomes)) {
        return "O nome $nomeProcurado foi encontrado na lista.";
    } else {
        return "O nome $nomeProcurado não consta na lista.";
    }
}

if (isset($_POST['nome'])) {
    $nome = trim($_POST['nome']); 
    echo "<h2>Resultado</h2>";
    echo procurarNome($nome);
} else {
    echo "Nenhum nome foi enviado.";
}
?>