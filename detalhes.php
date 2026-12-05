<?php

require_once "includes/banco.php";
require_once "includes/login.php";
$id = $_GET['id'] ?? null;


if (!is_string($id) || !ctype_digit($id)) {
    renderizarErroPagina("not-found");
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && editor()) {

 $nome = $_POST["nome"];
$preco = $_POST["preco"];
$descricao = $_POST["descricao"];
$nota = $_POST["nota"];

    $sql = "
    UPDATE jogos
    SET
        nome = $1,
        preco = $2,
        descricao = $3,
        nota = $4
    WHERE cod = $5
";

    $resultado = pg_query_params(
        $conn,
        $sql,
       [$nome, $preco, $descricao, $nota, $id]
    );

    if (!$resultado) {
        error_log("Falha ao atualizar jogo: " . pg_last_error($conn));
        renderizarErroPagina("server");
    }

    header("Location: detalhes.php?id=$id");
    exit();
}


$sql = "SELECT * FROM jogos WHERE cod = $1";

$resultado = pg_query_params($conn, $sql, [$id]);

if (!$resultado) {
    error_log("Falha ao consultar jogo: " . pg_last_error($conn));
    renderizarErroPagina("server");
}

$jogo = pg_fetch_assoc($resultado);

if (!$jogo) {
    renderizarErroPagina("not-found");
}



$nome = $jogo['nome'];
$preco = $jogo['preco'];
$descricao = $jogo['descricao'];
$nota = $jogo['nota'];
$plataforma = $jogo['plataforma'];
$produtora = $jogo['produtora'];
$genero = $jogo['genero'];



$sqlProdutora = "SELECT * FROM produtoras WHERE cod = $1";

$resultaprodutora = pg_query_params($conn, $sqlProdutora, [$produtora]);

if (!$resultaprodutora) {
    error_log("Falha ao consultar produtora do jogo: " . pg_last_error($conn));
    renderizarErroPagina("server");
}

$tabela_produtora = pg_fetch_assoc($resultaprodutora);

$nome_produtora = $tabela_produtora['produtora'] ?? "Desconhecida";


##################
$sqlPlataforma = "SELECT * FROM plataforma WHERE id = $1";

$resultaplataforma = pg_query_params($conn, $sqlPlataforma, [$plataforma]);

if (!$resultaplataforma) {
    error_log("Falha ao consultar plataforma do jogo: " . pg_last_error($conn));
    renderizarErroPagina("server");
}

$tabela_plataforma = pg_fetch_assoc($resultaplataforma);

$nome_plataforma = $tabela_plataforma['plataforma'] ?? "Desconhecida";


##################
$sqlGenero = "SELECT * FROM generos WHERE cod = $1";

$resultagenero = pg_query_params($conn, $sqlGenero, [$genero]);

if (!$resultagenero) {
    error_log("Falha ao consultar gênero do jogo: " . pg_last_error($conn));
    renderizarErroPagina("server");
}

$tabela_genero = pg_fetch_assoc($resultagenero);

$nome_genero = $tabela_genero['genero'] ?? "Desconhecida";


$editar = isset($_GET["editar"]) && editor();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $nome ?> | Perdendo</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="sobre.css">
    <link rel="stylesheet" href="cabecalho.css">
    <link rel="stylesheet" href="mobile.css">
    <link rel="stylesheet" href="tema.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap');
    </style>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>

