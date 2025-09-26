<?php
$arquivo_json = 'usuarios.json';

if (file_exists($arquivo_json) && filesize($arquivo_json) > 0) {
    $conteudo_json = file_get_contents($arquivo_json);
    $usuarios = json_decode($conteudo_json, true);

    if ($usuarios === null || !is_array($usuarios)) {
        $usuarios = [];
    }
} else {
    $usuarios = [];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuários</title>
</head>
<body>
    <h1>Usuários Cadastrados</h1>
    <?php if (count($usuarios) > 0): ?>
        <ul>
            <?php foreach ($usuarios as $usuario): ?>
                <li>
                    <strong>ID:</strong> <?= $usuario['id']; ?> |
                    <strong>Nome:</strong> <?= htmlspecialchars($usuario['nome']); ?> |
                    <strong>Email:</strong> <?= htmlspecialchars($usuario['email']); ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Nenhum usuário cadastrado ainda.</p>
    <?php endif; ?>

    <br>
    <a href="index.html">Cadastrar novo usuário</a>
</body>
</html>