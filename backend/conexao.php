
<?php

$banco = __DIR__ . '/../database/sujacpf.db';

try {
    $pdo = new PDO("sqlite:" . $banco);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}
