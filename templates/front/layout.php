<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title><?= $title ?></title>
    <link href="<?= BASE_URL ?>/assets/css/main.css" rel="stylesheet" />
    <?=  $css ?? ""; ?>
</head>

<body>
    <div class="container">
        <input type="checkbox" id="menu-toggle" class="menu-toggle">
        <label for="menu-toggle" class="burger-menu">☰</label>

        <nav>
            <div class="menu">
                <div id="logo"><a href="<?= BASE_URL ?>"><img src="<?= BASE_URL ?>/assets/img/logo.png" alt="Logo et retour à l'accueil"></a></div>
                <ul>
                    <li class="nav-li"><a class="nav-link" href="<?= BASE_URL ?>/mes-livres">livres</a></li>
                    <li class="nav-li"><a class="nav-link" href="<?= BASE_URL ?>/mes-illustrations">illustrations</a></li>
                    <li class="nav-li"><a class="nav-link" href="<?= BASE_URL ?>/mes-ateliers">ateliers</a></li>
                    <li class="nav-li"><a class="nav-link" href="https://www.instagram.com/lucie_castel_/" target="_blank">instagram</a></li>
                    <li class="nav-li"><a class="nav-link" href="<?= BASE_URL ?>/contact">contact</a></li>
                </ul>
            </div>
        </nav>

        <div class="content">
            <?= $content ?>
        </div>
        
    </div>

    <footer>
        <div>
            <p>2026 © Lucie Castel | <a class="nav-link" href="<?= BASE_URL ?>/mentions-legales">Mentions légales</a> | <a class="nav-link" href="<?= BASE_URL ?>/politique-confidentialite">Politique de confidentialité</a></p>
        </div>
    </footer>
</body>

</html>