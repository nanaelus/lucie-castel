<?php 
$title = "Lucie Castel";
$css = '<link href="' . BASE_URL . '/assets/css/detail.css" rel="stylesheet" />';
?>

<?php ob_start(); ?>

<main>
    <div class="detail-pictures">
        <?php foreach ($illustration->getMedias() as $m) { ?>
            <img src="<?= BASE_URL . '/' . $m ; ?>" alt="Illustration : <?= $illustration->getName(); ?>" title="<?= $illustration->getName(); ?>">
        <?php } ?>
    </div>
    <div class="about">
        <div class="sticky">
            <h1><?= $illustration->getName(); ?></h1>
            <p class="attendees">Date: <?= $illustration->getDate(); ?></p>
            <p class="summary">Description : <?= $illustration->getDescription(); ?></p>
        </div>
    </div>
</main>

<?php

$content = ob_get_clean();

require('layout.php');