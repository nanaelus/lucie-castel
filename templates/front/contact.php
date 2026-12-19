<?php 
$title = "Lucie Castel"; 
$css = '<link href="' . BASE_URL . '/assets/css/contact.css" rel="stylesheet">';
?>


<?php ob_start(); ?>

<main>
    <section class="contact">
        <figure class="img-legend">
            <img src="<?= BASE_URL ?>/assets/img/contact.jpg" alt="Photo de Lucie Castel" title="Lucie Castel" class="contact-image">
            <figcaption>©Fanny Trichet</figcaption>
        </figure>

        <div class="contact-text">
            <p>Autrice de bd et illustratrice basée dans le vignoble nantais, je partage un atelier avec les autres membres du collectif Papier Sensible.</p>
            <p>Je me suis plongée pleinement dans la pratique de la bande dessinée en 2016 quand Nicole Augereau et Grégory Jarry m’ont proposé de dessiner les trois tomes des Voyages en Égypte et en Nubie de Giambattista Belzoni. J’ai depuis partagé mon temps entre la création, le graphisme et l’assistanat d’édition au sein des éditions FLBLB.</p>
            <p>J’ai collaboré avec Grégory et Nicole sur plusieurs projets et ce n’est pas prêts de s’arrêter : les aventures des Belzoni aux éditions FLBLB, Les bourrinologues chez Bande d’ado (Milan), Vent debout (Delcourt). Chaque livre nous permet de développer une écriture commune vivante et fluide.</p>
            <p>En 2019, je me lance aux côtés de Grégory Jarry et de Robin Cousin dans la réalisation de la trilogie de science fiction Avaler la Lune aux éditions Casterman. Ce nouveau projet me sort de ma zone de confort et me demande de développer un langage visuel inédit. Je change pour l’occasion d’outil, je passe du crayon de papier au stylo-plume.</p>
            <p>Et parce qu’il n’y a pas que la bande dessinée dans la vie, je m’amuse en réalisant des flip-books, tous parus aux éditions FLBLB. J’aime ce medium exigeant mais qui me permet de laisser libre court à ma malice.</p>
        </p>
        </div>
    </section>

    <form action="index.php?action=mail" method="post" class="contact-formulaire">
        <fieldset>
            <legend>Me contacter</legend>
            <div class="form-row">
                <label for="name">Nom</label>
                <div class="input-grid">
                    <input type="text" id="name" name="name" placeholder="Votre nom">
                </div>
            </div>

            <div class="form-row">
                <label for="email">Email</label>
                <div class="input-grid">
                    <input type="email" id="email" name="email" placeholder="Votre email">
                </div>
            </div>

            <div class="form-row">
                <label for="message">Message</label>
                <div class="input-grid">
                    <textarea id="message" name="message" placeholder="Votre message" rows="5" cols="50"></textarea>
                </div>
            </div>

            <button type="submit">Envoyer</button>

        </fieldset>
        
    </form>
</main>



<?php 
$content = ob_get_clean();
require('layout.php');