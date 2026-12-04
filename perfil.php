<?php
// Não coloque espaços ou caracteres antes desta linha.

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Verificar se o usuário está conectado
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.html");
    exit;
}

require_once __DIR__ . "/conexao.php";

$usuarioId = (int) $_SESSION["usuario_id"];

// Token de segurança
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION["csrf_token"];

// Dados do usuário
$nomeOriginal = $_SESSION["usuario_nome"] ?? "Artesão";
$nome = htmlspecialchars($nomeOriginal, ENT_QUOTES, "UTF-8");

$email = htmlspecialchars(
    $_SESSION["usuario_email"] ?? "",
    ENT_QUOTES,
    "UTF-8"
);

// Função para proteger textos exibidos na página
function escapar($valor) {
    return htmlspecialchars(
        (string) $valor,
        ENT_QUOTES,
        "UTF-8"
    );
}

// CARREGAR DADOS DO PERFIL
$caminhoFoto = "";
$biografia = "";
$especialidadesPerfil = [];

try {
    $consulta = $conexao->prepare(
        "SELECT foto, biografia, especialidades
         FROM perfis
         WHERE usuario_id = :usuario_id
         LIMIT 1"
    );

    $consulta->execute([
        ":usuario_id" => $usuarioId
    ]);

    $perfil = $consulta->fetch(PDO::FETCH_ASSOC);

    if ($perfil) {
        $biografia = $perfil["biografia"] ?? "";

        $especialidadesPerfil = array_filter(
            array_map(
                "trim",
                explode(",", $perfil["especialidades"] ?? "")
            )
        );

        if (!empty($perfil["foto"])) {
            $arquivoFoto = __DIR__ . "/" . $perfil["foto"];

            if (is_file($arquivoFoto)) {
                $caminhoFoto = $perfil["foto"];
            }
        }
    }

} catch (PDOException $erro) {
    error_log("Erro ao carregar perfil: " . $erro->getMessage());
}



// INICIAL PARA PERFIL SEM FOTO
$nomeLimpo = trim($nomeOriginal);

$inicial = function_exists("mb_substr")
    ? mb_strtoupper(
        mb_substr($nomeLimpo, 0, 1, "UTF-8"),
        "UTF-8"
    )
    : strtoupper(substr($nomeLimpo, 0, 1));

if ($inicial === "") {
    $inicial = "M";
}

$inicialSegura = escapar($inicial);

// CARREGAR TRABALHOS DO USUÁRIO
$trabalhos = [];

try {
    $consultaTrabalhos = $conexao->prepare(
        "SELECT id, titulo, descricao, categoria, foto, criado_em
         FROM trabalhos
         WHERE usuario_id = :usuario_id
         ORDER BY criado_em DESC, id DESC"
    );

    $consultaTrabalhos->execute([
        ":usuario_id" => $usuarioId
    ]);

    $trabalhos = $consultaTrabalhos->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $erro) {
    error_log("Erro ao carregar trabalhos: " . $erro->getMessage());
}

