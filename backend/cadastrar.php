
<?php

require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/enviar_email.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido');
}

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');

if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('Preencha um nome e um e-mail válido.');
}

try {
    $sql = "INSERT INTO clientes (nome, email) VALUES (:nome, :email)";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nome' => $nome,
        ':email' => $email
    ]);

    // Envia o e-mail depois de salvar no banco
    enviarEmail($email, $nome);

    echo "Cadastro realizado com sucesso!";

} catch (PDOException $e) {

    if ($e->getCode() === '23000') {
        http_response_code(409);
        exit('Esse e-mail já está cadastrado.');
    }

    http_response_code(500);
    exit('Erro ao cadastrar cliente.');
}
