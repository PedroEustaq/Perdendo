<?php 

function msg_aviso($m) {
    return "<div class='mensagem aviso' role='status' aria-live='polite' aria-atomic='true'>"
        . "<i class='material-icons' aria-hidden='true'>info</i>"
        . "<div class='mensagem__texto'>$m</div></div>";
}

function msg_sucesso($m) {
    return "<div class='mensagem sucesso' role='status' aria-live='polite' aria-atomic='true'>"
        . "<i class='material-icons' aria-hidden='true'>check_circle</i>"
        . "<div class='mensagem__texto'>$m</div></div>";
}

function msg_erro($m) {
    return "<div class='mensagem erro' role='alert' aria-live='assertive' aria-atomic='true'>"
        . "<i class='material-icons' aria-hidden='true'>error</i>"
        . "<div class='mensagem__texto'>$m</div></div>";
}



function testarHash($senha, $hash) {
    return password_verify($senha, $hash);
}

function gerarHash($senha)
{
    return password_hash($senha, PASSWORD_DEFAULT);
}

function renderizarErroPagina($tipo = "server")
{
    $naoEncontrado = $tipo === "not-found";
    $erroBanco = $tipo === "database";
    $status = $naoEncontrado ? 404 : ($erroBanco ? 503 : 500);

    if ($naoEncontrado) {
        $titulo = "Jogo não encontrado";
        $mensagem = "Esse jogo não está disponível ou o endereço está incorreto.";
        $tituloTraducao = "error.notFoundTitle";
        $mensagemTraducao = "error.notFoundMessage";
    } elseif ($erroBanco) {
        $titulo = "Loja temporariamente indisponível";
        $mensagem = "Não foi possível conectar ao banco de dados. Tente novamente em alguns instantes.";
        $tituloTraducao = "error.databaseTitle";
        $mensagemTraducao = "error.databaseMessage";
    } else {
        $titulo = "Não foi possível carregar esta página";
        $mensagem = "Ocorreu um problema ao carregar as informações. Tente novamente mais tarde.";
        $tituloTraducao = "error.generalTitle";
        $mensagemTraducao = "error.generalMessage";
    }

    http_response_code($status);

    echo '<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . htmlspecialchars($titulo, ENT_QUOTES, "UTF-8") . ' | Perdendo</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="tema.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body class="pagina-erro">
    <main class="estado-pagina">
        <div class="mensagem erro" role="alert" aria-live="assertive" aria-atomic="true">
            <i class="material-icons" aria-hidden="true">error</i>
            <div class="mensagem__texto">
                <h1 data-i18n="' . $tituloTraducao . '">' . htmlspecialchars($titulo, ENT_QUOTES, "UTF-8") . '</h1>
                <p data-i18n="' . $mensagemTraducao . '">' . htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8") . '</p>
            </div>
        </div>
        <a class="estado-voltar" href="index.php">
            <span class="material-icons" aria-hidden="true">arrow_back</span>
            <span data-i18n="error.backHome">Voltar à Central</span>
        </a>
    </main>
    <script src="i18n.js" defer></script>
    <script src="tema.js" defer></script>
</body>
</html>';

    exit;
}
