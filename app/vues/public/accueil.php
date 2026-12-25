<?php

// Doit être tout en haut, avant le moindre affichage : nécessaire pour
// savoir si un client est connecté (utilisé par la navbar partagée).
session_start();

require_once __DIR__ . '/../../controleurs/public/AccueilControleur.php';
require_once __DIR__ . '/../../modeles/Coiffeur.php';

$controleur = new AccueilControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'accueil';

// Vient de InscriptionControleur, juste après la création du compte.
$bienvenue = isset($_GET['bienvenue']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Signature Coiffure — Coiffure &amp; Beauté</title>

  <meta name="description" content="Découvrez Signature Coiffure : coiffure, beauté des ongles, soins et bien-être. Réservez votre rendez-vous en ligne.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="sc-site sc-accueil-page">

  <?php require __DIR__ . '/../../layouts/public/navbar.php'; ?>

  <main>

    <?php if ($bienvenue): ?>
      <div class="container sc-container">
        <div class="alert alert-success mt-3" role="alert">
          Bienvenue <?= htmlspecialchars($_SESSION['utilisateur_prenom']) ?> ! Votre compte a bien été créé, vous êtes maintenant connecté(e).
        </div>
      </div>
    <?php endif; ?>

    <!-- Présentation principale -->
    <section class="sc-hero" aria-labelledby="titre-accueil">

      <div class="container sc-container">
        <div class="row align-items-center g-4">

          <div class="col-lg-6">

            <div class="sc-hero-content">
              <p class="sc-eyebrow">Votre parenthèse beauté</p>

              <h1 id="titre-accueil">
                Révélez votre beauté,
                à votre façon.
              </h1>

              <p class="sc-hero-description">
                Coiffure, soins et beauté des ongles :
                prenez du temps pour vous,
                entre des mains expertes.
              </p>

              <div class="sc-hero-actions">
                <a href="../cliente/reserver-rendez-vous.php" class="sc-button sc-button-primary">
                  Réserver un rendez-vous
                </a>

                <a href="prestations.php" class="sc-button sc-button-outline">
                  Découvrir nos prestations
                </a>
              </div>
            </div>

          </div>

          <div class="col-lg-6">

            <div class="sc-hero-photos">
              <img
                class="sc-hero-hair"
                src="../../assets/images/hero-coiffure.png"
                alt="Femme souriante avec une coiffure ondulée"
                width="700"
                height="900"
                fetchpriority="high">

              <img
                class="sc-hero-nails"
                src="../../assets/images/hero-ongles.png"
                alt="Manucure avec un vernis rose délicat"
                width="500"
                height="650">
            </div>

          </div>

        </div>
      </div>
    </section>

    <!-- Univers de prestations -->
    <nav class="sc-universes" aria-label="Nos univers beauté">
      <div class="container sc-container">
        <div class="sc-universes-list">

          <a href="prestations.php?categorie=1">
            <i class="bi bi-scissors" aria-hidden="true"></i>
            <span>Coiffure</span>
          </a>

          <a href="prestations.php?categorie=2">
            <i class="bi bi-brush" aria-hidden="true"></i>
            <span>Onglerie</span>
          </a>

          <a href="prestations.php?categorie=3">
            <i class="bi bi-flower1" aria-hidden="true"></i>
            <span>Soins du visage</span>
          </a>

          <a href="prestations.php?categorie=4">
            <i class="bi bi-water" aria-hidden="true"></i>
            <span>Bien-être</span>
          </a>

          <a href="prestations.php?categorie=5">
            <i class="bi bi-stars" aria-hidden="true"></i>
            <span>Maquillage</span>
          </a>

        </div>
      </div>
    </nav>

    <!-- Prestations -->
    <section class="sc-section" aria-labelledby="titre-prestations">

      <div class="container sc-container">

        <div class="sc-section-heading">
          <h2 id="titre-prestations">
            Des envies, des attentions, votre signature.
          </h2>

          <a href="prestations.php" class="sc-text-link">
            Toutes nos prestations
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </a>
        </div>

        <div class="row g-3 g-xl-4">

          <?php foreach ($donnees['prestations'] as $prestation): ?>
            <div class="col-6 col-lg-3">
              <a href="../cliente/reserver-rendez-vous.php?prestation=<?= (int) $prestation['id'] ?>" class="sc-service-card">

                <img
                  src="../../assets/images/<?= htmlspecialchars($prestation['photo']) ?>"
                  alt="<?= htmlspecialchars($prestation['nom']) ?>"
                  width="600"
                  height="450"
                  loading="lazy">

                <div class="sc-service-caption">
                  <h3><?= htmlspecialchars($prestation['nom']) ?></h3>
                </div>
              </a>
            </div>
          <?php endforeach; ?>

        </div>

      </div>
    </section>

    <!-- À propos -->
    <section class="sc-about" id="apropos" aria-labelledby="titre-apropos">

      <div class="container sc-container">
        <div class="row align-items-center g-4 g-xl-5">

          <div class="col-lg-6">
            <img
              class="sc-about-photo"
              src="../../assets/images/salon-interieur.png"
              alt="Intérieur lumineux du salon Signature Coiffure"
              width="900"
              height="600"
              loading="lazy">
          </div>

          <div class="col-lg-6">
            <div class="sc-about-content">
              <h2 id="titre-apropos">
                Un salon, toutes vos envies de beauté.
              </h2>

              <p>
                Une équipe attentive, passionnée et à l’écoute de vos
                envies, pour des soins et des prestations sur mesure.
              </p>

              <p>
                Ici, chaque rendez-vous est un moment pour vous :
                détente, confiance et plaisir de prendre soin de soi.
              </p>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Équipe -->
    <section class="sc-section sc-team-section" aria-labelledby="titre-equipe">

      <div class="container sc-container">

        <div class="sc-section-heading">
          <h2 id="titre-equipe">
            Les mains expertes derrière votre sourire.
          </h2>

          <a href="equipe.php" class="sc-text-link">
            Rencontrer toute l’équipe
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </a>
        </div>

        <div class="row g-3 g-xl-4">

          <?php foreach ($donnees['coiffeurs'] as $coiffeur): ?>
            <div class="col-6 col-lg-3">
              <a href="equipe.php#<?= strtolower($coiffeur['prenom']) ?>" class="sc-team-card">
                <img
                  src="../../assets/images/<?= htmlspecialchars($coiffeur['photo']) ?>"
                  alt="<?= htmlspecialchars($coiffeur['prenom']) ?>, professionnelle chez Signature Coiffure"
                  width="600"
                  height="550"
                  loading="lazy">

                <div class="sc-team-caption">
                  <h3><?= htmlspecialchars($coiffeur['prenom']) ?></h3>
                  <p><?= htmlspecialchars(Coiffeur::specialitePrincipale((int) $coiffeur['id'])) ?></p>
                </div>
              </a>
            </div>
          <?php endforeach; ?>

        </div>

      </div>
    </section>

    <!-- Fonctionnement -->
    <section class="sc-how" aria-labelledby="titre-fonctionnement">

      <div class="container sc-container">

        <h2 id="titre-fonctionnement">
          Votre rendez-vous, tout simplement.
        </h2>

        <div class="row g-4 sc-how-steps">

          <div class="col-md-4">
            <article class="sc-step">
              <span class="sc-step-number" aria-hidden="true">01</span>

              <h3>Choisissez votre prestation</h3>

              <p>
                Coiffure, beauté des ongles, soin du visage
                ou massage : à vous de décider.
              </p>
            </article>
          </div>

          <div class="col-md-4">
            <article class="sc-step">
              <span class="sc-step-number" aria-hidden="true">02</span>

              <h3>Trouvez votre créneau</h3>

              <p>
                Sélectionnez le jour et l’heure qui vous
                conviennent, en toute simplicité.
              </p>
            </article>
          </div>

          <div class="col-md-4">
            <article class="sc-step">
              <span class="sc-step-number" aria-hidden="true">03</span>

              <h3>Profitez de votre moment</h3>

              <p>
                Installez-vous, détendez-vous et laissez
                notre équipe prendre soin de vous.
              </p>
            </article>
          </div>

        </div>

      </div>
    </section>

    <!-- Invitation à réserver -->
    <section class="sc-booking-section" aria-labelledby="titre-reservation">

      <div class="container sc-container">

        <div class="sc-booking-banner">

          <h2 id="titre-reservation">
            Une heure pour vous.<br>
            Un rendez-vous qui change tout.
          </h2>

          <a href="../cliente/reserver-rendez-vous.php" class="sc-button sc-button-primary">
            Réserver mon créneau
          </a>

        </div>

      </div>
    </section>

  </main>

  <?php require __DIR__ . '/../../layouts/public/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
