<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.html");
    exit;
}

require_once __DIR__ . "/conexao.php";

$usuarioId = (int) $_SESSION["usuario_id"];

$consulta = $conexao->prepare(
    "SELECT nome FROM usuarios WHERE id = :id"
);
$consulta->execute([":id" => $usuarioId]);
$usuario = $consulta->fetch(PDO::FETCH_ASSOC);

$consulta = $conexao->prepare(
"SELECT foto, biografia, especialidades FROM perfis WHERE usuario_id = :id LIMIT 1");
$consulta->execute([":id" => $usuarioId]);
$perfil = $consulta->fetch(PDO::FETCH_ASSOC);

$nome = $usuario["nome"] ?? "";
$biografia = $perfil["biografia"] ?? "";
$foto = $perfil["foto"] ?? "";
$especialidadesSelecionadas = array_filter(array_map("trim", explode(",", $perfil["especialidades"] ?? "")));

function escapar($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar perfil | MOIRAS</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 16px;
            background: #080808;
            color: white;
            font-family: Arial, sans-serif;
        }

        .pagina-edicao {
            max-width: 700px;
            margin: 0 auto;
            padding: 28px;
            border: 1px solid #292929;
            border-radius: 20px;
            background: #101010;
        }

        h2 {
            color: #bd8be8;
            margin-top: 0;
        }

        .subtitulo {
            font-size: 12px;
            margin-bottom: 28px;
        }

        .foto-perfil {
            text-align: center;
            margin-bottom: 28px;
        }

        .foto-perfil img,
        .foto-padrao {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            background: #eadcf5;
        }

        .foto-padrao {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #9864bd;
            font-size: 40px;
        }

        .campo {
            margin-bottom: 24px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 15px;
            border: 1px solid #393039;
            border-radius: 10px;
            background: #1b171d;
            color: white;
            font-size: 15px;
        }
        .lista-especialidades {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.opcao-especialidade {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px;
    border: 1px solid #393039;
    border-radius: 10px;
    background: #1b171d;
    cursor: pointer;
}

.opcao-especialidade input[type="checkbox"] {
    width: 18px;
    height: 18px;
    margin: 0;
    padding: 0;
    accent-color: #ad78d0;
    flex-shrink: 0;
}

@media (max-width: 500px) {
    .lista-especialidades {
        grid-template-columns: 1fr;
    }
}

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        input:focus,
        textarea:focus {
            outline: 2px solid #ad78d0;
        }

        .botoes {
            display: flex;
            gap: 14px;
            margin-top: 30px;
        }

        .botoes button,
        .botoes a {
            flex: 1;
            padding: 15px;
            border: 0;
            border-radius: 12px;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        .salvar {
            background: #ad78d0;
            color: white;
        }

        .cancelar {
            background: transparent;
            color: white;
        }

        @media (max-width: 500px) {
            .pagina-edicao {
                padding: 20px;
            }

            .botoes {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <main class="pagina-edicao">
        <h2>Editar meu perfil</h2>
        <p class="subtitulo">PERSONALIZE SEU ESPAÇO NA MOIRAS</p>

        <form action="atualizar-perfil.php" method="POST"
              enctype="multipart/form-data">

            <div class="foto-perfil">
                <?php if ($foto && is_file(__DIR__ . "/" . $foto)): ?>
                    <img src="<?= escapar($foto) ?>" alt="Foto do perfil">
                <?php else: ?>
                    <div class="foto-padrao">♙</div>
                <?php endif; ?>

                <p>
                    <label for="foto">Alterar foto</label>
                    <input type="file" name="foto" id="foto"
                           accept="image/*">
                </p>
            </div>

            <div class="campo">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome"
                       value="<?= escapar($nome) ?>" required>
            </div>

            <div class="campo">
                <label for="biografia">Minha biografia</label>
                <textarea id="biografia" name="biografia"
                          placeholder="Conte um pouquinho sobre você e suas criações..."><?= escapar($biografia) ?></textarea>
            </div>

<div class="campo">
    <label>Minhas especialidades</label>
    <p style="color: #aaa; font-size: 13px;">
        Selecione todas as técnicas artesanais que você pratica.
    </p>

    <div class="lista-especialidades">
        <?php
        $opcoesEspecialidades = [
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

        foreach ($opcoesEspecialidades as $especialidade):
        ?>
            <label class="opcao-especialidade">
                <input
                    type="checkbox"
                    name="especialidades[]"
                    value="<?= escapar($especialidade) ?>"
                    <?= in_array($especialidade, $especialidadesSelecionadas, true) ? "checked" : "" ?>
                >
                <?= escapar($especialidade) ?>
            </label>
        <?php endforeach; ?>
    </div>
</div>

            <div class="botoes">
                <button type="submit" class="salvar">
                    Salvar alterações
                </button>

                <a href="perfil.php" class="cancelar">Cancelar</a>
            </div>
        </form>
    </main>
</body>
</html>