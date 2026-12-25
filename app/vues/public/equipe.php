<?php

session_start();

require_once __DIR__ . '/../../controleurs/public/EquipeControleur.php';

$controleur = new EquipeControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'equipe';

$nombre = count($donnees['coiffeurs']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Notre équipe — Signature Coiffure</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="sc-site sc-team-page">

  <?php require __DIR__ . '/../../layouts/public/navbar.php'; ?>

  <main>

    <!-- Introduction -->
    <section class="sc-team-hero" aria-labelledby="titre-equipe">

      <div class="container sc-container">

        <nav aria-label="Fil d’Ariane">
          <ol class="sc-team-breadcrumb">
            <li><a href="accueil.php">Accueil</a></li>
            <li aria-current="page">Notre équipe</li>
          </ol>
        </nav>

        <h1 id="titre-equipe">
          Des talents, une même attention pour vous.
        </h1>

        <p>
          Rencontrez les professionnelles qui vous accompagnent
          et choisissez celle qui prendra soin de vous.
        </p>

      </div>
    </section>

    <div class="container sc-container">

      <!-- Filtre : "#resultats" évite que la page remonte tout en haut après un filtre. -->
      <form method="get" action="equipe.php#resultats" class="sc-team-filter" aria-label="Filtrer les professionnelles">

        <p>Choisir selon votre envie</p>

        <div class="sc-team-filter-field">
          <label for="filtre-prestation">Prestation</label>

          <select id="filtre-prestation" name="prestation" class="form-select" onchange="this.form.submit()">
            <option value="">Toutes les prestations</option>
            <?php foreach ($donnees['prestations'] as $prestation): ?>
              <option value="<?= (int) $prestation['id'] ?>" <?= $donnees['idPrestation'] === (int) $prestation['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($prestation['nom']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

      </form>

      <!-- Équipe -->
      <section id="resultats" class="sc-team-directory" aria-label="Les professionnelles du salon">

        <p class="sc-team-result-count">
          <?= $nombre ?> professionnelle<?= $nombre > 1 ? 's' : '' ?>
        </p>

        <?php if ($nombre === 0): ?>

          <div class="sc-team-empty">
            <i class="bi bi-person" aria-hidden="true"></i>
            <p>Aucune professionnelle ne correspond à cette prestation.</p>
          </div>

        <?php else: ?>

          <div class="sc-team-directory-grid">

            <?php foreach ($donnees['coiffeurs'] as $coiffeur):
              $lienReservation = '../cliente/reserver-rendez-vous.php?professionnel=' . (int) $coiffeur['id'];

              if ($donnees['idPrestation'] !== null) {
                  $lienReservation .= '&prestation=' . $donnees['idPrestation'];
              }
            ?>
              <article class="sc-professional-card" id="<?= strtolower($coiffeur['prenom']) ?>">

                <img
                  src="../../assets/images/<?= htmlspecialchars($coiffeur['photo']) ?>"
                  alt="<?= htmlspecialchars($coiffeur['prenom']) ?>, professionnelle du salon"
                  class="sc-professional-photo"
                  width="600"
                  height="800">

                <div class="sc-professional-content">
                  <h2><?= htmlspecialchars($coiffeur['prenom']) ?></h2>

                  <p class="sc-professional-description">
                    <?= htmlspecialchars($coiffeur['presentation']) ?>
                  </p>

                  <h3>Ses prestations</h3>

                  <ul class="sc-professional-services">
                    <?php foreach ($coiffeur['prestations'] as $prestation): ?>
                      <li><?= htmlspecialchars($prestation['nom']) ?></li>
                    <?php endforeach; ?>
                  </ul>

                  <a href="<?= htmlspecialchars($lienReservation) ?>"
                     class="sc-button sc-button-primary sc-professional-book"
                     aria-label="Réserver avec <?= htmlspecialchars($coiffeur['prenom']) ?>">
                    Réserver avec elle
                  </a>
                </div>

              </article>
            <?php endforeach; ?>

          </div>

        <?php endif; ?>

      </section>

      <!-- Invitation -->
      <section class="sc-team-invitation" aria-label="Découvrir les prestations">

        <p>Votre moment beauté commence par une rencontre.</p>

        <a href="prestations.php" class="sc-text-link">
          Découvrir les prestations
          <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>

      </section>

    </div>

  </main>

  <?php require __DIR__ . '/../../layouts/public/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
