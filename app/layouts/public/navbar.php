<?php
/*
 * Navbar commune à toutes les pages publiques et à l'espace client.
 * La variable $pageActuelle doit être définie avant d'inclure ce fichier
 * (ex. 'accueil', 'prestations', 'equipe'...), pour savoir quel lien
 * mettre en surbrillance.
 *
 * La page qui inclut ce fichier doit avoir démarré la session
 * (session_start()) avant d'afficher le moindre HTML : c'est ce qui
 * permet de savoir ici si un client est connecté, et donc quelle
 * navbar afficher.
 */

$estConnecte = isset($_SESSION['utilisateur_id']);
$estAdmin = $estConnecte && $_SESSION['utilisateur_role'] === 'ADMINISTRATEUR';
?>

<header class="sc-header">
  <nav class="navbar navbar-expand-lg" aria-label="Navigation principale">
    <div class="container sc-container">

      <a href="../public/accueil.php" class="navbar-brand sc-brand" aria-label="Signature Coiffure, accueil">
        <span class="sc-monogram" aria-hidden="true">
          <span>S</span>
          <span>C</span>
        </span>

        <span class="sc-brand-text">
          <span>Signature Coiffure</span>
          <small>COIFFURE &amp; BEAUTÉ</small>
        </span>
      </a>

      <button
        class="navbar-toggler sc-navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navigation"
        aria-controls="navigation"
        aria-expanded="false"
        aria-label="Ouvrir le menu"
      >
        <i class="bi bi-list" aria-hidden="true"></i>
      </button>

      <div class="collapse navbar-collapse" id="navigation">

        <ul class="navbar-nav ms-auto sc-nav-links">
          <li class="nav-item">
            <a href="../public/accueil.php" class="nav-link <?= $pageActuelle === 'accueil' ? 'active' : '' ?>" <?= $pageActuelle === 'accueil' ? 'aria-current="page"' : '' ?>>
              Accueil
            </a>
          </li>

          <li class="nav-item">
            <a href="../public/prestations.php" class="nav-link <?= $pageActuelle === 'prestations' ? 'active' : '' ?>" <?= $pageActuelle === 'prestations' ? 'aria-current="page"' : '' ?>>
              Prestations
            </a>
          </li>

          <li class="nav-item">
            <a href="../public/equipe.php" class="nav-link <?= $pageActuelle === 'equipe' ? 'active' : '' ?>" <?= $pageActuelle === 'equipe' ? 'aria-current="page"' : '' ?>>
              Notre équipe
            </a>
          </li>

          <li class="nav-item">
            <a href="../public/accueil.php#apropos" class="nav-link">
              À propos
            </a>
          </li>
        </ul>

        <div class="sc-nav-actions">
          <?php if (!$estConnecte): ?>

            <a href="../public/connexion.php" class="sc-button sc-button-outline sc-button-small">
              Connexion
            </a>

            <a href="../cliente/reserver-rendez-vous.php" class="sc-button sc-button-primary sc-button-small">
              Réserver
            </a>

          <?php elseif ($estAdmin): ?>

            <a href="../admin/tableau-de-bord.php" class="sc-button sc-button-outline sc-button-small">
              Tableau de bord
            </a>

            <a href="../public/deconnexion.php" class="sc-button sc-button-primary sc-button-small">
              Déconnexion
            </a>

          <?php else: ?>

            <div class="dropdown">
              <button
                class="sc-rdv-profile-toggle"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
                aria-label="Ouvrir le menu de mon compte"
              >
                <span class="sc-rdv-profile-circle">
                  <i class="bi bi-person" aria-hidden="true"></i>
                </span>

                <i class="bi bi-chevron-down" aria-hidden="true"></i>
              </button>

              <ul class="dropdown-menu dropdown-menu-end sc-rdv-dropdown">
                <li>
                  <a
                    class="dropdown-item <?= $pageActuelle === 'mes-rendez-vous' ? 'active' : '' ?>"
                    href="../cliente/mes-rendez-vous.php"
                    <?= $pageActuelle === 'mes-rendez-vous' ? 'aria-current="page"' : '' ?>
                  >
                    <i class="bi bi-calendar3" aria-hidden="true"></i>
                    Mes rendez-vous
                  </a>
                </li>

                <li>
                  <a
                    class="dropdown-item <?= $pageActuelle === 'mon-profil' ? 'active' : '' ?>"
                    href="../cliente/mon-profil.php"
                    <?= $pageActuelle === 'mon-profil' ? 'aria-current="page"' : '' ?>
                  >
                    <i class="bi bi-person" aria-hidden="true"></i>
                    Mon profil
                  </a>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                  <a class="dropdown-item" href="../public/deconnexion.php">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                    Déconnexion
                  </a>
                </li>
              </ul>
            </div>

          <?php endif; ?>
        </div>

      </div>
    </div>
  </nav>
</header>
