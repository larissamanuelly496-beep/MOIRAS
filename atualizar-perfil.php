<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.html");
    exit;
}

require_once __DIR__ . "/conexao.php";

$usuarioId = (int) $_SESSION["usuario_id"];

$nome = trim($_POST["nome"] ?? "");
$biografia = trim($_POST["biografia"] ?? "");
$especialidades = $_POST["especialidades"] ?? [];

$opcoesPermitidas = [
    "Crochê",
    "Tricô",
    "Bordado",
    "Costura",
    "Macramê",
    "Cerâmica",
    "Pintura",
    "Amigurumi",
    "Papelaria artesanal",
    "Sabonetes artesanais",
    "Velas artesanais",
    "Bijuterias e acessórios",
    "Reciclagem criativa",
    "Marcenaria artesanal",
    "Artesanato em madeira",
    "Artesanato em tecido"
];

if (!is_array($especialidades)) {
    $especialidades = [];
}

$especialidades = array_values(array_intersect(
    $opcoesPermitidas,
    $especialidades
));

$especialidadesTexto = implode(", ", $especialidades);
if ($nome === "" || mb_strlen($nome) > 100) {
    exit("Informe um nome válido com até 100 caracteres.");
}

try {
    $conexao->beginTransaction();

    // Atualizar nome do usuário
    $consulta = $conexao->prepare(
        "UPDATE usuarios SET nome = :nome WHERE id = :id"
    );

    $consulta->execute([
        ":nome" => $nome,
        ":id" => $usuarioId
    ]);

    // Verificar se o perfil já existe
    $consulta = $conexao->prepare(
        "SELECT id FROM perfis WHERE usuario_id = :id LIMIT 1"
    );

    $consulta->execute([":id" => $usuarioId]);
    $perfilExiste = $consulta->fetch(PDO::FETCH_ASSOC);

    if ($perfilExiste) {
        $consulta = $conexao->prepare(
            "UPDATE perfis SET biografia = :biografia, especialidades = :especialidades WHERE usuario_id = :id"
        );
    } else {
        $consulta = $conexao->prepare(
            "INSERT INTO perfis (usuario_id, biografia, especialidades)
 VALUES (:id, :biografia, :especialidades)"
        );
    }

  $consulta->execute([
    ":biografia" => $biografia,
    ":especialidades" => $especialidadesTexto,
    ":id" => $usuarioId
]);

    // Atualizar foto, caso uma nova tenha sido enviada
    if (
        isset($_FILES["foto"]) &&
        $_FILES["foto"]["error"] !== UPLOAD_ERR_NO_FILE
    ) {
        if ($_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {
            throw new Exception("Não foi possível enviar a foto.");
        }

        if ($_FILES["foto"]["size"] > 5 * 1024 * 1024) {
            throw new Exception("A foto deve ter no máximo 5 MB.");
        }

        $tipo = (new finfo(FILEINFO_MIME_TYPE))
            ->file($_FILES["foto"]["tmp_name"]);

        $tiposPermitidos = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp"
        ];

        if (!isset($tiposPermitidos[$tipo])) {
            throw new Exception("Use uma imagem JPG, PNG ou WEBP.");
        }

        $pasta = __DIR__ . "/uploads/perfis";

        if (!is_dir($pasta) && !mkdir($pasta, 0755, true)) {
            throw new Exception("Não foi possível criar a pasta de fotos.");
        }

        $arquivo = bin2hex(random_bytes(16)) . "." . $tiposPermitidos[$tipo];
        $destino = $pasta . "/" . $arquivo;

        if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $destino)) {
            throw new Exception("Não foi possível salvar a foto.");
        }

        $caminhoFoto = "uploads/perfis/" . $arquivo;

        $consulta = $conexao->prepare(
            "UPDATE perfis SET foto = :foto WHERE usuario_id = :id"
        );

        $consulta->execute([
            ":foto" => $caminhoFoto,
            ":id" => $usuarioId
        ]);
    }

    $conexao->commit();

    $_SESSION["usuario_nome"] = $nome;

    header("Location: perfil.php?sucesso=1");
    exit;

} catch (Throwable $erro) {
    if ($conexao->inTransaction()) {
        $conexao->rollBack();
    }

    error_log($erro->getMessage());
    http_response_code(500);
    echo "Não foi possível atualizar seu perfil. Verifique os dados e tente novamente.";
}
