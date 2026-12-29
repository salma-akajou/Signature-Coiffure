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

require_once __DIR__ . '/../../controleurs/admin/GestionCategoriesControleur.php';

$controleur = new GestionCategoriesControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'categories';
$titrePage = 'Catégories';

$enModification = $donnees['categorieAModifier'] !== null;

$messagesSucces = [
    'ajoutee' => 'La catégorie a bien été ajoutée.',
    'modifiee' => 'La catégorie a bien été modifiée.',
    'supprimee' => 'La catégorie a bien été supprimée.',
];
$messageSucces = $messagesSucces[$_GET['action'] ?? ''] ?? null;

$messageErreurSuppression = ($_GET['action'] ?? '') === 'utilisee'
    ? 'Impossible de supprimer : cette catégorie est encore utilisée par au moins une prestation.'
    : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Gestion des catégories — Signature Coiffure</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="sc-admin-body">

  <?php require __DIR__ . '/../../layouts/admin/header.php'; ?>

    <div class="sc-admin-page-heading">
      <div>
        <h1>Gestion des catégories</h1>
        <p>Organisez les prestations du salon par catégorie.</p>
      </div>
    </div>

    <?php if ($messageSucces !== null): ?>
      <p class="sc-admin-category-message" role="status"><?= htmlspecialchars($messageSucces) ?></p>
    <?php endif; ?>

    <?php if ($messageErreurSuppression !== null): ?>
      <p class="sc-admin-category-message sc-admin-category-message-erreur" role="status"><?= htmlspecialchars($messageErreurSuppression) ?></p>
    <?php endif; ?>

    <div class="row g-4 align-items-start">

      <!-- FORMULAIRE -->
      <div class="col-xl-4">
        <section class="sc-admin-category-card" aria-labelledby="titre-formulaire">
          <h2 id="titre-formulaire"><?= $enModification ? 'Modifier la catégorie' : 'Ajouter une catégorie' ?></h2>

          <form method="post" action="categories.php" novalidate>

            <input type="hidden" name="action" value="<?= $enModification ? 'modifier' : 'ajouter' ?>">
            <?php if ($enModification): ?>
              <input type="hidden" name="id_categorie" value="<?= (int) $donnees['categorieAModifier']['id_categorie'] ?>">
            <?php endif; ?>

            <div class="mb-4">
              <label for="nom-categorie" class="sc-admin-category-label">Nom de la catégorie</label>
              <input type="text" id="nom-categorie" name="nom" class="form-control sc-admin-category-input<?= isset($donnees['erreurs']['nom']) ? ' is-invalid' : '' ?>" placeholder="Ex. : Coiffure" maxlength="50" value="<?= $enModification ? htmlspecialchars($donnees['categorieAModifier']['nom']) : '' ?>">
              <?php if (isset($donnees['erreurs']['nom'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['nom']) ?></div>
              <?php endif; ?>
            </div>

            <div class="mb-4">
              <label for="description-categorie" class="sc-admin-category-label">Description <span>(facultative)</span></label>
              <textarea id="description-categorie" name="description" class="form-control sc-admin-category-input" rows="4" placeholder="Quelques mots sur cette catégorie…"><?= $enModification ? htmlspecialchars($donnees['categorieAModifier']['description'] ?? '') : '' ?></textarea>
            </div>

            <button type="submit" class="sc-admin-button sc-admin-category-submit">
              <?= $enModification ? 'Enregistrer les modifications' : 'Ajouter la catégorie' ?>
            </button>

            <?php if ($enModification): ?>
              <a href="categories.php" class="sc-admin-category-cancel">Annuler la modification</a>
            <?php endif; ?>

          </form>
        </section>
      </div>

      <!-- LISTE -->
      <div class="col-xl-8">
        <section class="sc-admin-category-card" aria-labelledby="titre-categories">
          <div class="sc-admin-category-heading">
            <h2 id="titre-categories">Les catégories</h2>
            <span><?= count($donnees['categories']) ?> <?= count($donnees['categories']) === 1 ? 'catégorie' : 'catégories' ?></span>
          </div>

          <div class="table-responsive">
            <table class="table sc-admin-table sc-admin-category-table">

              <caption class="visually-hidden">Liste des catégories et nombre de prestations associées</caption>

              <thead>
                <tr>
                  <th scope="col">Catégorie</th>
                  <th scope="col">Description</th>
                  <th scope="col" class="text-center">Prestations</th>
                  <th scope="col" class="text-center">Actions</th>
                </tr>
              </thead>

              <tbody>
                <?php foreach ($donnees['categories'] as $categorie): ?>
                  <tr>
                    <th scope="row" class="sc-admin-category-name"><?= htmlspecialchars($categorie['nom']) ?></th>
                    <td class="sc-admin-category-description"><?= htmlspecialchars($categorie['description'] ?: '—') ?></td>
                    <td class="text-center sc-admin-category-number"><?= (int) $categorie['nombre_prestations'] ?></td>

                    <td class="text-center">
                      <div class="sc-admin-category-actions">
                        <a href="categories.php?modifier=<?= (int) $categorie['id_categorie'] ?>" class="sc-admin-icon-button" aria-label="Modifier la catégorie <?= htmlspecialchars($categorie['nom']) ?>" title="Modifier">
                          <i class="bi bi-pencil" aria-hidden="true"></i>
                        </a>

                        <form method="post" action="categories.php" onsubmit="return confirm('Supprimer la catégorie « <?= htmlspecialchars($categorie['nom']) ?> » ?');">
                          <input type="hidden" name="action" value="supprimer">
                          <input type="hidden" name="id_categorie" value="<?= (int) $categorie['id_categorie'] ?>">

                          <button
                            type="submit"
                            class="sc-admin-icon-button sc-admin-category-delete"
                            <?= (int) $categorie['nombre_prestations'] > 0 ? 'disabled' : '' ?>
                            aria-label="Supprimer la catégorie <?= htmlspecialchars($categorie['nom']) ?>"
                            title="<?= (int) $categorie['nombre_prestations'] > 0 ? 'Cette catégorie est utilisée par une prestation' : 'Supprimer' ?>"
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

          <p class="sc-admin-category-help">Une catégorie utilisée par une prestation ne peut pas être supprimée.</p>

        </section>
      </div>

    </div>

  <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
