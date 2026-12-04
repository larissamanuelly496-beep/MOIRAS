<?php


require_once __DIR__ . "/conexao.php";

// Só permite acesso pelo envio do formulário
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastro.html");
    exit;
}

// Receber os dados
$nome = trim($_POST["nome"] ?? "");
$email = strtolower(trim($_POST["email"] ?? ""));
$senha = $_POST["senha"] ?? "";
$confirmarSenha = $_POST["confirmar-senha"] ?? "";

// Validar campos obrigatórios
if (
    $nome === "" ||
    $email === "" ||
    $senha === "" ||
    $confirmarSenha === ""
) {
    exit("Preencha todos os campos. <a href='cadastro.html'>Voltar</a>");
}

// Validar nome
if (mb_strlen($nome, "UTF-8") > 100) {
    exit("O nome deve ter no máximo 100 caracteres. <a href='cadastro.html'>Voltar</a>");
}

// Validar e-mail
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Digite um e-mail válido. <a href='cadastro.html'>Voltar</a>");
}

// Validar senha
if (strlen($senha) < 6) {
    exit("A senha precisa ter pelo menos 6 caracteres. <a href='cadastro.html'>Voltar</a>");
}

// Confirmar senha
if ($senha !== $confirmarSenha) {
    exit("As senhas não são iguais. <a href='cadastro.html'>Voltar</a>");
}

// Criptografar a senha
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

try {

    // Verificar se o e-mail já está cadastrado
    $consulta = $conexao->prepare(
        "SELECT id FROM usuarios WHERE email = :email LIMIT 1"
    );

    $consulta->execute([
        ":email" => $email
    ]);

    if ($consulta->fetch(PDO::FETCH_ASSOC)) {
        exit(
            "Este e-mail já está cadastrado. " .
            "<a href='login.html'>Ir para o login</a>"
        );
    }

    // Iniciar transação
    $conexao->beginTransaction();

    // Cadastrar usuário
    $sqlUsuario = "
        INSERT INTO usuarios (nome, email, senha)
        VALUES (:nome, :email, :senha)
    ";

    $comando = $conexao->prepare($sqlUsuario);

    $comando->execute([
        ":nome" => $nome,
        ":email" => $email,
        ":senha" => $senhaHash
    ]);

    // Obter ID do usuário criado
    $usuarioId = (int) $conexao->lastInsertId();

    // Criar perfil automaticamente
    $sqlPerfil = "
        INSERT INTO perfis (usuario_id)
        VALUES (:usuario_id)
    ";

    $comandoPerfil = $conexao->prepare($sqlPerfil);

    $comandoPerfil->execute([
        ":usuario_id" => $usuarioId
    ]);

    // Confirmar as duas operações
    $conexao->commit();

    // Exibir confirmação
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Cadastro realizado | MOIRAS</title>

        <link rel="stylesheet" href="style.css">
    </head>

    <body>

        <main class="pagina-autenticacao">

            <section class="caixa-autenticacao">

                <h1>MOIRAS</h1>

                <h2>Cadastro realizado!</h2>

                <p>Sua conta foi criada com sucesso! 💜</p>

                <p>
                    Seu perfil também foi criado.
                    Agora você pode entrar e adicionar sua foto!
                </p>

                <a href="login.html">
                    Entrar na minha conta
                </a>

                <br><br>

                <a href="index.php">
                    Voltar ao início
                </a>

            </section>

        </main>

    </body>
    </html>

    <?php

} catch (PDOException $erro) {

    // Desfazer operações se alguma etapa falhar
    if ($conexao->inTransaction()) {
        $conexao->rollBack();
    }

    error_log(
        "Erro ao cadastrar usuário ou perfil: " .
        $erro->getMessage()
    );

    http_response_code(500);

    echo "Não foi possível concluir o cadastro.";
    echo "<br><a href='cadastro.html'>Voltar ao cadastro</a>";
}
