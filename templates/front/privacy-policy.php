<?php
$title = 'Lucie Castel';
$css = '<link href="' . BASE_URL . '/assets/css/legal-notices.css" rel="stylesheet" />';
?>
<?php ob_start(); ?>

<main>
    <h1>Politique de confidentialité</h1>
    <section>
        <h2>Responsable du traitement</h2>
        <p>Lucie Castel, pour le site luciecastel.fr. Contact : <a href="mailto:bienvenuechezcastel@gmail.com">bienvenuechezcastel@gmail.com</a></p>
        <p>Le site est réalisé et maintenu par Anaël Arnaud, qui agit pour son compte.</p>
    </section>

    <section>
        <h2>Visite du site</h2>
        <p>Pour vous envoyer les pages, le serveur reçoit l'adresse IP de votre appareil. L'hébergeur conserve des journaux techniques de connexion (adresse IP, date, pages demandées) pour des raisons de sécurité et par obligation légale, pendant 12 mois. Le site ne mesure pas l'audience, ne charge aucune ressource depuis un autre site et ne dépose que des cookies techniques strictement nécessaires à son fonctionnement.</p>
    </section>

    <section>
        <h2>Messages</h2>
        <p>Si vous écrivez via le formulaire de contact, vos données ([nom, adresse e-mail, message : selon vos champs]) sont conservées le temps de vous répondre, puis au plus trois ans après le dernier échange. Elles ne sont pas utilisées à d'autres fins.</p>
    </section>

    <section>
        <h2>Base légale</h2>
        <p>L'intérêt légitime : répondre aux personnes qui nous contactent.</p>
    </section>

    <section>
        <h2>Destinataires</h2>
        <p>Lucie Castel et Anaël Arnaud, qui maintient le site pour son compte. L'hébergeur (OVH, France) et le fournisseur de messagerie ([Google] — [préciser les garanties pour un éventuel transfert hors UE]) traitent ces données pour son compte.</p>
    </section>

    <section>
        <h2>Vos droits</h2>
        <p>Vous pouvez demander l'accès à vos données, leur rectification, leur effacement ou leur limitation, ou vous opposer à leur traitement, en écrivant à <a href="mailto:bienvenuechezcastel@gmail.com">bienvenuechezcastel@gmail.com</a>. Vous pouvez aussi adresser une réclamation à la CNIL : <a href="https://www.cnil.fr">www.cnil.fr</a>.</p>
    </section>
</main>
<?php
$content = ob_get_clean();
require('layout.php');