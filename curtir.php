<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . "/conexao.php";

header("Content-Type: application/json; charset=UTF-8");

function responder($dados, $status = 200) {
    http_response_code($status);
    echo json_encode($dados);
    exit;
}

// VERIFICAR LOGIN
if (!isset($_SESSION["usuario_id"])) {
    responder([
        "erro" => "Faça login para curtir."
    ], 401);
}

// ACEITAR SOMENTE POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    responder([
        "erro" => "Requisição inválida."
    ], 405);
}

$usuarioId = (int) $_SESSION["usuario_id"];

$trabalhoId = filter_input(
    INPUT_POST,
    "trabalho_id",
    FILTER_VALIDATE_INT
);

if (!$trabalhoId || $trabalhoId <= 0) {
    responder([
        "erro" => "Trabalho inválido."
    ], 400);
}

try {

    // VERIFICAR SE O TRABALHO EXISTE
    $stmt = $conexao->prepare(
        "SELECT id FROM trabalhos WHERE id = :id"
    );

    $stmt->execute([
        ":id" => $trabalhoId
    ]);

    if (!$stmt->fetch()) {
        responder([
            "erro" => "Trabalho não encontrado."
        ], 404);
    }

    // VERIFICAR SE JÁ EXISTE CURTIDA
    $stmt = $conexao->prepare(
        "SELECT id FROM curtidas
         WHERE usuario_id = :usuario_id
         AND publicacao_id = :publicacao_id"
    );




    $stmt->execute([
        ":usuario_id" => $usuarioId,
        ":publicacao_id" => $trabalhoId
    ]);

    $curtida = $stmt->fetch();

    if ($curtida) {

        // REMOVER CURTIDA
        $stmt = $conexao->prepare(
            "DELETE FROM curtidas
             WHERE usuario_id = :usuario_id
             AND publicacao_id = :publicacao_id"
        );



        
        $stmt->execute([
            ":usuario_id" => $usuarioId,
            ":publicacao_id" => $trabalhoId
        ]);

        $curtido = false;

    } else {

        // REGISTRAR CURTIDA
        $stmt = $conexao->prepare(
            "INSERT INTO curtidas
             (usuario_id, publicacao_id)
             VALUES (:usuario_id, :publicacao_id)"
        );

        $stmt->execute([
            ":usuario_id" => $usuarioId,
            ":publicacao_id" => $trabalhoId
        ]);

        $curtido = true;
    }

    // CONTAR CURTIDAS ATUALIZADAS
    $stmt = $conexao->prepare(
        "SELECT COUNT(*)
         FROM curtidas
         WHERE publicacao_id = :publicacao_id"
    );

    $stmt->execute([
        ":publicacao_id" => $trabalhoId
    ]);

    $total = (int) $stmt->fetchColumn();

    // RETORNAR RESULTADO PARA O JAVASCRIPT
    responder([
        "sucesso" => true,
        "curtido" => $curtido,
        "total" => $total
    ]);

} catch (PDOException $erro) {

    error_log(
        "Erro ao curtir trabalho: " . $erro->getMessage()
    );

    responder([
        "erro" => "Não foi possível registrar sua curtida."
    ], 500);
}
