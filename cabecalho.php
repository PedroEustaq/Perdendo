<?php
require_once "includes/funcoes.php";

$buscaCabecalho = (
    basename($_SERVER["SCRIPT_NAME"] ?? "") === "market.php"
    && isset($_GET["pesquisa"])
    && is_string($_GET["pesquisa"])
) ? $_GET["pesquisa"] : "";
?>

<header class="cabecalho">

    <div class="menu-esquerda">
        <div class="logo">
            <img src="imgDeco/PERDENDOLogo.webp" alt="Perdendo">
        </div>
    </div>

    <button
        type="button"
        class="menu-mobile-toggle"
        aria-label="Abrir menu"
        aria-expanded="false"
        aria-controls="menuMobile">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <button
        type="button"
        class="tema-toggle tema-toggle--mobile"
        data-theme-toggle
        aria-label="Ativar modo escuro"
        title="Ativar modo escuro"
        aria-pressed="false">
        <svg class="tema-icone tema-icone--lua" data-theme-icon="moon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"></path>
        </svg>
        <svg class="tema-icone tema-icone--sol" data-theme-icon="sun" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="12" r="4"></circle>
            <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"></path>
        </svg>
    </button>

    <div class="menu-mobile-painel" id="menuMobile">
        <nav class="mobile-nav" aria-label="Navegação principal">
            <a href="index.php">
                <img src="svg/HomeVermelho.svg" alt="">
                <span data-i18n="nav.home">Central</span>
            </a>
            <a href="market.php">
                <img src="svg/BagVermelha.svg" alt="">
                <span data-i18n="nav.catalog">Catálogo</span>
            </a>
        </nav>

        <div class="Direito">
            <form class="pesquisa" id="buscaCabecalho" action="market.php" method="GET" role="search">
                <button type="submit" class="pesquisa__botao" aria-label="Pesquisar" title="Pesquisar">
                    <img src="svg/LoopaCinza.svg" alt="">
                </button>
                <input
                    id="buscaCabecalhoInput"
                    type="search"
                    name="pesquisa"
                    placeholder="Pesquisar"
                    data-i18n-placeholder="search.placeholder"
                    autocomplete="off"
                    value="<?= htmlspecialchars($buscaCabecalho, ENT_QUOTES, "UTF-8") ?>">
            </form>

            <div class="login">
                <img src="svg/ContaIcone.svg" alt="">

                <?php if (logado()) { ?>
                    <div class="usuario-logado">
                        <strong><?= htmlspecialchars($_SESSION["nome"]) ?></strong>
                        <small>
                            <?= admin() ? '<span data-i18n="user.admin">Administrador</span>' : '<span data-i18n="user.standard">Usuário</span>' ?>
                        </small>
                    </div>

                    <a href="user-edit.php">
                        <span data-i18n="user.myDetails">Meus Dados</span>
                    </a>

                    <?php if (admin()) { ?>
                        <a href="user-new.php">
                            <span data-i18n="user.register">Registrar Usuário</span>
                        </a>
                    <?php } ?>

                    <a href="user-logout.php">
                        <span data-i18n="user.logout">Sair</span>
                    </a>
                <?php } else { ?>
                    <a href="user-login.php">
                        <span data-i18n="user.login">Iniciar Sessão</span>
                    </a>
                <?php } ?>
            </div>

            <button type="button" class="idioma-toggle" id="idiomaToggle" aria-label="Mudar para inglês">
                <span class="idioma-toggle__code" aria-hidden="true">EN</span>
                <span class="idioma-toggle__text">English</span>
            </button>
            <button
                type="button"
                class="tema-toggle tema-toggle--desktop"
                data-theme-toggle
                aria-label="Ativar modo escuro"
                title="Ativar modo escuro"
                aria-pressed="false">
                <svg class="tema-icone tema-icone--lua" data-theme-icon="moon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"></path>
                </svg>
                <svg class="tema-icone tema-icone--sol" data-theme-icon="sun" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="4"></circle>
                    <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"></path>
                </svg>
            </button>
        </div>
    </div>
</header>
<script src="i18n.js" defer></script>
<script src="mobile.js" defer></script>
<script src="tema.js" defer></script>
