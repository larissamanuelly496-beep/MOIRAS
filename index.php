<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . "/conexao.php";

$usuarioLogado = isset($_SESSION["usuario_id"])
    ? (int) $_SESSION["usuario_id"]
    : 0;

// PROTEGER TEXTOS
function limpar($texto) {
    return htmlspecialchars(
        (string) $texto,
        ENT_QUOTES,
        "UTF-8"
    );
}

// NORMALIZAR CATEGORIAS PARA OS FILTROS
function categoriaFiltro($categoria) {
    $categoria = mb_strtolower(trim($categoria), "UTF-8");

    return strtr($categoria, [

        "á" => "a",
        "à" => "a",
        "â" => "a",
        "ã" => "a",
        "é" => "e",
        "ê" => "e",
        "í" => "i",
        "ó" => "o",
        "ô" => "o",
        "õ" => "o",
        "ú" => "u",
        "ü" => "u",
        "ç" => "c",
        " " => "-"
    ]);
}

// BUSCA DOS TRABALHOS E DAS CURTIDAS
$sql = "SELECT
            trabalhos.id,
            trabalhos.titulo,
            trabalhos.descricao,
            trabalhos.categoria,
            trabalhos.foto,
            usuarios.nome AS artista,

            (
                SELECT COUNT(*)
                FROM curtidas
                WHERE curtidas.publicacao_id = trabalhos.id
            ) AS total_curtidas,

            (
                SELECT COUNT(*)
                FROM curtidas
                WHERE curtidas.publicacao_id = trabalhos.id
                AND curtidas.usuario_id = :usuario_id
            ) AS usuario_curtiu

        FROM trabalhos

        INNER JOIN usuarios
            ON trabalhos.usuario_id = usuarios.id

        ORDER BY trabalhos.criado_em DESC";

$stmt = $conexao->prepare($sql);

$stmt->execute([
    ":usuario_id" => $usuarioLogado
]);

