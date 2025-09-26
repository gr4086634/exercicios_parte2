<?php
function calcularMedia($n1, $n2, $n3) {
    return ($n1 + $n2 + $n3) / 3;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $disciplina = $_POST['disciplina'];
    $nota1 = floatval($_POST['nota1']);
    $nota2 = floatval($_POST['nota2']);
    $nota3 = floatval($_POST['nota3']);

    $media = calcularMedia($nota1, $nota2, $nota3);

    echo "<h2>Resultado</h2>";
    echo "Nome: $nome <br>";
    echo "Disciplina: $disciplina <br>";
    echo "Média: " . number_format($media, 2, ',', '.');
}
?>