// VALIDAR CAMINHO DA FOTO DO TRABALHO
function caminhoFotoTrabalho($foto) {
    $caminho = ltrim((string) $foto, "/");

    

    if (
        strpos($caminho, "uploads/trabalhos/") !== 0 ||
        strpos($caminho, "..") !== false
    ) {
        return "";
    }

    if (!is_file(__DIR__ . "/" . $caminho)) {
        return "";
    }

    return $caminho;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Meu Perfil | MOIRAS</title>

    <link rel="stylesheet" href="style.css">

    <style>

        /* BOTÃO ADICIONAR TRABALHO */
        .lista-categorias {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 25px;
        }

        .botao-adicionar-trabalho {
            display: inline-block;
            padding: 12px 22px;
            border: none;
            border-radius: 25px;
            background: #603080;
            color: white;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.3s;
        }

        .botao-adicionar-trabalho:hover {
            background: #7945a0;
        }

        /* TRABALHOS PUBLICADOS */
        .lista-trabalhos-publicados {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
            margin-top: 30px;
            text-align: left;
        }

        .cartao-trabalho {
            overflow: hidden;
            background: #392b42;
            color: #f5e8f7;
            border: 1px solid #795b8c;
            border-radius: 18px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, .2);
        }

        .foto-trabalho {
            display: block;
            width: 100%;
            height: 230px;
            object-fit: contain;
            object-position: center;
            background: #241f25;
        }

        .informacoes-trabalho {
            padding: 18px;
        }

        .informacoes-trabalho h3 {
            margin-top: 12px;
            color: #e7c9ff;
        }

        .categoria-trabalho {
            display: inline-block;
            padding: 6px 12px;
            background: #51405d;
            color: #e7c9ff;
            border-radius: 18px;
            font-size: 13px;
        }

        .descricao-trabalho {
            color: #f0e5f5;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        /* MENSAGEM SEM TRABALHOS */
        .mensagem-sem-trabalhos {
            margin: 30px 0;
            padding: 25px;
            background: #392b42;
            color: #f5e8f7;
            border: 1px dashed #a879c9;
            border-radius: 18px;
        }

        /* MENSAGENS DE STATUS */
        .mensagem-status {
            margin: 20px auto;
            padding: 12px;
            max-width: 600px;
            border-radius: 10px;
            background: #392b42;
            color: #e7c9ff;
        }

        /* EXCLUIR TRABALHO */
        .formulario-excluir {
            margin-top: 15px;
        }

        .botao-excluir-trabalho {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 20px;
            background: #a83250;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .botao-excluir-trabalho:hover {
            background: #85243e;
        }

        /* EDITAR PERFIL */
        #editar-perfil {
            display: inline-block;
            padding: 11px 25px;
            margin: 12px 8px;
            background: #D8C4E8;
            color: #4B2863;
            border: 1px solid #A879C9;
            border-radius: 25px;
            font-weight: bold;
            text-decoration: none;
            transition: .3s;
        }

        #editar-perfil:hover {
            background: #A879C9;
            color: white;
            transform: translateY(-2px);
        }

        /* EXCLUIR CONTA */
        .botao-excluir-conta {
            display: inline-block;
            padding: 11px 22px;
            margin: 12px 8px;
            border: none;
            border-radius: 25px;
            background: #a83250;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: .3s;
        }

        .botao-excluir-conta:hover {
            background: #85243e;
        }

        .formulario-excluir-conta {
            display: inline-block;
        }
    </style>

</head>