<body class="pagina-produto" style="--fundo: url('imgJogos/<?= $nome ?>/background.avif');">



    <?php require_once "cabecalho.php"; ?>
    <main class="produto-page">
        <form method="post">
            <section class="produto-card">

                <div class="produto-esquerda">

                    <nav class="breadcrumb">

                        <a href="index.php" data-i18n="nav.home">Central</a>

                        <span class="material-icons">chevron_right</span>

                        <a href="market.php" data-i18n="nav.catalog">Catálogo</a>

                        <span class="material-icons">chevron_right</span>

                        <span class="pagina-atual"><?= htmlspecialchars($nome) ?></span>

                    </nav>

                    <div class="produto-imagem-principal">
                        <img
                            src="imgJogos/<?= $nome ?>/banner1.avif"
                            alt="<?= $nome ?>"
                            id="imagemPrincipal">
                    </div>

                    <div class="produto-bolinhas" aria-hidden="true">
                        <span class="ativa"></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                    <div class="produto-miniaturas">




                        <?php

                        for ($i = 1; $i <= 5; $i++) {

                            echo "

    <div class='miniatura " . ($i == 1 ? "ativa" : "") . "'>

        <img src='imgJogos/$nome/banner$i.avif'>

    </div>

    ";
                        }

                        ?>










                    </div>

                </div>

                <aside class="produto-direita">


                    <?php if (editor()) { ?>

                        <div class="acoes-admin">

                            <a href="?id=<?= $id ?>&editar=1">

                               <span class="material-icons edit-icon">edit</span>

                            </a>


                            <?php if ($editar) { ?>

                                <button type="submit">

                                    <span data-i18n="details.saveChanges">Salvar Alterações</span>

                                </button>

                            <?php } ?>
                        </div>

                    <?php } ?>
                    <?php if ($editar) { ?>

                        <input
                            type="text"
                            name="nome"
                            value="<?= htmlspecialchars($nome) ?>">

                    <?php } else { ?>

                        <h1><?= htmlspecialchars($nome) ?></h1>

                    <?php } ?>

                    <div class="linha-preco">
                        <?php if ($editar) { ?>

                            <input
                                type="number"
                                step="0.01"
                                name="preco"
                                value="<?= $preco ?>">

                        <?php } else { ?>

                            <h2 class="produto-preco">
                                R$<?= number_format($preco, 2, ",", ".") ?>
                            </h2>

                        <?php } ?>

                        <div class="nota-produto">

    <img src="./svg/starYellow.svg" alt="">

    <?php if ($editar) { ?>

        <input 
            type="number"
            name="nota"
            min="0"
            max="10"
            step="0.1"
            value="<?= $nota ?>">

    <?php } else { ?>

        <span><?= number_format($nota, 1) ?></span>

    <?php } ?>

</div>
                    </div>

                    <?php if ($editar) { ?>

                        <textarea
                            name="descricao"
                            rows="8"><?= htmlspecialchars($descricao) ?></textarea>

                    <?php } else { ?>

                        <p class="produto-descricao" data-i18n-database="description" data-i18n-game="<?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($descricao) ?>
                        </p>

                    <?php } ?>

                    <div class="produto-acoes">
                        <a href="#" class="btn-principal" data-i18n="details.addToCart">Botar no carrinho</a>
                        <a href="#" class="btn-secundario" data-i18n="details.giftWrap">Embrulhar para presente</a>
                    </div>

                    <div class="produto-dados">
                        <div>
                            <span data-i18n="details.genre">Gênero</span>
                            <strong data-i18n-database="genre"><?= $nome_genero ?></strong>
                        </div>

                        <div>
                            <span data-i18n="details.platform">Plataforma</span>
                            <strong><?= $nome_plataforma ?></strong>
                        </div>

                        <div>
                            <span data-i18n="details.publisher">Fornecedor</span>
                            <strong><?= $nome_produtora ?></strong>
                        </div>


                    </div>

                </aside>

            </section>
        </form>
    </main>

    <script>
        const imagemPrincipal = document.querySelector("#imagemPrincipal");
        const miniaturas = document.querySelectorAll(".miniatura");
        const bolinhas = document.querySelectorAll(".produto-bolinhas span");

        let atual = 0;

        function mostrarImagem(indice) {
            const miniatura = miniaturas[indice];
            const novaImagem = miniatura.querySelector("img").src;

            imagemPrincipal.src = novaImagem;

            miniaturas.forEach((item) => item.classList.remove("ativa"));
            bolinhas.forEach((item) => item.classList.remove("ativa"));

            miniatura.classList.add("ativa");
            bolinhas[indice].classList.add("ativa");

            atual = indice;
        }

        miniaturas.forEach((item, indice) => {
            item.addEventListener("click", () => {
                mostrarImagem(indice);
            });
        });

        bolinhas.forEach((item, indice) => {
            item.addEventListener("click", () => {
                mostrarImagem(indice);
            });
        });

        setInterval(() => {
            atual++;
            if (atual >= miniaturas.length) {
                atual = 0;
            }
            mostrarImagem(atual);
        }, 4000);
    </script>

</body>

</html>