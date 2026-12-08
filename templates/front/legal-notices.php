<?php
$title = 'Lucie Castel';
$css = '<link href="' . BASE_URL . '/assets/css/legal-notices.css" rel="stylesheet" />';
?>
<?php ob_start(); ?>

<main>
  <h1>Mentions légales</h1>

  <section>
    <h2>Éditeur</h2>
    <p>Ce site est édité par Anaël ARNAUD, particulier, pour Lucie Castel.</p><br>
    <p>Contact:</p>
    <ul>
      <li>Lucie Castel: <a href="mailto:bienvenuechezcastel@gmail.com">bienvenuechezcastel@gmail.com</a></li>
      <li>Anaël ARNAUD: <a href="mailto:anael.arnaud@laposte.net">anael.arnaud@laposte.net</a></li>
    </ul>
  </section>

  <section>
    <h2>Hébergeur</h2>
    <p>OVH SAS</p>
    <p>2 rue Kellermann, 59100 Roubaix, France</p>
    <p>Téléphone: 1007 (depuis la France) et le +33 9 72 10 10 07 (depuis l'étranger)</p>
  </section>

  <section>
    <h2>Données personnelles</h2>
    <p>Voir la <a href="<?= BASE_URL ?>/politique-confidentialite">politique de confidentialité</a>.</p>
  </section>

  <section>
    <h2>Propriété intellectuelle</h2>
    <p>Le logo, les textes, images et vidéos présents sur ce site sont la propriété exclusive de Lucie Castel.</p>
    <p>Toute reproduction ou représentation totale ou partielle de ce site par quelque procédé que ce soit, sans autorisation expresse, est interdite.</p>
  </section>
  
</main>
<?php
$content = ob_get_clean();
require('layout.php');