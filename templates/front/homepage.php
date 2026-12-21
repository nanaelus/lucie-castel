<?php 
$title = 'Lucie Castel';
$css = '<link href="' . BASE_URL . '/assets/css/homepage.css" rel="stylesheet" />';
?>



<?php ob_start(); ?>

<?php if ($randomBook === null){?>
    <p>No books available.</p>
<?php } else { ?>
<a class="highlighted-book-page" href="<?= BASE_URL ?>/mes-livres/<?= $randomBook->getSlug(); ?>"><img class="homepage-image" src="<?= BASE_URL . '/' . ($randomBook->getFilePath() ? $randomBook->getFilePath() : 'assets/img/none.jpg') ?>" alt="Couverture du livre <?= $randomBook->getName(); ?>" title="<?= $randomBook->getName(); ?>" /></a>
<?php
}
$content = ob_get_clean();

require('layout.php');