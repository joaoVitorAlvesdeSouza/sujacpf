
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once 'backend/conexao.php';

$sql = "SELECT * FROM clientes ORDER BY id DESC";
$stmt = $pdo->query($sql);
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Clientes - SujaCPF</title>
</head>
<body>

    <h1>Clientes cadastrados</h1>

    <?php if (count($clientes) > 0): ?>

        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Data de cadastro</th>
            </tr>

            <?php foreach ($clientes as $cliente): ?>
                <tr>
                    <td><?= htmlspecialchars($cliente['id']) ?></td>
                    <td><?= htmlspecialchars($cliente['nome']) ?></td>
                    <td><?= htmlspecialchars($cliente['email']) ?></td>
                    <td><?= htmlspecialchars($cliente['data_cadastro']) ?></td>
                </tr>
            <?php endforeach; ?>

        </table>

    <?php else: ?>

        <p>Nenhum cliente cadastrado.</p>

    <?php endif; ?>

</body>
</html>
