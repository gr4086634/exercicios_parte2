<?php
function tabuadaDe10($n) {
    $resultado = "";
    for ($i = 1; $i <= $n; $i++) {
        $resultado .= "$i x 10 = " . ($i * 10) . "<br>";
    }
    return $resultado;
}

if (isset($_POST['numero'])) {
    $numero = intval($_POST['numero']);
    echo "<h2>Tabuada de 10 até $numero</h2>";
    echo tabuadaDe10($numero);
} else {
    echo "Nenhum número foi informado!";
}
?>