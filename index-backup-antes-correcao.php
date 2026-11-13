
<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . "/conexao.php";

$usuarioLogado = isset($_SESSION["usuario_id"])
    ? (int) $_SESSION["usuario_id"]
    : 0;

function limpar($texto) {
    return htmlspecialchars(
        (string) $texto,
        ENT_QUOTES,
        "UTF-8"
    );
}

function categoriaFiltro($categoria) {
    $categoria = mb_strtolower(trim($categoria), "UTF-8");

    return strtr($categoria, [
        "Ãª" => "e",
        "Ã©" => "e",
        "Ã¡" => "a",
        "Ã£" => "a",
        "Ã§" => "c",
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

$trabalhos = $stmt->fetchAll();


?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MOIRAS | Arte feita Ã  mÃ£o</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <header id="topo">

        <h1>MOIRAS</h1>

        <p>Arte feita Ã  mÃ£o, histÃ³rias compartilhadas.</p>

    </header>

    <!-- MENU -->
    <nav class="menu">

        <a href="#inicio">InÃ­cio</a>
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
            placeholder="Procure por crochÃª, bordado, amigurumi..."
            aria-label="Pesquisar trabalhos artesanais"
        >

        <button type="button" id="botao-pesquisa">
            Pesquisar
        </button>

    </section>

    <main>

        <!-- INÃCIO -->
        <section id="inicio">

            <h2>Bem-vinda ao MOIRAS!</h2>

            <p>
                Cada peÃ§a tem uma histÃ³ria. Compartilhe a sua.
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

                JÃ¡ conhece o MOIRAS?<br>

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

            <p>
                Encontre trabalhos feitos com carinho.
            </p>

            <div class="lista-categorias">

                <article class="categoria" data-categoria="croche">
                    <span></span>
                    <h3>CrochÃª</h3>
                </article>

                <article class="categoria" data-categoria="amigurumi">
                    <span></span>
                    <h3>Amigurumi</h3>
                </article>

                <article class="categoria" data-categoria="bordado">
                    <span></span>
                    <h3>Bordado</h3>
                </article>

                <article class="categoria" data-categoria="costura">
                    <span></span>
                    <h3>Costura</h3>
                </article>

            </div>

        </section>


        <!-- PUBLICAÃ‡Ã•ES -->
        <section id="explorar" class="publicacoes">

            <h2>Trabalhos que contam histÃ³rias</h2>

            <p>
                ConheÃ§a criaÃ§Ãµes feitas com carinho por nossos artistas.
            </p>

            <div class="lista-publicacoes">

                <?php if (!empty($trabalhos)): ?>

                    <?php foreach ($trabalhos as $trabalho): ?>

                        <article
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

                            <!-- CONTEÃšDO -->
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

                                                    â™¥ Curtido

                                                <?php else: ?>

                                                    â™¡ Curtir

                                                <?php endif; ?>

                                                (<?php echo (int) $trabalho['total_curtidas']; ?>)

                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <a
                                            href="login.html"
                                            class="botao-curtir"
                                        >
                                            â™¡ Entre para curtir
                                            (<?php echo (int) $trabalho['total_curtidas']; ?>)
                                        </a>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="mensagem-vazia">

                        Ainda nÃ£o temos trabalhos publicados.
                        Seja a primeira pessoa a compartilhar sua arte!

                    </p>

                <?php endif; ?>

            </div>

        </section>


        <!-- ARTISTAS -->
        <section id="artistas" class="secao-artistas">

            <h2>ConheÃ§a nossos artistas</h2>

            <p>
                Cada artista tem uma histÃ³ria e um talento especial.
                No MOIRAS, valorizamos quem transforma criatividade
                em arte feita Ã  mÃ£o.
            </p>

            <div class="lista-artistas">

                <article class="artista">

                    <h3>Lari</h3>

                    <p>Especialidade: CrochÃª</p>

                </article>

                <article class="artista">

                    <h3>Maria Criativa</h3>

                    <p>Especialidade: Amigurumi</p>

                </article>

                <article class="artista">

                    <h3>Clara Faz Ã  MÃ£o</h3>

                    <p>Especialidade: Bordado</p>

                </article>

            </div>

        </section>


        <!-- SOBRE -->
        <section id="sobre" class="secao-sobre">

            <h2>Sobre o MOIRAS</h2>

            <p>
                O MOIRAS Ã© um espaÃ§o para compartilhar trabalhos
                artesanais, conhecer artistas e valorizar a beleza
                das criaÃ§Ãµes feitas Ã  mÃ£o.
            </p>

            <p>
                Nosso objetivo Ã© conectar pessoas apaixonadas
                por artesanato e criatividade.
            </p>

        </section>

    </main>


    <!-- RODAPÃ‰ -->
    <footer>

        <p>
            Â© 2026 MOIRAS â€” Arte feita Ã  mÃ£o, histÃ³rias compartilhadas.
        </p>

        <a href="#topo">Voltar ao inÃ­cio â†‘</a>

    </footer>

    <script src="script.js"></script>

</body>

</html>

