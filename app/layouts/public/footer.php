<?php
  $estConnecteFooter = isset($_SESSION['utilisateur_id']);
  $estAdminFooter = $estConnecteFooter && $_SESSION['utilisateur_role'] === 'ADMINISTRATEUR';
?>

<footer class="sc-footer">
  <div class="container sc-container">

    <div class="row g-4 g-lg-5">

      <div class="col-lg-4">
        <a href="../public/accueil.php" class="sc-brand sc-footer-brand" aria-label="Signature Coiffure, accueil">
          <span class="sc-monogram" aria-hidden="true">
            <span>S</span>
            <span>C</span>
          </span>

          <span class="sc-brand-text">
            <span>Signature Coiffure</span>
            <small>COIFFURE &amp; BEAUTÉ</small>
          </span>
        </a>
      </div>

      <div class="col-6 col-md-4 col-lg-2">
        <h2>Le salon</h2>

        <ul class="sc-footer-links">
          <li><a href="../public/accueil.php">Accueil</a></li>
          <li><a href="../public/prestations.php">Prestations</a></li>
          <li><a href="../public/equipe.php">Notre équipe</a></li>
          <li><a href="../public/accueil.php#apropos">À propos</a></li>
        </ul>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <h2>Votre espace</h2>

        <ul class="sc-footer-links">
          <?php if ($estAdminFooter): ?>
            <li><a href="../admin/tableau-de-bord.php">Tableau de bord</a></li>
          <?php elseif ($estConnecteFooter): ?>
            <li><a href="../cliente/mes-rendez-vous.php">Mes rendez-vous</a></li>
            <li><a href="../cliente/mon-profil.php">Mon profil</a></li>
          <?php else: ?>
            <li><a href="../public/connexion.php">Connexion</a></li>
            <li><a href="../public/inscription.php">Créer un compte</a></li>
          <?php endif; ?>
        </ul>
      </div>

      <div class="col-md-4 col-lg-3">
        <h2>Nous trouver</h2>

        <ul class="sc-footer-contact">
          <li>
            <i class="bi bi-geo-alt" aria-hidden="true"></i>
            <span>12 Rue de la Convalescence, 97600 Mamoudzou</span>
          </li>

          <li>
            <i class="bi bi-telephone" aria-hidden="true"></i>
            <span>0269 61 23 45</span>
          </li>

          <li>
            <i class="bi bi-clock" aria-hidden="true"></i>
            <span>Lundi–samedi : 10 h–21 h</span>
          </li>

          <li>
            <i class="bi bi-calendar-x" aria-hidden="true"></i>
            <span>Dimanche fermé</span>
          </li>
        </ul>
      </div>

    </div>

    <div class="sc-footer-bottom">
      <p>© Signature Coiffure — Coiffure &amp; Beauté. Tous droits réservés.</p>
    </div>

  </div>
</footer>
