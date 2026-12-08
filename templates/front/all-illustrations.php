<?php 
$title = 'Lucie Castel';
$css = '<link href="./assets/css/overview-page.css" rel="stylesheet" />';
?>

<?php ob_start(); ?>

<main>
<?php if ($illustrations) {
    foreach ($illustrations as $i) { ?>
    <div class="book">
        <a href="index.php?action=toutes-mes-illustrations&slug=<?= $i->getSlug() ?>"><img class="item-img" src="<?= $i->file_path[0] ? $i->file_path[0] : 'assets/img/none.jpg'; ?>" alt="Illustration : <?= $i->getName(); ?>" title="<?= $i->getName(); ?>"></a>
    </div>
    <?php } 
} else {
        echo "<p>No illustrations available.</p>";
    } ?>

</main>
<?php $content = ob_get_clean();

require('layout.php');