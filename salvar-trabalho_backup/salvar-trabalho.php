<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . "/conexao.php";

// ==========================================
// VERIFICAR LOGIN
// ==========================================

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.html");
    exit;
}

// ==========================================
// ACEITAR SOMENTE POST
// ==========================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: adicionar-trabalho.php");
    exit;
}

// ==========================================
// RECEBER DADOS
// ==========================================

$usuario_id = (int) $_SESSION["usuario_id"];
$titulo = trim($_POST["titulo"] ?? "");
$categoria = trim($_POST["categoria"] ?? "");
$descricao = trim($_POST["descricao"] ?? "");

// ==========================================
// CATEGORIAS PERMITIDAS
// ==========================================

$categoriasPermitidas = [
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

// ==========================================
// VALIDAR CAMPOS
// ==========================================

if ($titulo === "" || $categoria === "") {
    exit("Preencha o título e selecione uma categoria.");
}

$tamanhoTitulo = function_exists("mb_strlen")
    ? mb_strlen($titulo, "UTF-8")
    : strlen($titulo);

$tamanhoDescricao = function_exists("mb_strlen")
    ? mb_strlen($descricao, "UTF-8")
    : strlen($descricao);

if ($tamanhoTitulo > 150) {
    exit("O título deve ter no máximo 150 caracteres.");
}

if ($tamanhoDescricao > 3000) {
    exit("A descrição deve ter no máximo 3000 caracteres.");
}

if (!in_array($categoria, $categoriasPermitidas, true)) {
    exit("Categoria inválida. Selecione uma das opções disponíveis.");
}

// ==========================================
// VERIFICAR SE A FOTO CHEGOU
// ==========================================

if (
    empty($_FILES) &&
    empty($_POST) &&
    !empty($_SERVER["CONTENT_LENGTH"])
) {
    exit("O envio ultrapassou o limite permitido pelo servidor. Tente uma foto menor.");
}

if (!isset($_FILES["foto"])) {
    exit("A foto não chegou ao servidor. Verifique o formulário.");
}

$foto = $_FILES["foto"];

// ==========================================
// IDENTIFICAR ERROS DE UPLOAD
// ==========================================

if ($foto["error"] !== UPLOAD_ERR_OK) {

    switch ($foto["error"]) {

        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            exit("A foto ultrapassou o limite permitido pelo servidor.");

        case UPLOAD_ERR_PARTIAL:
            exit("A foto foi enviada parcialmente. Tente novamente.");

        case UPLOAD_ERR_NO_FILE:
            exit("Você não selecionou nenhuma foto.");

        case UPLOAD_ERR_NO_TMP_DIR:
            exit("O servidor está sem a pasta temporária de uploads.");

        case UPLOAD_ERR_CANT_WRITE:
            exit("O servidor não conseguiu gravar a foto.");

        case UPLOAD_ERR_EXTENSION:
            exit("Uma configuração do servidor bloqueou o envio da foto.");

        default:
            exit("Erro desconhecido no envio da foto. Código: " . $foto["error"]);
    }
}

// ==========================================
// VERIFICAR ARQUIVO TEMPORÁRIO
// ==========================================

if (
    empty($foto["tmp_name"]) ||
    !is_uploaded_file($foto["tmp_name"])
) {
    exit("O arquivo enviado não é válido.");
}

// ==========================================
// VALIDAR TAMANHO DA FOTO
// ==========================================

$limiteFoto = 5 * 1024 * 1024;

if ($foto["size"] <= 0) {
    exit("O arquivo enviado está vazio.");
}

if ($foto["size"] > $limiteFoto) {
    exit("A foto deve ter no máximo 5 MB.");
}

// ==========================================
// VERIFICAR TIPO REAL DA IMAGEM
// ==========================================

$imagem = @getimagesize($foto["tmp_name"]);

if ($imagem === false) {
    exit("O arquivo enviado não é uma imagem válida.");
}

// ==========================================
// FORMATOS PERMITIDOS
// ==========================================

$tiposPermitidos = [
    IMAGETYPE_JPEG => "jpg",
    IMAGETYPE_PNG => "png",
    IMAGETYPE_WEBP => "webp"
];

$tipoImagem = $imagem[2];

if (!isset($tiposPermitidos[$tipoImagem])) {
    exit("Formato não permitido. Use JPG, PNG ou WEBP.");
}

// ==========================================
// CRIAR PASTA DE UPLOADS
// ==========================================

$pasta = __DIR__ . "/uploads/trabalhos/";

if (!is_dir($pasta)) {

    if (!mkdir($pasta, 0755, true) && !is_dir($pasta)) {
        exit("Não foi possível criar a pasta uploads/trabalhos.");
    }
}

if (!is_writable($pasta)) {
    exit("A pasta uploads/trabalhos não tem permissão para salvar imagens.");
}

// ==========================================
// GERAR NOME ÚNICO PARA A FOTO
// ==========================================

try {

    $nomeFoto = bin2hex(random_bytes(16))
        . "."
        . $tiposPermitidos[$tipoImagem];

} catch (Exception $erro) {

    error_log("Erro ao gerar nome da foto: " . $erro->getMessage());

    exit("Não foi possível preparar a imagem.");
}

$caminhoCompleto = $pasta . $nomeFoto;
$caminhoBanco = "uploads/trabalhos/" . $nomeFoto;

// ==========================================
// MOVER FOTO PARA A PASTA DEFINITIVA
// ==========================================

if (!move_uploaded_file($foto["tmp_name"], $caminhoCompleto)) {
    error_log("Falha ao mover a foto para: " . $caminhoCompleto);

    exit("Não foi possível salvar a foto no servidor. Verifique as permissões da pasta.");
}

// ==========================================
// SALVAR TRABALHO NO BANCO DE DADOS
// ==========================================

try {

    $sql = "INSERT INTO trabalhos
            (usuario_id, titulo, descricao, categoria, foto)
            VALUES
            (:usuario_id, :titulo, :descricao, :categoria, :foto)";

    $stmt = $conexao->prepare($sql);

    $stmt->execute([
        ":usuario_id" => $usuario_id,
        ":titulo" => $titulo,
        ":descricao" => $descricao,
        ":categoria" => $categoria,
        ":foto" => $caminhoBanco
    ]);

    // PUBLICAÇÃO REALIZADA COM SUCESSO
    header("Location: perfil.php?trabalho=salvo");
    exit;

} catch (PDOException $erro) {

    // REMOVER FOTO SE O BANCO NÃO SALVAR
    if (is_file($caminhoCompleto)) {
        unlink($caminhoCompleto);
    }

    error_log("Erro ao salvar trabalho: " . $erro->getMessage());

    exit("Não foi possível publicar o trabalho. Verifique os dados e tente novamente.");
}