<body>

    <header>
        <h1>MOIRAS</h1>
        <p>Arte feita à mão, histórias compartilhadas.</p>
    </header>

    <nav class="menu">
        <a href="index.php">Início</a>
        <a href="index.php#explorar">Explorar</a>
        <a href="perfil.php">Meu perfil</a>
    </nav>

    <main class="pagina-perfil">

        <!-- PERFIL DO USUÁRIO -->
        <section class="cabecalho-perfil">

            <div class="area-foto-perfil">

                <?php if ($caminhoFoto !== ""): ?>

                    <img
                        src="<?= escapar($caminhoFoto) ?>"
                        alt="Foto de perfil de <?= escapar($nomeOriginal) ?>"
                        class="foto-perfil"
                        id="imagem-perfil"
                    >

                <?php else: ?>

                    <div
                        class="foto-perfil foto-sem-imagem"
                        id="imagem-perfil"
                        role="img"
                        aria-label="Perfil sem foto"
                    >
                        <span><?= $inicialSegura ?></span>
                    </div>

                <?php endif; ?>



            </div>

            <h2><?= $nome ?></h2>

            <p class="usuario-perfil">
                <?= $email ?>
            </p>

            <p class="bio-perfil">
                <?= escapar(
                    $biografia ?: "Conte um pouquinho sobre você e suas criações!"
                ) ?>
            </p>

            <div class="especialidades">

                <?php if (!empty($especialidadesPerfil)): ?>

                    <?php foreach ($especialidadesPerfil as $especialidade): ?>

                        <span><?= escapar($especialidade) ?></span>

                    <?php endforeach; ?>

                <?php else: ?>

                    <span>Nenhuma especialidade selecionada</span>

                <?php endif; ?>

            </div>

            <a href="editar-perfil.php" id="editar-perfil">
                Editar perfil
            </a>

            <form
                action="excluir-conta.php"
                method="POST"
                class="formulario-excluir-conta"
                onsubmit="return confirm('Tem certeza que deseja excluir sua conta? Essa ação não poderá ser desfeita.');"
            >
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= escapar($csrfToken) ?>"
                >

                <button type="submit" class="botao-excluir-conta">
                    Excluir minha conta
                </button>
            </form>

        </section>

        <!-- MEUS TRABALHOS -->
        <section class="trabalhos-perfil">

            <h2>Meus trabalhos</h2>

            <p>
                Compartilhe suas criações e mostre ao mundo
                a beleza da sua arte feita à mão!
            </p>

            <!-- MENSAGEM DE PUBLICAÇÃO -->
            <?php if (
                isset($_GET["trabalho"]) &&
                $_GET["trabalho"] === "salvo"
            ): ?>

                <p class="mensagem-status" role="status">
                    Seu trabalho foi publicado com sucesso! 💜
                </p>

            <?php endif; ?>

            <!-- MENSAGEM DE EXCLUSÃO -->
            <?php if (
                isset($_GET["excluido"]) &&
                $_GET["excluido"] === "1"
            ): ?>

                <p class="mensagem-status" role="status">
                    Trabalho excluído com sucesso! 💜
                </p>

            <?php endif; ?>

            <!-- MENSAGEM DE ERRO NA EXCLUSÃO DA CONTA -->
            <?php if (
                isset($_GET["erro"]) &&
                $_GET["erro"] === "excluir"
            ): ?>

                <p class="mensagem-status" role="alert">
                    Não foi possível excluir sua conta. Tente novamente.
                </p>

            <?php endif; ?>

            <!-- BOTÃO PARA ADICIONAR TRABALHO -->
            <div class="lista-categorias">

                <a
                    href="adicionar-trabalho.php"
                    class="botao-adicionar-trabalho"
                >
                    + Adicionar trabalho
                </a>

            </div>

            <!-- TRABALHOS PUBLICADOS -->
            <div class="lista-trabalhos-publicados">

                <?php if (empty($trabalhos)): ?>

                    <div class="mensagem-sem-trabalhos">

                        <h3>Seus trabalhos aparecerão aqui!</h3>

                        <p>
                            Você ainda não publicou nenhum trabalho.
                            Clique em “Adicionar trabalho” para começar.
                        </p>

                    </div>

                <?php else: ?>

                    <?php foreach ($trabalhos as $trabalho): ?>

                        <article class="cartao-trabalho">

                            <?php
                            $fotoTrabalho = caminhoFotoTrabalho(
                                $trabalho["foto"] ?? ""
                            );
                            ?>

                            <?php if ($fotoTrabalho !== ""): ?>

                                <img
                                    class="foto-trabalho"
                                    src="<?= escapar($fotoTrabalho) ?>"
                                    alt="<?= escapar($trabalho["titulo"]) ?>"
                                    loading="lazy"
                                >

                            <?php endif; ?>

                            <div class="informacoes-trabalho">

                                <span class="categoria-trabalho">
                                    <?= escapar($trabalho["categoria"]) ?>
                                </span>

                                <h3>
                                    <?= escapar($trabalho["titulo"]) ?>
                                </h3>

                                <?php if (!empty($trabalho["descricao"])): ?>

                                    <p class="descricao-trabalho">
                                        <?= escapar($trabalho["descricao"]) ?>
                                    </p>

                                <?php endif; ?>

                                <!-- EXCLUIR TRABALHO -->
                                <form
                                    action="excluir-trabalho.php"
                                    method="POST"
                                    class="formulario-excluir"
                                    onsubmit="return confirm('Tem certeza que deseja excluir este trabalho? Essa ação não poderá ser desfeita.');"
                                >

                                    <input
                                        type="hidden"
                                        name="trabalho_id"
                                        value="<?= (int) $trabalho['id'] ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= escapar($csrfToken) ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="botao-excluir-trabalho"
                                    >
                                        Excluir trabalho
                                    </button>

                                </form>

                            </div>

                        </article>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </section>

    </main>


</body>
</html>
