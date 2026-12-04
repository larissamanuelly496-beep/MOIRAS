
<?php
// IMPORTANTE: não coloque espaços ou linhas antes desta abertura PHP.

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Verificar se o usuário está conectado
if (empty($_SESSION["usuario_id"])) {
    header("Location: login.html");
    exit;
}

// Só aceitar requisições POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: perfil.php");
    exit;
}

// Conectar ao banco
require_once __DIR__ . "/conexao.php";

$usuarioId = (int) $_SESSION["usuario_id"];

// Validar token CSRF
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
    // Buscar os arquivos do usuário antes da exclusão
    $arquivos = [];

    $consultas = [
        "SELECT foto FROM perfis WHERE usuario_id = :id",
        "SELECT foto FROM trabalhos WHERE usuario_id = :id",
        "SELECT imagem FROM publicacoes WHERE usuario_id = :id"
    ];

    foreach ($consultas as $sql) {
        $consulta = $conexao->prepare($sql);
        $consulta->execute([":id" => $usuarioId]);

        $arquivos = array_merge(
            $arquivos,
            $consulta->fetchAll(PDO::FETCH_COLUMN)
        );
    }

    // Excluir a conta e os registros relacionados
    $conexao->beginTransaction();

    $consulta = $conexao->prepare(
        "DELETE FROM usuarios WHERE id = :id"
    );

    $consulta->execute([
        ":id" => $usuarioId
    ]);

    if ($consulta->rowCount() !== 1) {
        throw new Exception("Não foi possível localizar a conta.");
    }

    // Confirmar a exclusão no banco
    $conexao->commit();

    // Remover arquivos pertencentes ao usuário
    $diretorioUploads = realpath(__DIR__ . "/uploads");

    if ($diretorioUploads !== false) {
        foreach (array_unique($arquivos) as $arquivo) {
            if (empty($arquivo)) {
                continue;
            }

            $arquivo = str_replace("\\", "/", (string) $arquivo);
            $arquivo = ltrim($arquivo, "/");

            // Permitir somente arquivos dentro de uploads/
            if (
                strpos($arquivo, "uploads/") !== 0 ||
                preg_match('#(^|/)\.\.(/|$)#', $arquivo)
            ) {
                continue;
            }

            $caminho = realpath(__DIR__ . "/" . $arquivo);

            $prefixoSeguro = $diretorioUploads
                . DIRECTORY_SEPARATOR;

            if (
                $caminho !== false &&
                is_file($caminho) &&
                strpos($caminho, $prefixoSeguro) === 0
            ) {
                // Não interromper a exclusão por falha ao remover foto
                @unlink($caminho);
            }
        }
    }

    // Encerrar a sessão do usuário
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $parametros = session_get_cookie_params();

        setcookie(
            session_name(),
            "",
            [
                "expires" => time() - 42000,
                "path" => $parametros["path"],
                "domain" => $parametros["domain"],
                "secure" => $parametros["secure"],
                "httponly" => $parametros["httponly"],
                "samesite" => $parametros["samesite"] ?? "Lax"
            ]
        );
    }

    session_destroy();

    // Voltar para a página inicial
    header("Location: index.php?conta=excluida");
    exit;

} catch (Throwable $erro) {

    if ($conexao->inTransaction()) {
        $conexao->rollBack();
    }

    error_log(
        "Erro ao excluir conta: " . $erro->getMessage()
    );

    header("Location: perfil.php?erro=excluir");
    exit;
}
