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

require_once __DIR__ . '/../../controleurs/admin/GestionPrestationsControleur.php';

$controleur = new GestionPrestationsControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'prestations';
$titrePage = 'Prestations';

$messagesSucces = [
    'ajoutee' => 'La prestation a bien été ajoutée.',
    'modifiee' => 'La prestation a bien été modifiée.',
    'supprimee' => 'La prestation a bien été supprimée.',
];
$messageSucces = $messagesSucces[$_GET['action'] ?? ''] ?? null;

$messageErreurSuppression = ($_GET['action'] ?? '') === 'utilisee'
    ? 'Cette prestation est liée à des rendez-vous : elle ne peut pas être supprimée.'
    : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Gestion des prestations — Signature Coiffure</title>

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
        <h1>Gestion des prestations</h1>
        <p>Gérez les services, les tarifs et leur disponibilité.</p>
      </div>

      <a href="ajouter-prestation.php" class="sc-admin-button">
        <i class="bi bi-plus-lg" aria-hidden="true"></i>
        Ajouter une prestation
      </a>
    </div>

    <?php if ($messageSucces !== null): ?>
      <p class="sc-admin-services-message" role="status"><?= htmlspecialchars($messageSucces) ?></p>
    <?php endif; ?>

    <?php if ($messageErreurSuppression !== null): ?>
      <p class="sc-admin-services-message sc-admin-services-message-erreur" role="status"><?= htmlspecialchars($messageErreurSuppression) ?></p>
    <?php endif; ?>

    <!-- RECHERCHE ET FILTRES -->
    <section class="sc-admin-services-filters" aria-label="Rechercher et filtrer les prestations">
      <div class="row g-3">

        <div class="col-lg-6">
          <label for="recherche" class="sc-admin-services-label">Rechercher une prestation</label>

          <div class="sc-admin-services-search">
            <i class="bi bi-search" aria-hidden="true"></i>
            <input type="search" id="recherche" class="form-control sc-admin-services-input" placeholder="Nom de la prestation…">
          </div>
        </div>

        <div class="col-sm-6 col-lg-3">
          <label for="categorie" class="sc-admin-services-label">Catégorie</label>

          <select id="categorie" class="form-select sc-admin-services-input">
            <option value="">Toutes</option>
            <?php foreach ($donnees['categories'] as $categorie): ?>
              <option value="<?= $categorie['id_categorie'] ?>"><?= htmlspecialchars($categorie['nom']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-sm-6 col-lg-3">
          <label for="disponibilite" class="sc-admin-services-label">Disponibilité</label>

          <select id="disponibilite" class="form-select sc-admin-services-input">
            <option value="">Toutes</option>
            <option value="disponible">Disponible</option>
            <option value="indisponible">Indisponible</option>
          </select>
        </div>

      </div>
    </section>

    <!-- LISTE -->
    <section class="sc-admin-panel" aria-labelledby="titre-prestations">
      <div class="sc-admin-panel-heading">
        <div class="sc-admin-services-heading">
          <h2 id="titre-prestations">Les prestations</h2>
          <span id="nombre-prestations" role="status"><?= count($donnees['prestations']) ?> prestations</span>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table sc-admin-table sc-admin-services-table">

          <caption class="visually-hidden">Prestations du salon, tarifs et disponibilité</caption>

          <thead>
            <tr>
              <th scope="col">Prestation</th>
              <th scope="col">Catégorie</th>
              <th scope="col">Prix</th>
              <th scope="col" class="text-center">Disponibilité</th>
              <th scope="col" class="text-center">Actions</th>
            </tr>
          </thead>

          <tbody id="liste-prestations"></tbody>

        </table>
      </div>

      <p id="aucun-resultat" class="sc-admin-services-empty" hidden>Aucune prestation ne correspond à votre recherche.</p>

    </section>

  <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Formulaire caché, réutilisé pour supprimer une prestation. -->
  <form id="form-suppression" method="post" action="prestations.php" hidden>
    <input type="hidden" name="id" id="champ-id-suppression">
    <input type="hidden" name="action" value="supprimer">
  </form>

  <script>
    // Données fournies par PHP une seule fois : la recherche et le filtre
    // par catégorie se font ensuite ici, sans recharger la page.
    const prestations = <?= json_encode(array_map(function ($p) {
        return [
            'id' => (int) $p['id'],
            'nom' => $p['nom'],
            'categorie' => $p['categorie'],
            'categorieId' => (int) $p['id_categorie'],
            'prix' => (float) $p['prix'],
            'photo' => $p['photo'],
            'disponible' => (bool) $p['est_disponible'],
            'lieeRendezVous' => (bool) $p['liee_rendez_vous'],
        ];
    }, $donnees['prestations'])) ?>;

    const recherche = document.getElementById('recherche');
    const categorie = document.getElementById('categorie');
    const disponibilite = document.getElementById('disponibilite');

    const liste = document.getElementById('liste-prestations');
    const compteur = document.getElementById('nombre-prestations');
    const aucunResultat = document.getElementById('aucun-resultat');

    const formulaireSuppression = document.getElementById('form-suppression');
    const champIdSuppression = document.getElementById('champ-id-suppression');

    const formatPrix = new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' });

    function normaliser(texte) {
      return texte.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    }

    function obtenirPrestationsFiltrees() {
      return prestations.filter(function (prestation) {
        const correspondRecherche = normaliser(prestation.nom).includes(normaliser(recherche.value));
        const correspondCategorie = categorie.value === '' || String(prestation.categorieId) === categorie.value;

        const correspondDisponibilite = disponibilite.value === ''
          || (disponibilite.value === 'disponible' && prestation.disponible)
          || (disponibilite.value === 'indisponible' && !prestation.disponible);

        return correspondRecherche && correspondCategorie && correspondDisponibilite;
      });
    }

    function creerLigne(prestation) {
      const ligne = document.createElement('tr');

      const cellulePrestation = document.createElement('th');
      cellulePrestation.scope = 'row';

      const presentation = document.createElement('div');
      presentation.className = 'sc-admin-service-name';

      const photo = document.createElement('img');
      photo.src = '../../assets/images/' + prestation.photo;
      photo.alt = '';
      photo.loading = 'lazy';

      const nom = document.createElement('span');
      nom.textContent = prestation.nom;

      presentation.append(photo, nom);
      cellulePrestation.append(presentation);

      const celluleCategorie = document.createElement('td');
      celluleCategorie.textContent = prestation.categorie;

      const cellulePrix = document.createElement('td');
      cellulePrix.className = 'text-nowrap';
      cellulePrix.textContent = formatPrix.format(prestation.prix);

      const celluleDisponibilite = document.createElement('td');
      celluleDisponibilite.className = 'text-center';

      const badge = document.createElement('span');
      badge.className = prestation.disponible ? 'sc-admin-service-badge is-available' : 'sc-admin-service-badge is-unavailable';
      badge.textContent = prestation.disponible ? 'Disponible' : 'Indisponible';

      celluleDisponibilite.append(badge);

      const celluleActions = document.createElement('td');
      celluleActions.className = 'text-center';

      const actions = document.createElement('div');
      actions.className = 'sc-admin-service-actions';

      const modifier = document.createElement('a');
      modifier.href = 'modifier-prestation.php?id=' + prestation.id;
      modifier.className = 'sc-admin-icon-button';
      modifier.title = 'Modifier';
      modifier.setAttribute('aria-label', 'Modifier la prestation ' + prestation.nom);
      modifier.innerHTML = '<i class="bi bi-pencil" aria-hidden="true"></i>';

      const supprimer = document.createElement('button');
      supprimer.type = 'button';
      supprimer.className = 'sc-admin-icon-button sc-admin-service-delete';
      supprimer.disabled = prestation.lieeRendezVous;
      supprimer.title = prestation.lieeRendezVous ? 'Cette prestation est liée à des rendez-vous' : 'Supprimer';
      supprimer.setAttribute('aria-label', 'Supprimer la prestation ' + prestation.nom);
      supprimer.innerHTML = '<i class="bi bi-trash" aria-hidden="true"></i>';

      supprimer.addEventListener('click', function () {
        if (prestation.lieeRendezVous) return;
        if (!confirm('Supprimer la prestation « ' + prestation.nom + ' » ?')) return;

        champIdSuppression.value = prestation.id;
        formulaireSuppression.submit();
      });

      actions.append(modifier, supprimer);
      celluleActions.append(actions);

      ligne.append(cellulePrestation, celluleCategorie, cellulePrix, celluleDisponibilite, celluleActions);

      return ligne;
    }

    function afficherPrestations() {
      const resultats = obtenirPrestationsFiltrees();
      const total = resultats.length;

      liste.replaceChildren();
      resultats.forEach(function (prestation) { liste.append(creerLigne(prestation)); });

      compteur.textContent = total + (total === 1 ? ' prestation' : ' prestations');
      aucunResultat.hidden = total !== 0;
    }

    function actualiserFiltres() {
      afficherPrestations();
    }

    recherche.addEventListener('input', actualiserFiltres);
    categorie.addEventListener('change', actualiserFiltres);
    disponibilite.addEventListener('change', actualiserFiltres);

    afficherPrestations();
  </script>

</body>
</html>
