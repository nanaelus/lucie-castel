<?php 
$title = 'Lucie Castel';
$css = '<link href="./assets/css/homepage.css" rel="stylesheet" />';
?>



<?php ob_start(); ?>

<?php if ($randomBook === null){?>
    <p>No books available.</p>
<?php } else { ?>
<a class="highlighted-book-page" href="index.php?action=tous-mes-livres&id=<?= $randomBook->getId(); ?>"><img class="homepage-image" src="<?= $randomBook->file_path ? $randomBook->file_path : 'assets\img\none.jpg' ?>" alt="Couverture du livre <?= $randomBook->getName(); ?>" title="<?= $randomBook->getName(); ?>" /></a>
<?php
}
$content = ob_get_clean();

require('layout.php');