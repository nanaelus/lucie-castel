<?php 
$title = 'Lucie Castel';
$css = '<link href="' . BASE_URL . '/assets/css/detail.css" rel="stylesheet" />';
?>

<?php ob_start(); ?>

<main>
    <div class="detail-pictures">
        <?php foreach ($book->getMedias() as $m) { ?>
            <img src="<?= BASE_URL . '/' . $m; ?>" alt="Image du livre <?= $book->getName(); ?>" title="<?= $book->getName(); ?>">
        <?php } ?>
    </div>
    <div class="about">
        <div class="sticky">
            <h1><?php echo $book->getName(); ?></h1>
            <p class="attendees"><?php echo $book->getAttendees(); ?></p>
            <p class="summary"><?php echo $book->getSummary(); ?></p>
            <p class="isbn">ISBN: <?php echo $book->getIsbn(); ?></p>
            <p class="more">Plus d'info<p>
        </div>
    </div>
    

</main>



<?php
$content = ob_get_clean();

require('layout.php');