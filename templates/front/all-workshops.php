<?php 
$title = 'Lucie Castel';
$css = "<link href='./assets/css/workshop.css' rel='stylesheet' />";
?>

<?php ob_start(); ?>
<header>
        <img src="<?= $banner ; ?>" alt="Bannière de la page">
</header>
<main>
    <?php foreach ($workshops as $w) { ?>
        <section>
            <h2><?= $w->getType() ; ?></h3>
            <p><?= $w->getDescription() ; ?></p>
</section>
    <?php } ?>
</main>




<?php $content = ob_get_clean();

require('layout.php');