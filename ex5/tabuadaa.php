<?php
function calcularTabuada($n) {
    $resultado = "";
    for ($i = 1; $i <= 10; $i++) {
        $linha = "$i x $n = " . ($i * $n) . "\n";
        $resultado .= $linha;
    }
    return $resultado;
}

if (isset($_POST['numero'])) {
    $numero = intval($_POST['numero']);
    $tabuada = calcularTabuada($numero);

    $arquivo = "tabuada.txt";

    file_put_contents($arquivo, $tabuada);

    echo "<h2>Tabuada do $numero</h2>";
    echo "<pre>" . file_get_contents($arquivo) . "</pre>";
} else {
    echo "Nenhum número foi enviado!";
}
?>