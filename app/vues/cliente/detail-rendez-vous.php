<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'CLIENT') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/cliente/DetailRendezVousControleur.php';

$controleur = new DetailRendezVousControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'mes-rendez-vous';

$rdv = $donnees['rendezVous'];

$badges = [
    'CONFIRME' => ['Confirmé', 'sc-detail-badge-confirmed', 'bi-check2', 'bi-calendar-check', 'Votre rendez-vous est confirmé. Le paiement s\'effectue au salon.'],
    'TERMINE' => ['Terminé', 'sc-detail-badge-completed', 'bi-check2-circle', 'bi-check2-circle', 'Ce rendez-vous est terminé. Merci de votre visite chez Signature Coiffure.'],
    'ANNULE' => ['Annulé', 'sc-detail-badge-cancelled', 'bi-x-circle', 'bi-calendar-x', 'Ce rendez-vous a été annulé. Vous pouvez effectuer une nouvelle réservation.'],
];

$estAnnulable = $rdv !== null && $rdv['statut'] === 'CONFIRME'
    && strtotime($rdv['date_rendez_vous'] . ' ' . $rdv['heure_debut']) > time();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Mon rendez-vous — Signature Coiffure</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="sc-site">

  <?php require __DIR__ . '/../../layouts/public/navbar.php'; ?>

  <main class="sc-detail-page">
    <div class="container sc-container">

      <nav class="sc-detail-breadcrumb" aria-label="Fil d'Ariane">
        <a href="../public/accueil.php">Accueil</a>
        <span aria-hidden="true">/</span>
        <a href="mes-rendez-vous.php">Mes rendez-vous</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Détail</span>
      </nav>

      <header class="sc-detail-heading">
        <p class="sc-detail-eyebrow">Votre parenthèse beauté</p>
        <h1>Mon rendez-vous</h1>

        <a href="mes-rendez-vous.php" class="sc-detail-back">
          <i class="bi bi-arrow-left" aria-hidden="true"></i>
          Retour à mes rendez-vous
        </a>
      </header>

      <?php if ($rdv === null): ?>

        <div class="sc-detail-empty">
          <i class="bi bi-calendar-x" aria-hidden="true"></i>
          <h2>Rendez-vous introuvable</h2>
          <p>Ce rendez-vous n'est pas disponible.</p>

          <a href="mes-rendez-vous.php" class="sc-detail-back">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Retour à mes rendez-vous
          </a>
        </div>

      <?php else: ?>

        <?php [$libelle, $classeBadge, $icone, $iconeInfo, $texteInfo] = $badges[$rdv['statut']]; ?>

        <?php if ($donnees['messageAnnulation']): ?>
          <p class="sc-detail-message <?= $donnees['succesAnnulation'] ? '' : 'sc-detail-message-erreur' ?>" role="status"><?= htmlspecialchars($donnees['messageAnnulation']) ?></p>
        <?php endif; ?>

        <div>
          <article class="sc-detail-card">

            <div class="sc-detail-photo-wrap">
              <img class="sc-detail-photo" src="../../assets/images/<?= htmlspecialchars($rdv['prestation_photo']) ?>" alt="<?= htmlspecialchars($rdv['prestation']) ?>">
            </div>

            <div class="sc-detail-content">
              <p class="sc-detail-category"><?= htmlspecialchars($rdv['categorie']) ?></p>

              <div class="sc-detail-title-row">
                <h2><?= htmlspecialchars($rdv['prestation']) ?></h2>
                <span class="sc-detail-badge <?= $classeBadge ?>">
                  <i class="bi <?= $icone ?>" aria-hidden="true"></i>
                  <?= $libelle ?>
                </span>
              </div>

              <p class="sc-detail-description"><?= htmlspecialchars($rdv['prestation_description']) ?></p>

              <dl class="sc-detail-grid">
                <div class="sc-detail-item">
                  <i class="bi bi-calendar3" aria-hidden="true"></i>
                  <div>
                    <dt>Date</dt>
                    <dd><time><?= date('d', strtotime($rdv['date_rendez_vous'])) ?> <?= date('M', strtotime($rdv['date_rendez_vous'])) ?>. <?= date('Y', strtotime($rdv['date_rendez_vous'])) ?></time></dd>
                  </div>
                </div>

                <div class="sc-detail-item">
                  <i class="bi bi-clock" aria-hidden="true"></i>
                  <div>
                    <dt>Horaire</dt>
                    <dd><?= substr($rdv['heure_debut'], 0, 5) ?> – <?= sprintf('%02d:00', ((int) substr($rdv['heure_debut'], 0, 2)) + 1) ?></dd>
                  </div>
                </div>

                <div class="sc-detail-item">
                  <i class="bi bi-person" aria-hidden="true"></i>
                  <div>
                    <dt>Professionnelle</dt>
                    <dd><?= htmlspecialchars($rdv['coiffeur_prenom'] . ' ' . $rdv['coiffeur_nom']) ?></dd>
                  </div>
                </div>

                <div class="sc-detail-item">
                  <i class="bi bi-tag" aria-hidden="true"></i>
                  <div>
                    <dt>Prix réservé</dt>
                    <dd><?= number_format((float) $rdv['prix_reserve'], 0, ',', ' ') ?> €</dd>
                  </div>
                </div>
              </dl>

              <div class="sc-detail-contact">
                <i class="bi bi-telephone" aria-hidden="true"></i>
                <div>
                  <span>Téléphone de contact</span>
                  <strong><?= htmlspecialchars($rdv['client_telephone']) ?></strong>
                </div>
              </div>
            </div>
          </article>

          <div class="sc-detail-notice <?= $rdv['statut'] === 'ANNULE' ? 'sc-detail-notice-cancelled' : '' ?>">
            <i class="bi <?= $iconeInfo ?>" aria-hidden="true"></i>
            <p><?= $texteInfo ?></p>
          </div>

          <?php if ($estAnnulable): ?>
            <div class="sc-detail-cancel-zone">
              <form method="post" action="detail-rendez-vous.php?id=<?= $rdv['id'] ?>" onsubmit="return confirm('Voulez-vous annuler ce rendez-vous ?');">
                <button type="submit" name="annuler" value="1" class="sc-detail-cancel-button">Annuler le rendez-vous</button>
              </form>
              <p>Annulation possible avant le début du rendez-vous.</p>
            </div>
          <?php endif; ?>

        </div>

      <?php endif; ?>

    </div>
  </main>

  <?php require __DIR__ . '/../../layouts/public/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
