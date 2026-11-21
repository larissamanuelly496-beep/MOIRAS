<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . "/conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: perfil.php");
    exit;
}

// Verificar token de segurança
$tokenEnviado = $_POST["csrf_token"] ?? "";
$tokenSalvo = $_SESSION["csrf_token"] ?? "";

if (
    !is_string($tokenEnviado) ||
    !is_string($tokenSalvo) ||
    $tokenSalvo === "" ||
    !hash_equals($tokenSalvo, $tokenEnviado)
) {
    exit("Solicitação inválida. Atualize a página e tente novamente.");
}

$usuarioId = (int) $_SESSION["usuario_id"];

$trabalhoId = filter_input(
    INPUT_POST,
    "trabalho_id",
    FILTER_VALIDATE_INT
);

if (!$trabalhoId || $trabalhoId <= 0) {
    header("Location: perfil.php");
    exit;
}

try {

    // Buscar somente trabalho pertencente ao usuário
    $consulta = $conexao->prepare(
        "SELECT foto
         FROM trabalhos
         WHERE id = :id
         AND usuario_id = :usuario_id
         LIMIT 1"
    );

    $consulta->execute([
        ":id" => $trabalhoId,
        ":usuario_id" => $usuarioId
    ]);

    $trabalho = $consulta->fetch(PDO::FETCH_ASSOC);

    if (!$trabalho) {
        exit("Trabalho não encontrado ou você não tem permissão para excluí-lo.");
    }

    // Excluir trabalho do banco de dados
    $exclusao = $conexao->prepare(
        "DELETE FROM trabalhos
         WHERE id = :id
         AND usuario_id = :usuario_id"
    );

    $exclusao->execute([
        ":id" => $trabalhoId,
        ":usuario_id" => $usuarioId
    ]);

    // Excluir foto do servidor, se estiver na pasta permitida
    $foto = ltrim((string) $trabalho["foto"], "/");

    if (
        strpos($foto, "uploads/trabalhos/") === 0 &&
        strpos($foto, "..") === false
    ) {
        $caminhoCompleto = __DIR__ . "/" . $foto;

        if (is_file($caminhoCompleto)) {
            unlink($caminhoCompleto);
        }
    }

    header("Location: perfil.php?excluido=1");
    exit;

} catch (PDOException $erro) {

    error_log("Erro ao excluir trabalho: " . $erro->getMessage());

    exit("Não foi possível excluir o trabalho. Tente novamente.");
}
