<?php 
$title = 'Lucie Castel';
$css = '<link href="' . BASE_URL . '/assets/css/overview-page.css" rel="stylesheet" />';
?>

<?php ob_start(); ?>

<main>
<?php if ($illustrations) {
    foreach ($illustrations as $i) { ?>
    <div class="book">
        <a href="<?= BASE_URL ?>/mes-illustrations/<?= $i->getSlug() ?>"><img class="item-img" src="<?= BASE_URL . '/' . ($i->file_path[0] ? $i->file_path[0] : BASE_URL . '/assets/img/none.jpg') ?>" alt="Illustration : <?= $i->getName(); ?>" title="<?= $i->getName(); ?>"></a>
    </div>
    <?php } 
} else {
        echo "<p>No illustrations available.</p>";
    } ?>

</main>
<?php $content = ob_get_clean();

require('layout.php');