$trabalhos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MOIRAS | Arte feita à mão</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- CABEÇALHO -->
    <header id="topo">

        <h1>MOIRAS</h1>

        <p>Arte feita à mão, histórias compartilhadas.</p>

    </header>

    <!-- MENU -->
    <nav class="menu">

        <a href="#inicio">Início</a>
        <a href="#explorar">Explorar</a>
        <a href="#artistas">Artistas</a>
        <a href="#categorias">Categorias</a>
        <a href="#sobre">Sobre</a>

    </nav>

    <!-- PESQUISA -->
    <section class="barra-pesquisa">

        <input
            type="text"
            id="pesquisa"
            placeholder="Procure por crochê, bordado, amigurumi..."
            aria-label="Pesquisar trabalhos artesanais"
        >

        <button type="button" id="botao-pesquisa">
            Pesquisar
        </button>

    </section>

    <main>

        <!-- INÍCIO -->
        <section id="inicio">

            <h2>Bem-vinda ao MOIRAS!</h2>

            <p>
                Cada peça tem uma história. Compartilhe a sua.
            </p>

            <p>
                Valorize o trabalho manual e conecte-se com
                quem ama artesanato.
            </p>

            <button
                type="button"
                onclick="window.location.href='cadastro.html'"
            >
                Criar minha conta
            </button>

            <p class="mensagem-entrar">

                Já conhece o MOIRAS?<br>

                Entre na sua conta e continue compartilhando
                sua criatividade!

            </p>

            <button
                type="button"
                onclick="window.location.href='login.html'"
            >
                Entrar
            </button>

        </section>


        <!-- CATEGORIAS -->
        <section id="categorias" class="categorias">

            <h2>Explore o mundo do artesanato</h2>

            <p>Encontre trabalhos feitos com carinho.</p>

            <div class="lista-categorias">

                <article class="categoria" data-categoria="croche">
                    <span></span>
                    <h3>Crochê</h3>
                </article>

                <article class="categoria" data-categoria="trico">
                    <span></span>
                    <h3>Tricô</h3>
                </article>

                <article class="categoria" data-categoria="bordado">
                    <span></span>
                    <h3>Bordado</h3>
                </article>

                <article class="categoria" data-categoria="costura">
                    <span></span>
                    <h3>Costura</h3>
                </article>

                <article class="categoria" data-categoria="macrame">
                    <span></span>
                    <h3>Macramê</h3>
                </article>

                <article class="categoria" data-categoria="ceramica">
                    <span></span>
                    <h3>Cerâmica</h3>
                </article>

                <article class="categoria" data-categoria="pintura">
                    <span></span>
                    <h3>Pintura</h3>
                </article>

                <article class="categoria" data-categoria="amigurumi">
                    <span></span>
                    <h3>Amigurumi</h3>
                </article>

                <article class="categoria" data-categoria="papelaria-artesanal">
                    <span></span>
                    <h3>Papelaria artesanal</h3>
                </article>

                <article class="categoria" data-categoria="sabonetes-artesanais">
                    <span></span>
                    <h3>Sabonetes artesanais</h3>
                </article>

                <article class="categoria" data-categoria="velas-artesanais">
                    <span></span>
                    <h3>Velas artesanais</h3>
                </article>

                <article class="categoria" data-categoria="bijuterias-e-acessorios">
                    <span></span>
                    <h3>Bijuterias e acessórios</h3>
                </article>

                <article class="categoria" data-categoria="reciclagem-criativa">
                    <span></span>
                    <h3>Reciclagem criativa</h3>
                </article>

                <article class="categoria" data-categoria="marcenaria-artesanal">
                    <span></span>
                    <h3>Marcenaria artesanal</h3>
                </article>

                <article class="categoria" data-categoria="artesanato-em-madeira">
                    <span></span>
                    <h3>Artesanato em madeira</h3>
                </article>

                <article class="categoria" data-categoria="artesanato-em-tecido">
                    <span></span>
                    <h3>Artesanato em tecido</h3>
                </article>

            </div>

        </section>


        <!-- PUBLICAÇÕES -->
        <section id="explorar" class="publicacoes">

            <h2>Trabalhos que contam histórias</h2>

            <p>
                Conheça criações feitas com carinho por nossos artistas.
            </p>

            <div class="lista-publicacoes">

                <?php if (!empty($trabalhos)): ?>

                    <?php foreach ($trabalhos as $trabalho): ?>

                        <article
                            id="trabalho-<?php echo (int) $trabalho['id']; ?>"
                            class="publicacao"
                            data-categoria="<?php echo limpar(categoriaFiltro($trabalho['categoria'])); ?>"
                        >

                            <!-- FOTO -->
                            <div class="imagem-publicacao">

                                <img
                                    src="<?php echo limpar($trabalho['foto']); ?>"
                                    alt="<?php echo limpar($trabalho['titulo']); ?>"
                                    loading="lazy"
                                >

                            </div>

                            <!-- CONTEÚDO -->
                            <div class="conteudo-publicacao">

                                <span class="categoria-publicacao">
                                    <?php echo limpar($trabalho['categoria']); ?>
                                </span>

                                <h3>
                                    <?php echo limpar($trabalho['titulo']); ?>
                                </h3>

                                <p>
                                    <?php echo limpar($trabalho['descricao']); ?>
                                </p>

                                <span class="nome-artista">
                                    Por <?php echo limpar($trabalho['artista']); ?>
                                </span>

                                <!-- CURTIDAS -->
                                <div class="acoes-publicacao">

                                    <?php if ($usuarioLogado > 0): ?>

                                        <form action="curtir.php" method="POST">

                                            <input
                                                type="hidden"
                                                name="trabalho_id"
                                                value="<?php echo (int) $trabalho['id']; ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="botao-curtir"
                                                aria-pressed="<?php echo $trabalho['usuario_curtiu'] ? 'true' : 'false'; ?>"
                                            >

                                                <?php if ($trabalho['usuario_curtiu']): ?>

                                                    ♥ Curtido

                                                <?php else: ?>

                                                    ♡ Curtir

                                                <?php endif; ?>

                                                (<?php echo (int) $trabalho['total_curtidas']; ?>)

                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <a
                                            href="login.html"
                                            class="botao-curtir"
                                        >
                                            ♡ Entre para curtir
                                            (<?php echo (int) $trabalho['total_curtidas']; ?>)
                                        </a>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="mensagem-vazia">

                        Ainda não temos trabalhos publicados.
                        Seja a primeira pessoa a compartilhar sua arte!

                    </p>

                <?php endif; ?>

            </div>

        </section>

        <!-- ARTISTAS -->
        <section id="artistas" class="secao-artistas">

            <h2>Conheça nossos artistas</h2>

            <p class="descricao-artistas">
                Cada artista tem uma história e um talento especial.
                Conheça quem transforma criatividade em arte feita à mão.
            </p>

            <?php

            $artistas = [];

            try {

                $consultaArtistas = $conexao->query("
                    SELECT
                        usuarios.id,
                        usuarios.nome,
                        perfis.foto,
                        perfis.especialidades
                    FROM usuarios
                    LEFT JOIN perfis
                        ON perfis.usuario_id = usuarios.id
                    ORDER BY usuarios.nome ASC
                ");

                $artistas = $consultaArtistas->fetchAll(PDO::FETCH_ASSOC);

            } catch (PDOException $erro) {

                error_log($erro->getMessage());

            }

            ?>

            <div class="lista-artistas">

                <?php foreach ($artistas as $artista): ?>

                    <?php

                    $especialidades = array_filter(
                        array_map(
                            "trim",
                            explode(",", $artista["especialidades"] ?? "")
                        )
                    );

                    $fotoArtista = $artista["foto"] ?? "";
                    $caminhoFoto = __DIR__ . "/" . $fotoArtista;

                    ?>

                    <article class="artista">

                        <div class="foto-artista">

                            <?php if (
                                !empty($fotoArtista) &&
                                is_file($caminhoFoto)
                            ): ?>

                                <img
                                    src="<?= limpar($fotoArtista) ?>"
                                    alt="Foto de <?= limpar($artista["nome"]) ?>"
                                    loading="lazy"
                                >

                            <?php else: ?>

                                <div class="avatar-artista">

                                    <?= limpar(mb_strtoupper(
                                        mb_substr($artista["nome"], 0, 1, "UTF-8"),
                                        "UTF-8"
                                    )) ?>

                                </div>

                            <?php endif; ?>

                        </div>

                        <h3><?= limpar($artista["nome"]) ?></h3>

                        <div class="etiquetas-especialidades">

                            <?php if (!empty($especialidades)): ?>

                                <?php foreach ($especialidades as $especialidade): ?>

                                    <span>
                                        <?= limpar($especialidade) ?>
                                    </span>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <p>Especialidades ainda não informadas.</p>

                            <?php endif; ?>

                        </div>

                        <span class="artista-plataforma">
                            Artista MOIRAS
                        </span>

                    </article>

                <?php endforeach; ?>

                <?php if (empty($artistas)): ?>

                    <p class="mensagem-vazia">
                        Ainda não temos artistas cadastrados.
                    </p>

                <?php endif; ?>

            </div>

        </section>

        <!-- SOBRE -->
        <section id="sobre" class="secao-sobre">

            <h2>Sobre o MOIRAS</h2>

            <p>
                O MOIRAS é um espaço para compartilhar trabalhos
                artesanais, conhecer artistas e valorizar a beleza
                das criações feitas à mão.
            </p>

            <p>
                Nosso objetivo é conectar pessoas apaixonadas
                por artesanato e criatividade.
            </p>

        </section>

    </main>


    <!-- RODAPÉ -->
    <footer>

        <p>
            © 2026 MOIRAS — Arte feita à mão, histórias compartilhadas.
        </p>

        <a href="#topo">Voltar ao início ↑</a>

    </footer>

    <script src="script.js"></script>

</body>

</html>

