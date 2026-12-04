
document.addEventListener("DOMContentLoaded", () => {

    // ELEMENTOS DA PÁGINA
    const campoPesquisa = document.getElementById("pesquisa");
    const botaoPesquisa = document.getElementById("botao-pesquisa");

    const categorias = document.querySelectorAll(
        "#categorias .categoria"
    );

    const publicacoes = document.querySelectorAll(
        ".publicacao"
    );

    
    let categoriaSelecionada = "";
    let termoPesquisa = "";

    // NORMALIZAR TEXTO
    function normalizar(texto) {
        return texto
            .toLowerCase()
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .trim();
    }

    // INFORMAÇÕES DAS PUBLICAÇÕES
    const dadosPublicacoes = Array.from(publicacoes).map(
        (publicacao) => {

            const titulo =
                publicacao.querySelector("h3")?.textContent || "";

            const descricao =
                publicacao.querySelector(".conteudo-publicacao > p")
                    ?.textContent || "";

            const autor =
                publicacao.querySelector(".nome-artista")
                    ?.textContent || "";

            return {
                elemento: publicacao,

                categoria: normalizar(
                    publicacao.dataset.categoria || ""
                ),

                texto: normalizar(
                    `${titulo} ${descricao} ${autor} ${publicacao.dataset.categoria || ""}`
                )
            };
        }
    );

    // MENSAGEM DE RESULTADO DA PESQUISA
    let mensagemResultado = document.getElementById(
        "mensagem-resultado"
    );

    if (!mensagemResultado) {

        mensagemResultado = document.createElement("p");

        mensagemResultado.id = "mensagem-resultado";
        mensagemResultado.setAttribute("aria-live", "polite");

        const lista = document.querySelector(".lista-publicacoes");

        if (lista) {
            lista.insertAdjacentElement(
                "afterend",
                mensagemResultado
            );
        }
    }

    // FILTRAR PUBLICAÇÕES
    function filtrarPublicacoes() {

        let quantidadeVisivel = 0;

        dadosPublicacoes.forEach((dados) => {

            const correspondeCategoria =
                categoriaSelecionada === "" ||
                dados.categoria === categoriaSelecionada;

            const correspondePesquisa =
                termoPesquisa === "" ||
                dados.texto.includes(termoPesquisa);

            const mostrar =
                correspondeCategoria && correspondePesquisa;

            dados.elemento.hidden = !mostrar;

            if (mostrar) {
                quantidadeVisivel++;
            }
        });

        if (mensagemResultado) {

            if (quantidadeVisivel === 0) {

                mensagemResultado.textContent =
                    "Nenhum trabalho encontrado. Tente outra pesquisa ou categoria.";

            } else {

                mensagemResultado.textContent =
                    `${quantidadeVisivel} ${
                        quantidadeVisivel === 1
                            ? "trabalho encontrado"
                            : "trabalhos encontrados"
                    }.`;
            }
        }
    }

    // ATUALIZAR CATEGORIAS
    function atualizarCategorias() {

        categorias.forEach((categoria) => {

            const selecionada =
                normalizar(categoria.dataset.categoria || "") ===
                categoriaSelecionada &&
                categoriaSelecionada !== "";

            categoria.classList.toggle(
                "categoria-selecionada",
                selecionada
            );

            categoria.setAttribute(
                "aria-pressed",
                String(selecionada)
            );
        });
    }

    // PESQUISAR
    function pesquisar() {

        termoPesquisa = normalizar(
            campoPesquisa?.value || ""
        );

        filtrarPublicacoes();

        document.getElementById("explorar")?.scrollIntoView({
            behavior: "smooth",
            block: "start"
        });
    }

    if (botaoPesquisa && campoPesquisa) {

        botaoPesquisa.addEventListener("click", pesquisar);

        campoPesquisa.addEventListener("keydown", (evento) => {

            if (evento.key === "Enter") {
                evento.preventDefault();
                pesquisar();
            }
        });

        campoPesquisa.addEventListener("input", () => {

            termoPesquisa = normalizar(campoPesquisa.value);

            filtrarPublicacoes();
        });
    }

    // FILTRAR POR CATEGORIA
    categorias.forEach((categoria) => {

        categoria.setAttribute("role", "button");
        categoria.setAttribute("tabindex", "0");

        function selecionarCategoria() {

            const categoriaClicada = normalizar(
                categoria.dataset.categoria || ""
            );

            categoriaSelecionada =
                categoriaSelecionada === categoriaClicada
                    ? ""
                    : categoriaClicada;

            atualizarCategorias();
            filtrarPublicacoes();

            document.getElementById("explorar")?.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });
        }

        categoria.addEventListener(
            "click",
            selecionarCategoria
        );

        categoria.addEventListener("keydown", (evento) => {

            if (
                evento.key === "Enter" ||
                evento.key === " "
            ) {
                evento.preventDefault();
                selecionarCategoria();
            }
        });
    });

    // CURTIDAS SEM RECARREGAR A PÁGINA
    document.querySelectorAll(
        ".acoes-publicacao form"
    ).forEach((form) => {

        form.addEventListener("submit", async (evento) => {

            evento.preventDefault();

            const botao = form.querySelector(".botao-curtir");

            if (!botao || botao.disabled) {
                return;
            }

            const texto = botao.querySelector(".texto-curtida");
            const total = botao.querySelector(".total-curtidas");

            if (!texto || !total) {
                console.error("Elementos da curtida não encontrados.");
                return;
            }

            botao.disabled = true;

            try {

                const resposta = await fetch(form.action, {
                    method: "POST",
                    body: new FormData(form),
                    headers: {
                        "X-Requested-With": "XMLHttpRequest"
                    }
                });

                const dados = await resposta.json();

                if (!resposta.ok || !dados.sucesso) {
                    throw new Error(
                        dados.erro || "Não foi possível registrar a curtida."
                    );
                }

                // ATUALIZAR TEXTO
                texto.textContent = dados.curtido
                    ? "♥ Curtido"
                    : "♡ Curtir";

                // ATUALIZAR QUANTIDADE
                total.textContent = dados.total;

                // ATUALIZAR ESTADO DO BOTÃO
                botao.setAttribute(
                    "aria-pressed",
                    String(dados.curtido)
                );

                botao.classList.toggle(
                    "curtido",
                    dados.curtido
                );

            } catch (erro) {

                console.error("Erro na curtida:", erro);

                alert(erro.message);

            } finally {

                botao.disabled = false;
            }
        });
    });

    // INICIALIZAR FILTROS
    filtrarPublicacoes();

    console.log(
        "MOIRAS: pesquisa, filtros e curtidas inicializados!"
    );

});
