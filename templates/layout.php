<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title><?= $title ?></title>
    <link href="./assets/css/main.css" rel="stylesheet" />
    <?=  $css ?? ""; ?>
</head>

<body>
    <div class="container">
        <nav>
            <div class="menu">
                <div id="logo"><a href="index.php"><img src="assets/img/logo.png"></a></div>
                <ul>
                    <li class="nav-li"><a class="nav-link" href="?action=tous-mes-livres">livres</a></li>
                    <li class="nav-li"><a class="nav-link" href="?action=toutes-mes-illustrations">illustrations</a></li>
                    <li class="nav-li"><a class="nav-link" href="?tous-mes-ateliers">ateliers</a></li>
                    <li class="nav-li"><a class="nav-link" href="?action=contact">contact</a></li>
                </ul>
            </div>
        </nav>
        <div class="content">
            <?= $content ?>
        </div>
    </div>

    <footer>
        <div>
            <p>2026 © Lucie Castel | <a class="nav-link" href="#">Mentions légales</a> | <a class="nav-link" href="#">Politique de confidentialité</a></p>
        </div>
    </footer>
</body>

</html>