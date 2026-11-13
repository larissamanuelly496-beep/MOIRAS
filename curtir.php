<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once "conexao.php";

// Verifica se o usuário está conectado
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.html");
    exit;
}

// Aceita somente requisições POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php#publicacoes");
    exit;
}

$usuario_id = (int) $_SESSION["usuario_id"];
$trabalho_id = filter_input(INPUT_POST, "trabalho_id", FILTER_VALIDATE_INT);

if (!$trabalho_id || $trabalho_id <= 0) {
    header("Location: index.php#publicacoes");
    exit;
}

try {
    // Confere se o trabalho existe
    $sql = "SELECT id FROM trabalhos WHERE id = :id";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([":id" => $trabalho_id]);

    if (!$stmt->fetch()) {
        exit("Trabalho não encontrado.");
    }

    // Verifica se o usuário já curtiu
    $sql = "SELECT id FROM curtidas
            WHERE usuario_id = :usuario_id
            AND publicacao_id = :publicacao_id";

    $stmt = $conexao->prepare($sql);
    $stmt->execute([
        ":usuario_id" => $usuario_id,
        ":publicacao_id" => $trabalho_id
    ]);

    $curtida = $stmt->fetch();

    if ($curtida) {
        // Se já curtiu, remove a curtida
        $sql = "DELETE FROM curtidas
                WHERE usuario_id = :usuario_id
                AND publicacao_id = :publicacao_id";

        $stmt = $conexao->prepare($sql);
        $stmt->execute([
            ":usuario_id" => $usuario_id,
            ":publicacao_id" => $trabalho_id
        ]);
    } else {
        // Se ainda não curtiu, registra a curtida
        $sql = "INSERT INTO curtidas (usuario_id, publicacao_id)
                VALUES (:usuario_id, :publicacao_id)";

        $stmt = $conexao->prepare($sql);
        $stmt->execute([
            ":usuario_id" => $usuario_id,
            ":publicacao_id" => $trabalho_id
        ]);
    }

    header("Location: index.php#publicacoes");
    exit;

} catch (PDOException $e) {
    error_log("Erro ao curtir trabalho: " . $e->getMessage());
    exit("Não foi possível registrar sua curtida. Tente novamente.");
}
