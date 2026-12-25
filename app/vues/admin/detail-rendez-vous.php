<?php

session_start();

if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: ../public/connexion.php');
    exit;
}

if ($_SESSION['utilisateur_role'] !== 'ADMINISTRATEUR') {
    header('Location: ../public/accueil.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/DetailRendezVousControleur.php';

$controleur = new DetailRendezVousControleur();
$donnees = $controleur->afficher();
$rdv = $donnees['rendezVous'];

$pageActuelle = 'rendez-vous';
$titrePage = 'Rendez-vous';

$badges = [
    'CONFIRME' => ['Confirmé', 'sc-admin-badge-confirmed'],
    'TERMINE' => ['Terminé', 'sc-admin-badge-completed'],
    'ANNULE' => ['Annulé', 'sc-admin-badge-cancelled'],
];

$mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

if ($rdv !== null) {
    [$libelleStatut, $classeBadge] = $badges[$rdv['statut']];
    $heureFin = sprintf('%02d', ((int) substr($rdv['heure_debut'], 0, 2)) + 1);
    $dateFormatee = (int) date('j', strtotime($rdv['date_rendez_vous'])) . ' ' . $mois[(int) date('n', strtotime($rdv['date_rendez_vous']))] . ' ' . date('Y', strtotime($rdv['date_rendez_vous']));

    $messagesStatut = [
        'CONFIRME' => 'confirmé et à venir.',
        'TERMINE' => 'terminé.',
        'ANNULE' => 'annulé.',
    ];
    $messageStatut = $messagesStatut[$rdv['statut']];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Détail du rendez-vous — Signature Coiffure</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="sc-admin-body">

  <?php require __DIR__ . '/../../layouts/admin/header.php'; ?>

    <!-- EN-TÊTE -->
    <div class="sc-admin-page-heading">
      <div>
        <h1>Détail du rendez-vous</h1>
        <p>Les informations de la réservation et les coordonnées de la cliente.</p>
      </div>
    </div>

    <a href="rendez-vous.php" class="sc-admin-detail-back">
      <i class="bi bi-arrow-left" aria-hidden="true"></i>
      Retour aux rendez-vous
    </a>

    <?php if ($rdv === null): ?>

      <p class="sc-admin-rdv-empty">Ce rendez-vous est introuvable.</p>

    <?php else: ?>

      <!-- INFORMATIONS DU RENDEZ-VOUS -->
      <article class="sc-admin-detail-card" aria-labelledby="titre-prestation">

        <div class="sc-admin-detail-photo-wrap">
          <img src="../../assets/images/<?= htmlspecialchars($rdv['prestation_photo']) ?>" alt="<?= htmlspecialchars($rdv['prestation']) ?>" class="sc-admin-detail-photo">
        </div>

        <div class="sc-admin-detail-content">

          <p class="sc-admin-detail-category"><?= htmlspecialchars($rdv['categorie']) ?></p>

          <div class="sc-admin-detail-title-row">
            <h2 id="titre-prestation"><?= htmlspecialchars($rdv['prestation']) ?></h2>
            <span class="sc-admin-badge <?= $classeBadge ?>"><?= $libelleStatut ?></span>
          </div>

          <p class="sc-admin-detail-description"><?= htmlspecialchars($rdv['prestation_description']) ?></p>

          <dl class="sc-admin-detail-grid">

            <div class="sc-admin-detail-item">
              <i class="bi bi-calendar3" aria-hidden="true"></i>
              <div>
                <dt>Date</dt>
                <dd>
                  <time datetime="<?= $rdv['date_rendez_vous'] ?>"><?= $dateFormatee ?></time>
                </dd>
              </div>
            </div>

            <div class="sc-admin-detail-item">
              <i class="bi bi-clock" aria-hidden="true"></i>
              <div>
                <dt>Horaire</dt>
                <dd><?= substr($rdv['heure_debut'], 0, 2) ?> h – <?= $heureFin ?> h</dd>
              </div>
            </div>

            <div class="sc-admin-detail-item">
              <i class="bi bi-person" aria-hidden="true"></i>
              <div>
                <dt>Professionnelle</dt>
                <dd><?= htmlspecialchars($rdv['coiffeur_prenom'] . ' ' . $rdv['coiffeur_nom']) ?></dd>
              </div>
            </div>

            <div class="sc-admin-detail-item">
              <i class="bi bi-tag" aria-hidden="true"></i>
              <div>
                <dt>Prix réservé</dt>
                <dd><?= number_format((float) $rdv['prix_reserve'], 0, ',', ' ') ?> €</dd>
              </div>
            </div>

          </dl>

        </div>
      </article>

      <!-- COORDONNÉES CLIENTE -->
      <section class="sc-admin-detail-client" aria-labelledby="titre-cliente">
        <h2 id="titre-cliente">La cliente</h2>

        <dl class="sc-admin-detail-client-grid">

          <div class="sc-admin-detail-client-item">
            <i class="bi bi-person" aria-hidden="true"></i>
            <div>
              <dt>Nom et prénom</dt>
              <dd><?= htmlspecialchars($rdv['client_prenom'] . ' ' . $rdv['client_nom']) ?></dd>
            </div>
          </div>

          <div class="sc-admin-detail-client-item">
            <i class="bi bi-telephone" aria-hidden="true"></i>
            <div>
              <dt>Téléphone</dt>
              <dd><a href="tel:<?= htmlspecialchars($rdv['client_telephone']) ?>"><?= htmlspecialchars($rdv['client_telephone']) ?></a></dd>
            </div>
          </div>

          <div class="sc-admin-detail-client-item">
            <i class="bi bi-envelope" aria-hidden="true"></i>
            <div>
              <dt>Adresse e-mail</dt>
              <dd><a href="mailto:<?= htmlspecialchars($rdv['client_email']) ?>"><?= htmlspecialchars($rdv['client_email']) ?></a></dd>
            </div>
          </div>

        </dl>
      </section>

      <!-- INFORMATION -->
      <div class="sc-admin-detail-notice">
        <i class="bi bi-clock" aria-hidden="true"></i>
        <p>Ce rendez-vous est <strong><?= $messageStatut ?></strong></p>
      </div>

      <?php if ($rdv['statut'] === 'CONFIRME'): ?>
        <a href="modifier-rendez-vous.php?id=<?= $rdv['id'] ?>" class="sc-admin-button mt-3">
          <i class="bi bi-pencil" aria-hidden="true"></i>
          Modifier ce rendez-vous
        </a>
      <?php endif; ?>

    <?php endif; ?>

  <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
