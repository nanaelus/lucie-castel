<?php 
$title = 'Lucie Castel';
$css = '<link href="./assets/css/detail.css" rel="stylesheet" />';
?>

<?php ob_start(); ?>

<main>
    <div class="detail-pictures">
        <?php foreach ($book->medias as $m) { ?>
            <img src="<?= $m; ?>">
        <?php } ?>
    </div>
    <div class="about">
        <h1><?php echo $book->getName(); ?></h1>
        <p>Date: <?php echo $book->getDate(); ?></p>
        <p>Attendees: <?php echo $book->getAttendees(); ?></p>
        <p>Summary: <?php echo $book->getSummary(); ?></p>
        <p>ISBN: <?php echo $book->getIsbn(); ?></p>
    </div>

</main>



<?php
$content = ob_get_clean();

require('layout.php');