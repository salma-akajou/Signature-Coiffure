<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'CLIENT') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/cliente/MesRendezVousControleur.php';

$controleur = new MesRendezVousControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'mes-rendez-vous';

$filtre = $_GET['filtre'] ?? 'tous';

function estAVenir(array $rdv)
{
    return $rdv['statut'] === 'CONFIRME' && strtotime($rdv['date_rendez_vous'] . ' ' . $rdv['heure_debut']) > time();
}

$rendezVousAffiches = array_filter($donnees['rendezVous'], function ($rdv) use ($filtre) {
    if ($filtre === 'a-venir') {
        return estAVenir($rdv);
    }
    if ($filtre === 'termine') {
        return $rdv['statut'] === 'TERMINE';
    }
    if ($filtre === 'annule') {
        return $rdv['statut'] === 'ANNULE';
    }
    return true;
});

$badges = [
    'CONFIRME' => ['Confirmé', 'sc-rdv-badge-confirmed', 'bi-check2'],
    'TERMINE' => ['Terminé', 'sc-rdv-badge-completed', 'bi-check2-circle'],
    'ANNULE' => ['Annulé', 'sc-rdv-badge-cancelled', 'bi-x-circle'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Mes rendez-vous — Signature Coiffure</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="sc-site">

  <?php require __DIR__ . '/../../layouts/public/navbar.php'; ?>

  <main class="sc-rdv-page">
    <div class="container sc-container">

      <nav class="sc-rdv-breadcrumb" aria-label="Fil d'Ariane">
        <a href="../public/accueil.php">Accueil</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Mes rendez-vous</span>
      </nav>

      <div class="sc-rdv-heading">
        <div>
          <p class="sc-rdv-eyebrow">Votre agenda beauté</p>
          <h1>Mes rendez-vous</h1>
          <p class="sc-rdv-intro">Retrouvez vos prochains moments beauté et votre historique.</p>
        </div>

        <a href="reserver-rendez-vous.php" class="sc-rdv-book-button">
          <i class="bi bi-plus-lg" aria-hidden="true"></i>
          Réserver un rendez-vous
        </a>
      </div>

      <?php if (isset($_GET['confirmation'])): ?>
        <p class="sc-rdv-feedback" role="status">Votre rendez-vous a bien été confirmé !</p>
      <?php endif; ?>

      <?php if ($donnees['messageAnnulation']): ?>
        <p class="sc-rdv-feedback <?= $donnees['succesAnnulation'] ? '' : 'sc-rdv-feedback-erreur' ?>" role="status"><?= htmlspecialchars($donnees['messageAnnulation']) ?></p>
      <?php endif; ?>

      <div class="sc-rdv-filters" role="group" aria-label="Filtrer mes rendez-vous">
        <a href="?filtre=tous" class="sc-rdv-filter <?= $filtre === 'tous' ? 'is-active' : '' ?>" aria-pressed="<?= $filtre === 'tous' ? 'true' : 'false' ?>">Tous</a>
        <a href="?filtre=a-venir" class="sc-rdv-filter <?= $filtre === 'a-venir' ? 'is-active' : '' ?>" aria-pressed="<?= $filtre === 'a-venir' ? 'true' : 'false' ?>">À venir</a>
        <a href="?filtre=termine" class="sc-rdv-filter <?= $filtre === 'termine' ? 'is-active' : '' ?>" aria-pressed="<?= $filtre === 'termine' ? 'true' : 'false' ?>">Terminés</a>
        <a href="?filtre=annule" class="sc-rdv-filter <?= $filtre === 'annule' ? 'is-active' : '' ?>" aria-pressed="<?= $filtre === 'annule' ? 'true' : 'false' ?>">Annulés</a>
      </div>

      <?php if (empty($rendezVousAffiches)): ?>

        <div class="sc-rdv-empty" role="status">
          <i class="bi bi-calendar3" aria-hidden="true"></i>
          <p>Aucun rendez-vous dans cette catégorie.</p>
        </div>

      <?php else: ?>

        <div class="sc-rdv-list">
          <?php foreach ($rendezVousAffiches as $rdv): ?>
            <?php [$libelle, $classeBadge, $icone] = $badges[$rdv['statut']]; ?>

            <article class="sc-rdv-card">
              <img class="sc-rdv-photo" src="../../assets/images/<?= htmlspecialchars($rdv['prestation_photo']) ?>" alt="<?= htmlspecialchars($rdv['prestation']) ?>">

              <div class="sc-rdv-information">
                <h2><?= htmlspecialchars($rdv['prestation']) ?></h2>

                <p class="sc-rdv-professional">Avec <?= htmlspecialchars($rdv['coiffeur_prenom'] . ' ' . $rdv['coiffeur_nom']) ?></p>

                <div class="sc-rdv-metadata">
                  <span>
                    <i class="bi bi-calendar3" aria-hidden="true"></i>
                    <time datetime="<?= $rdv['date_rendez_vous'] ?>"><?= date('d M. Y', strtotime($rdv['date_rendez_vous'])) ?></time>
                  </span>

                  <span>
                    <i class="bi bi-clock" aria-hidden="true"></i>
                    <?= substr($rdv['heure_debut'], 0, 5) ?> – <?= sprintf('%02d:00', ((int) substr($rdv['heure_debut'], 0, 2)) + 1) ?>
                  </span>

                  <span>
                    <i class="bi bi-tag" aria-hidden="true"></i>
                    <?= number_format((float) $rdv['prix_reserve'], 0, ',', ' ') ?> €
                  </span>
                </div>
              </div>

              <div class="sc-rdv-status">
                <span class="sc-rdv-badge <?= $classeBadge ?>">
                  <i class="bi <?= $icone ?>" aria-hidden="true"></i>
                  <?= $libelle ?>
                </span>
              </div>

              <div class="sc-rdv-actions">
                <a href="detail-rendez-vous.php?id=<?= $rdv['id'] ?>" class="sc-rdv-eye" aria-label="Consulter le rendez-vous <?= htmlspecialchars($rdv['prestation']) ?>" title="Consulter">
                  <i class="bi bi-eye" aria-hidden="true"></i>
                </a>

                <?php if (estAVenir($rdv)): ?>
                  <form method="post" action="mes-rendez-vous.php?filtre=<?= urlencode($filtre) ?>" onsubmit="return confirm('Voulez-vous annuler ce rendez-vous ?');">
                    <button type="submit" name="annuler" value="<?= $rdv['id'] ?>" class="sc-rdv-cancel">Annuler</button>
                  </form>
                <?php endif; ?>
              </div>
            </article>

          <?php endforeach; ?>
        </div>

      <?php endif; ?>

      <p class="sc-rdv-help">L'annulation est possible avant le début d'un rendez-vous confirmé.</p>

    </div>
  </main>

  <?php require __DIR__ . '/../../layouts/public/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
