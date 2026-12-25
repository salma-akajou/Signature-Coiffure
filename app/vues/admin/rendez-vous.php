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

require_once __DIR__ . '/../../controleurs/admin/GestionRendezVousControleur.php';

$controleur = new GestionRendezVousControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'rendez-vous';
$titrePage = 'Rendez-vous';

$badges = [
    'CONFIRME' => ['Confirmé', 'sc-admin-badge-confirmed'],
    'TERMINE' => ['Terminé', 'sc-admin-badge-completed'],
    'ANNULE' => ['Annulé', 'sc-admin-badge-cancelled'],
];

$messagesSucces = [
    'ajoute' => 'Le rendez-vous a bien été ajouté.',
    'modifie' => 'Le rendez-vous a bien été modifié.',
];
$messageSucces = $messagesSucces[$_GET['action'] ?? ''] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Gestion des rendez-vous — Signature Coiffure</title>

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
        <h1>Gestion des rendez-vous</h1>
        <p>Consultez les réservations et organisez le planning du salon.</p>
      </div>

      <a href="ajouter-rendez-vous.php" class="sc-admin-button">
        <i class="bi bi-plus-lg" aria-hidden="true"></i>
        Ajouter un rendez-vous
      </a>
    </div>

    <?php if ($messageSucces !== null): ?>
      <p class="sc-admin-services-message" role="status"><?= htmlspecialchars($messageSucces) ?></p>
    <?php endif; ?>

    <!-- FILTRES SANS DATE -->
    <section class="sc-admin-rdv-filters" aria-label="Rechercher et filtrer les rendez-vous">
      <div class="row g-3">

        <div class="col-lg-6">
          <label for="recherche-cliente" class="sc-admin-rdv-label">Rechercher une cliente</label>

          <div class="sc-admin-rdv-search">
            <i class="bi bi-search" aria-hidden="true"></i>
            <input type="search" id="recherche-cliente" class="form-control sc-admin-rdv-input" placeholder="Nom ou prénom…">
          </div>
        </div>

        <div class="col-sm-6 col-lg-3">
          <label for="filtre-professionnelle" class="sc-admin-rdv-label">Professionnelle</label>

          <select id="filtre-professionnelle" class="form-select sc-admin-rdv-input">
            <option value="">Toutes</option>
            <?php foreach ($donnees['coiffeurs'] as $coiffeur): ?>
              <option value="<?= $coiffeur['id'] ?>"><?= htmlspecialchars($coiffeur['prenom'] . ' ' . $coiffeur['nom']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-sm-6 col-lg-3">
          <label for="filtre-statut" class="sc-admin-rdv-label">Statut</label>

          <select id="filtre-statut" class="form-select sc-admin-rdv-input">
            <option value="">Tous</option>
            <option value="CONFIRME">Confirmé</option>
            <option value="TERMINE">Terminé</option>
            <option value="ANNULE">Annulé</option>
          </select>
        </div>

      </div>
    </section>

    <!-- TABLEAU -->
    <section class="sc-admin-panel" aria-labelledby="titre-liste-rendez-vous">
      <div class="sc-admin-panel-heading">
        <div>
          <h2 id="titre-liste-rendez-vous">Tous les rendez-vous</h2>
          <p id="nombre-rendez-vous" class="sc-admin-rdv-count" role="status"><?= count($donnees['rendezVous']) ?> rendez-vous</p>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table sc-admin-table sc-admin-rdv-table">

          <caption class="visually-hidden">Liste des rendez-vous du salon</caption>

          <thead>
            <tr>
              <th scope="col">Date</th>
              <th scope="col">Heure</th>
              <th scope="col">Cliente</th>
              <th scope="col">Prestation</th>
              <th scope="col">Professionnelle</th>
              <th scope="col" class="text-center">Statut</th>
              <th scope="col" class="text-center">Action</th>
            </tr>
          </thead>

          <tbody id="liste-rendez-vous">
            <?php foreach ($donnees['rendezVous'] as $rdv): ?>
              <?php [$libelle, $classeBadge] = $badges[$rdv['statut']]; ?>
              <?php $heureFin = sprintf('%02d', ((int) substr($rdv['heure_debut'], 0, 2)) + 1); ?>
              <tr data-professionnelle="<?= $rdv['coiffeur_id'] ?>" data-statut="<?= $rdv['statut'] ?>">
                <td class="text-nowrap"><?= date('d/m/Y', strtotime($rdv['date_rendez_vous'])) ?></td>
                <td class="text-nowrap"><?= substr($rdv['heure_debut'], 0, 2) ?> h – <?= $heureFin ?> h</td>
                <td class="sc-admin-rdv-client-name"><?= htmlspecialchars($rdv['client_prenom'] . ' ' . $rdv['client_nom']) ?></td>
                <td><?= htmlspecialchars($rdv['prestation']) ?></td>
                <td><?= htmlspecialchars($rdv['coiffeur_prenom'] . ' ' . $rdv['coiffeur_nom']) ?></td>

                <td class="text-center">
                  <span class="sc-admin-badge <?= $classeBadge ?>"><?= $libelle ?></span>
                </td>

                <td class="text-center">
                  <a href="detail-rendez-vous.php?id=<?= $rdv['id'] ?>" class="sc-admin-icon-button" aria-label="Consulter le rendez-vous de <?= htmlspecialchars($rdv['client_prenom']) ?>" title="Consulter">
                    <i class="bi bi-eye" aria-hidden="true"></i>
                  </a>

                  <?php if ($rdv['statut'] === 'CONFIRME'): ?>
                    <a href="modifier-rendez-vous.php?id=<?= $rdv['id'] ?>" class="sc-admin-icon-button" aria-label="Modifier le rendez-vous de <?= htmlspecialchars($rdv['client_prenom']) ?>" title="Modifier">
                      <i class="bi bi-pencil" aria-hidden="true"></i>
                    </a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>

        </table>
      </div>

      <p id="aucun-rendez-vous" class="sc-admin-rdv-empty" hidden>Aucun rendez-vous ne correspond à votre recherche.</p>

    </section>

  <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const recherche = document.getElementById('recherche-cliente');
    const professionnelle = document.getElementById('filtre-professionnelle');
    const statut = document.getElementById('filtre-statut');

    const lignes = document.querySelectorAll('#liste-rendez-vous tr');
    const compteur = document.getElementById('nombre-rendez-vous');
    const messageVide = document.getElementById('aucun-rendez-vous');

    // Ignorer les majuscules et les accents dans la recherche.
    function normaliser(texte) {
      return texte.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    }

    function filtrerRendezVous() {
      const texteRecherche = normaliser(recherche.value);
      let nombreVisible = 0;

      lignes.forEach(function (ligne) {
        const nomCliente = normaliser(ligne.querySelector('.sc-admin-rdv-client-name').textContent);

        const correspondRecherche = nomCliente.includes(texteRecherche);
        const correspondProfessionnelle = professionnelle.value === '' || ligne.dataset.professionnelle === professionnelle.value;
        const correspondStatut = statut.value === '' || ligne.dataset.statut === statut.value;

        const afficher = correspondRecherche && correspondProfessionnelle && correspondStatut;

        ligne.hidden = !afficher;

        if (afficher) {
          nombreVisible++;
        }
      });

      compteur.textContent = nombreVisible + ' rendez-vous';
      messageVide.hidden = nombreVisible !== 0;
    }

    recherche.addEventListener('input', filtrerRendezVous);
    professionnelle.addEventListener('change', filtrerRendezVous);
    statut.addEventListener('change', filtrerRendezVous);
  </script>

</body>
</html>
