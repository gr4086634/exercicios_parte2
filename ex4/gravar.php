<?php
$arquivo = "frases.txt";

$frases = "Primeira frase.\nSegunda frase.\nTerceira frase.";

file_put_contents($arquivo, $frases);

echo "Arquivo 'frases.txt' criado e frases gravadas com sucesso!";
?>