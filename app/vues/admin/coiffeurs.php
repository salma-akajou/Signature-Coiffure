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

require_once __DIR__ . '/../../controleurs/admin/GestionCoiffeursControleur.php';

$controleur = new GestionCoiffeursControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'coiffeurs';
$titrePage = 'Professionnelles';

$messagesSucces = [
    'ajoutee' => 'La professionnelle a bien été ajoutée.',
    'modifiee' => 'La professionnelle a bien été modifiée.',
    'supprimee' => 'La professionnelle a bien été supprimée.',
];
$messageSucces = $messagesSucces[$_GET['action'] ?? ''] ?? null;

$messageErreurSuppression = ($_GET['action'] ?? '') === 'utilisee'
    ? 'Cette professionnelle est liée à des rendez-vous : elle ne peut pas être supprimée.'
    : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Gestion des professionnelles — Signature Coiffure</title>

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
        <h1>Gestion des professionnelles</h1>
        <p>Gérez l'équipe, les prestations réalisées et la disponibilité.</p>
      </div>

      <a href="ajouter-coiffeur.php" class="sc-admin-button">
        <i class="bi bi-plus-lg" aria-hidden="true"></i>
        Ajouter une professionnelle
      </a>
    </div>

    <?php if ($messageSucces !== null): ?>
      <p class="sc-admin-services-message" role="status"><?= htmlspecialchars($messageSucces) ?></p>
    <?php endif; ?>

    <?php if ($messageErreurSuppression !== null): ?>
      <p class="sc-admin-services-message sc-admin-services-message-erreur" role="status"><?= htmlspecialchars($messageErreurSuppression) ?></p>
    <?php endif; ?>

    <!-- FILTRES -->
    <section class="sc-admin-team-filters" aria-label="Rechercher et filtrer les professionnelles">
      <div class="row g-3">

        <div class="col-lg-5">
          <label for="recherche" class="sc-admin-team-label">Rechercher une professionnelle</label>

          <div class="sc-admin-team-search">
            <i class="bi bi-search" aria-hidden="true"></i>
            <input type="search" id="recherche" class="form-control sc-admin-team-input" placeholder="Nom ou prénom…">
          </div>
        </div>

        <div class="col-sm-6 col-lg-4">
          <label for="filtre-prestation" class="sc-admin-team-label">Prestation</label>

          <select id="filtre-prestation" class="form-select sc-admin-team-input">
            <option value="">Toutes</option>
            <?php foreach ($donnees['prestations'] as $prestation): ?>
              <option value="<?= $prestation['id'] ?>"><?= htmlspecialchars($prestation['nom']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-sm-6 col-lg-3">
          <label for="filtre-disponibilite" class="sc-admin-team-label">Disponibilité</label>

          <select id="filtre-disponibilite" class="form-select sc-admin-team-input">
            <option value="">Toutes</option>
            <option value="disponible">Disponible</option>
            <option value="indisponible">Indisponible</option>
          </select>
        </div>

      </div>
    </section>

    <!-- LISTE -->
    <section class="sc-admin-panel" aria-labelledby="titre-equipe">
      <div class="sc-admin-panel-heading">
        <div class="sc-admin-team-heading">
          <h2 id="titre-equipe">L'équipe du salon</h2>
          <span id="nombre-professionnelles" role="status"><?= count($donnees['coiffeurs']) ?> professionnelles</span>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table sc-admin-table sc-admin-team-table">

          <caption class="visually-hidden">Professionnelles du salon et prestations réalisées</caption>

          <thead>
            <tr>
              <th scope="col">Professionnelle</th>
              <th scope="col">Prestations réalisées</th>
              <th scope="col" class="text-center">Disponibilité</th>
              <th scope="col" class="text-center">Actions</th>
            </tr>
          </thead>

          <tbody id="liste-professionnelles">
            <?php foreach ($donnees['coiffeurs'] as $coiffeur): ?>
              <tr data-id="<?= $coiffeur['id'] ?>" data-prestations="<?= implode(',', $coiffeur['idsPrestations']) ?>" data-disponibilite="<?= $coiffeur['est_disponible'] ? 'disponible' : 'indisponible' ?>">
                <th scope="row">
                  <div class="sc-admin-team-person">
                    <img src="../../assets/images/<?= htmlspecialchars($coiffeur['photo'] ?? 'coiffeur-defaut.jpg') ?>" alt="">
                    <span class="sc-admin-team-name"><?= htmlspecialchars($coiffeur['prenom'] . ' ' . $coiffeur['nom']) ?></span>
                  </div>
                </th>

                <td class="sc-admin-team-services"><?= htmlspecialchars(implode(' · ', $coiffeur['nomsPrestations']) ?: '—') ?></td>

                <td class="text-center">
                  <span class="sc-admin-team-badge <?= $coiffeur['est_disponible'] ? 'is-available' : 'is-unavailable' ?>">
                    <?= $coiffeur['est_disponible'] ? 'Disponible' : 'Indisponible' ?>
                  </span>
                </td>

                <td>
                  <div class="sc-admin-team-actions">
                    <a href="modifier-coiffeur.php?id=<?= $coiffeur['id'] ?>" class="sc-admin-icon-button" aria-label="Modifier <?= htmlspecialchars($coiffeur['prenom'] . ' ' . $coiffeur['nom']) ?>" title="Modifier">
                      <i class="bi bi-pencil" aria-hidden="true"></i>
                    </a>

                    <form method="post" action="coiffeurs.php" onsubmit="return confirm('Supprimer <?= htmlspecialchars($coiffeur['prenom'] . ' ' . $coiffeur['nom']) ?> ?');">
                      <input type="hidden" name="id" value="<?= $coiffeur['id'] ?>">
                      <input type="hidden" name="action" value="supprimer">

                      <button
                        type="submit"
                        class="sc-admin-icon-button sc-admin-team-delete"
                        <?= $coiffeur['liee_rendez_vous'] ? 'disabled' : '' ?>
                        aria-label="Supprimer <?= htmlspecialchars($coiffeur['prenom'] . ' ' . $coiffeur['nom']) ?>"
                        title="<?= $coiffeur['liee_rendez_vous'] ? 'Cette professionnelle est liée à des rendez-vous' : 'Supprimer' ?>"
                      >
                        <i class="bi bi-trash" aria-hidden="true"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>

        </table>
      </div>

      <p id="aucune-professionnelle" class="sc-admin-team-empty" hidden>Aucune professionnelle ne correspond à votre recherche.</p>

    </section>

  <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const recherche = document.getElementById('recherche');
    const filtrePrestation = document.getElementById('filtre-prestation');
    const filtreDisponibilite = document.getElementById('filtre-disponibilite');

    const lignes = document.querySelectorAll('#liste-professionnelles tr');
    const compteur = document.getElementById('nombre-professionnelles');
    const messageVide = document.getElementById('aucune-professionnelle');

    function normaliser(texte) {
      return texte.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    }

    function filtrerProfessionnelles() {
      const texteRecherche = normaliser(recherche.value);
      let nombreVisible = 0;

      lignes.forEach(function (ligne) {
        const nom = normaliser(ligne.querySelector('.sc-admin-team-name').textContent);

        const correspondRecherche = nom.includes(texteRecherche);

        const correspondPrestation = filtrePrestation.value === ''
          || ligne.dataset.prestations.split(',').includes(filtrePrestation.value);

        const correspondDisponibilite = filtreDisponibilite.value === ''
          || ligne.dataset.disponibilite === filtreDisponibilite.value;

        const afficher = correspondRecherche && correspondPrestation && correspondDisponibilite;

        ligne.hidden = !afficher;

        if (afficher) nombreVisible++;
      });

      compteur.textContent = nombreVisible + (nombreVisible === 1 ? ' professionnelle' : ' professionnelles');
      messageVide.hidden = nombreVisible !== 0;
    }

    recherche.addEventListener('input', filtrerProfessionnelles);
    filtrePrestation.addEventListener('change', filtrerProfessionnelles);
    filtreDisponibilite.addEventListener('change', filtrerProfessionnelles);
  </script>

</body>
</html>
