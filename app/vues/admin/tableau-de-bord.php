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

require_once __DIR__ . '/../../controleurs/admin/TableauDeBordControleur.php';

$controleur = new TableauDeBordControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'dashboard';
$titrePage = 'Tableau de bord';

$badges = [
    'CONFIRME' => ['Confirmé', 'sc-admin-badge-confirmed'],
    'TERMINE' => ['Terminé', 'sc-admin-badge-completed'],
    'ANNULE' => ['Annulé', 'sc-admin-badge-cancelled'],
];

$joursSemaine = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
$mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
$dateDuJour = $joursSemaine[(int) date('w')] . ' ' . (int) date('j') . ' ' . $mois[(int) date('n')] . ' ' . date('Y');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Administration — Signature Coiffure</title>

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
        <h1>Tableau de bord</h1>
        <p>L'essentiel pour organiser votre journée au salon.</p>
      </div>

      <time class="sc-admin-date"><?= $dateDuJour ?></time>
    </div>

    <!-- INDICATEURS -->
    <section aria-label="Chiffres essentiels">
      <div class="row g-3">

        <div class="col-sm-6 col-xl-3">
          <article class="sc-admin-stat">
            <i class="bi bi-calendar3" aria-hidden="true"></i>
            <h2>Rendez-vous du jour</h2>
            <p><?= count($donnees['rendezVousDuJour']) ?></p>
          </article>
        </div>

        <div class="col-sm-6 col-xl-3">
          <article class="sc-admin-stat">
            <i class="bi bi-calendar-week" aria-hidden="true"></i>
            <h2>Rendez-vous à venir</h2>
            <p><?= $donnees['totalRendezVousAVenir'] ?></p>
          </article>
        </div>

        <div class="col-sm-6 col-xl-3">
          <article class="sc-admin-stat">
            <i class="bi bi-people" aria-hidden="true"></i>
            <h2>Clientes inscrites</h2>
            <p><?= $donnees['totalClients'] ?></p>
          </article>
        </div>

        <div class="col-sm-6 col-xl-3">
          <article class="sc-admin-stat">
            <i class="bi bi-scissors" aria-hidden="true"></i>
            <h2>Prestations proposées</h2>
            <p><?= $donnees['totalPrestationsDisponibles'] ?></p>
          </article>
        </div>

      </div>
    </section>

    <!-- ACCÈS RAPIDE -->
    <section class="sc-admin-planning-banner">
      <div>
        <h2>Votre planning, en un coup d'œil.</h2>
        <p>Consultez les rendez-vous et préparez les prochaines visites.</p>
      </div>

      <a href="ajouter-rendez-vous.php" class="sc-admin-button">
        <i class="bi bi-plus-lg" aria-hidden="true"></i>
        Ajouter un rendez-vous
      </a>
    </section>

    <!-- RENDEZ-VOUS DU JOUR -->
    <section class="sc-admin-panel" aria-labelledby="titre-rendez-vous">

      <div class="sc-admin-panel-heading">
        <h2 id="titre-rendez-vous">Les rendez-vous du jour</h2>

        <a href="rendez-vous.php" class="sc-admin-text-link">
          Voir tous les rendez-vous
          <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
      </div>

      <?php if (empty($donnees['rendezVousDuJour'])): ?>

        <p class="sc-admin-rdv-empty">Aucun rendez-vous aujourd'hui.</p>

      <?php else: ?>

        <div class="table-responsive">
          <table class="table sc-admin-table">

            <caption class="visually-hidden">Rendez-vous du <?= $dateDuJour ?></caption>

            <thead>
              <tr>
                <th scope="col">Heure</th>
                <th scope="col">Cliente</th>
                <th scope="col">Prestation</th>
                <th scope="col">Professionnelle</th>
                <th scope="col" class="text-center">Statut</th>
                <th scope="col" class="text-center">Action</th>
              </tr>
            </thead>

            <tbody>
              <?php foreach ($donnees['rendezVousDuJour'] as $rdv): ?>
                <?php [$libelle, $classeBadge] = $badges[$rdv['statut']]; ?>
                <tr>
                  <td class="text-nowrap"><?= substr($rdv['heure_debut'], 0, 5) ?> – <?= sprintf('%02d:00', ((int) substr($rdv['heure_debut'], 0, 2)) + 1) ?></td>
                  <td><?= htmlspecialchars($rdv['client_prenom'] . ' ' . $rdv['client_nom']) ?></td>
                  <td><?= htmlspecialchars($rdv['prestation']) ?></td>
                  <td><?= htmlspecialchars($rdv['coiffeur_prenom'] . ' ' . $rdv['coiffeur_nom']) ?></td>

                  <td class="text-center">
                    <span class="sc-admin-badge <?= $classeBadge ?>"><?= $libelle ?></span>
                  </td>

                  <td class="text-center">
                    <a href="detail-rendez-vous.php?id=<?= $rdv['id'] ?>" class="sc-admin-icon-button" aria-label="Consulter le rendez-vous de <?= htmlspecialchars($rdv['client_prenom']) ?>" title="Consulter">
                      <i class="bi bi-eye" aria-hidden="true"></i>
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>

          </table>
        </div>

      <?php endif; ?>

    </section>

  <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
