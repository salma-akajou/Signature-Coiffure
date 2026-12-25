<?php
/*
 * Menu latéral et barre du haut, communs à toutes les pages admin.
 * Variables à définir avant d'inclure ce fichier :
 * - $pageActuelle : 'dashboard', 'rendez-vous', 'categories', 'prestations',
 *   'coiffeurs' ou 'clients'
 * - $titrePage : le texte affiché dans la barre du haut
 *
 * La page qui inclut ce fichier doit avoir démarré la session et
 * déjà vérifié que la personne connectée est bien l'administrateur.
 */
?>
<!-- MENU LATÉRAL -->
<aside class="offcanvas-lg offcanvas-start sc-admin-sidebar" tabindex="-1" id="menuAdmin" aria-label="Navigation administration">

  <div class="offcanvas-header d-lg-none">
    <h2 class="offcanvas-title sc-admin-mobile-title">Administration</h2>

    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#menuAdmin" aria-label="Fermer le menu"></button>
  </div>

  <div class="sc-admin-sidebar-inner">

    <a class="sc-admin-brand" href="tableau-de-bord.php">
      <span class="sc-admin-monogram" aria-hidden="true">
        <span>S</span>
        <span>C</span>
      </span>

      <span class="sc-admin-brand-name">Signature Coiffure</span>
      <span class="sc-admin-brand-subtitle">Coiffure &amp; Beauté</span>
    </a>

    <p class="sc-admin-space">Espace administration</p>

    <nav class="sc-admin-navigation" aria-label="Menu principal">

      <a href="tableau-de-bord.php" class="sc-admin-nav-link <?= $pageActuelle === 'dashboard' ? 'is-active' : '' ?>" <?= $pageActuelle === 'dashboard' ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-house-door" aria-hidden="true"></i>
        <span>Tableau de bord</span>
      </a>

      <a href="rendez-vous.php" class="sc-admin-nav-link <?= $pageActuelle === 'rendez-vous' ? 'is-active' : '' ?>" <?= $pageActuelle === 'rendez-vous' ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-calendar3" aria-hidden="true"></i>
        <span>Rendez-vous</span>
      </a>

      <a href="categories.php" class="sc-admin-nav-link <?= $pageActuelle === 'categories' ? 'is-active' : '' ?>" <?= $pageActuelle === 'categories' ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-layers" aria-hidden="true"></i>
        <span>Catégories</span>
      </a>

      <a href="prestations.php" class="sc-admin-nav-link <?= $pageActuelle === 'prestations' ? 'is-active' : '' ?>" <?= $pageActuelle === 'prestations' ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-scissors" aria-hidden="true"></i>
        <span>Prestations</span>
      </a>

      <a href="coiffeurs.php" class="sc-admin-nav-link <?= $pageActuelle === 'coiffeurs' ? 'is-active' : '' ?>" <?= $pageActuelle === 'coiffeurs' ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-people" aria-hidden="true"></i>
        <span>Professionnelles</span>
      </a>

      <a href="clients.php" class="sc-admin-nav-link <?= $pageActuelle === 'clients' ? 'is-active' : '' ?>" <?= $pageActuelle === 'clients' ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-person" aria-hidden="true"></i>
        <span>Clientes</span>
      </a>

    </nav>

    <div class="sc-admin-sidebar-bottom">
      <a href="../public/accueil.php" class="sc-admin-nav-link">
        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
        <span>Voir le site</span>
      </a>

      <a href="../public/deconnexion.php" class="sc-admin-nav-link">
        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
        <span>Déconnexion</span>
      </a>
    </div>

  </div>
</aside>

<!-- PARTIE PRINCIPALE -->
<div class="sc-admin-main">

  <!-- BARRE SUPÉRIEURE -->
  <header class="sc-admin-topbar">

    <div class="sc-admin-topbar-left">
      <button type="button" class="sc-admin-menu-toggle d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#menuAdmin" aria-controls="menuAdmin" aria-label="Ouvrir le menu">
        <i class="bi bi-list" aria-hidden="true"></i>
      </button>

      <span class="sc-admin-topbar-title"><?= htmlspecialchars($titrePage) ?></span>
    </div>

    <div class="sc-admin-user">
      <span class="sc-admin-user-initials" aria-hidden="true">
        <?= strtoupper(mb_substr($_SESSION['utilisateur_prenom'], 0, 1)) ?>
      </span>

      <div>
        <strong><?= htmlspecialchars($_SESSION['utilisateur_prenom']) ?></strong>
        <span>Administratrice</span>
      </div>
    </div>

  </header>

  <main class="sc-admin-content">
