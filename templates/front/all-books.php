<?php 
$title = 'Lucie Castel';
$css = '<link href="' . BASE_URL . '/assets/css/overview-page.css" rel="stylesheet" />';
?>

<?php ob_start(); ?>


<main>
<?php if ($books) {
    foreach ($books as $b) { ?>
    <div class="book">
        <a href="<?= BASE_URL ?>/mes-livres/<?= $b->getSlug() ?>"><img class="item-img" src="<?= BASE_URL . '/' . ($b->getFilePath() ? $b->getFilePath() : 'assets/img/none.jpg') ?>" alt="Couverture du livre <?= $b->getName() ?>" title="<?= $b->getName() ?>"></a>
    </div>
    <?php } 
} else {
        echo "<p>No books available.</p>";
    }

?>

</main>
<?php
$content = ob_get_clean();

require('layout.php');