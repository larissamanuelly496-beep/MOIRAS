<?php

session_start();
require_once __DIR__ . "/conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$usuarioId = (int) $_SESSION["usuario_id"];
$trabalhoId = filter_input(INPUT_POST, "trabalho_id", FILTER_VALIDATE_INT);
$texto = trim($_POST["texto"] ?? "");

if (!$trabalhoId || $texto === "" || mb_strlen($texto) > 1000) {
    header("Location: index.php");
    exit;
}

// Confere se o trabalho existe
$consulta = $conexao->prepare(
    "SELECT id FROM trabalhos WHERE id = :id"
);
$consulta->execute([":id" => $trabalhoId]);

if (!$consulta->fetch()) {
    header("Location: index.php");
    exit;
}

// Salva o comentário
$sql = "INSERT INTO comentarios
        (usuario_id, publicacao_id, texto)
        VALUES (:usuario_id, :publicacao_id, :texto)";

$stmt = $conexao->prepare($sql);

$stmt->execute([
    ":usuario_id" => $usuarioId,
    ":publicacao_id" => $trabalhoId,
    ":texto" => $texto
]);

header("Location: index.php#trabalho-" . $trabalhoId);
exit;
