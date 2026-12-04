
<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: perfil.php");
    exit;
}

require_once __DIR__ . "/conexao.php";

$usuarioId = (int) $_SESSION["usuario_id"];

$tokenRecebido = $_POST["csrf_token"] ?? "";
$tokenSessao = $_SESSION["csrf_token"] ?? "";

if (
    $tokenRecebido === "" ||
    $tokenSessao === "" ||
    !hash_equals($tokenSessao, $tokenRecebido)
) {
    http_response_code(403);
    exit("Solicitação inválida. Volte ao perfil e tente novamente.");
}

try {
    // Guardar as fotos antes de excluir os registros.
    $arquivos = [];

    $consulta = $conexao->prepare(
        "SELECT foto FROM perfis WHERE usuario_id = :id"
    );
    $consulta->execute([":id" => $usuarioId]);
    $arquivos = array_merge(
        $arquivos,
        $consulta->fetchAll(PDO::FETCH_COLUMN)
    );

    $consulta = $conexao->prepare(
        "SELECT foto FROM trabalhos WHERE usuario_id = :id"
    );
    $consulta->execute([":id" => $usuarioId]);
    $arquivos = array_merge(
        $arquivos,
        $consulta->fetchAll(PDO::FETCH_COLUMN)
    );

    $consulta = $conexao->prepare(
        "SELECT imagem FROM publicacoes WHERE usuario_id = :id"
    );
    $consulta->execute([":id" => $usuarioId]);
    $arquivos = array_merge(
        $arquivos,
        $consulta->fetchAll(PDO::FETCH_COLUMN)
    );

    // Excluir a conta. As relações CASCADE cuidam
    // dos perfis, trabalhos, curtidas, comentários,
    // publicações e seguidores relacionados.
    $conexao->beginTransaction();

    $consulta = $conexao->prepare(
        "DELETE FROM usuarios WHERE id = :id"
    );

    $consulta->execute([":id" => $usuarioId]);

    if ($consulta->rowCount() !== 1) {
        throw new Exception("Conta não encontrada.");
    }

    $conexao->commit();

    // Remover imagens pertencentes ao usuário,
    // somente se estiverem dentro de uploads.
    $diretorioUploads = realpath(__DIR__ . "/uploads");

    if ($diretorioUploads !== false) {
        foreach (array_unique($arquivos) as $arquivo) {
            $arquivo = ltrim(
                str_replace("\\", "/", (string) $arquivo),
                "/"
            );

            if (
                strpos($arquivo, "uploads/") !== 0 ||
                strpos($arquivo, "..") !== false
            ) {
                continue;
            }

            $caminho = realpath(__DIR__ . "/" . $arquivo);

            if (
                $caminho !== false &&
                is_file($caminho) &&
                strpos(
                    $caminho,
                    $diretorioUploads . DIRECTORY_SEPARATOR
                ) === 0
            ) {
                unlink($caminho);
            }
        }
    }

    // Encerrar a sessão.
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $parametros = session_get_cookie_params();

        setcookie(
            session_name(),
            "",
            time() - 42000,
            $parametros["path"],
            $parametros["domain"],
            $parametros["secure"],
            $parametros["httponly"]
        );
    }

    session_destroy();

    header("Location: index.php?conta=excluida");
    exit;

} catch (Throwable $erro) {

    if ($conexao->inTransaction()) {
        $conexao->rollBack();
    }

    error_log("Erro ao excluir conta: " . $erro->getMessage());

    header("Location: perfil.php?erro=excluir");
    exit;
}
