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

require_once __DIR__ . '/../../controleurs/admin/ModifierCoiffeurControleur.php';

$controleur = new ModifierCoiffeurControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'coiffeurs';
$titrePage = 'Professionnelles';

$coiffeur = $donnees['coiffeur'];

if ($coiffeur !== null) {
    // Prestations regroupées par catégorie, pour les cases à cocher.
    $prestationsParCategorie = [];
    foreach ($donnees['categories'] as $categorie) {
        $prestationsParCategorie[$categorie['id_categorie']] = ['nom' => $categorie['nom'], 'prestations' => []];
    }
    foreach ($donnees['prestations'] as $prestation) {
        $prestationsParCategorie[$prestation['id_categorie']]['prestations'][] = $prestation;
    }

    $groupes = array_values($prestationsParCategorie);
    $milieu = (int) ceil(count($groupes) / 2);
    $colonneGauche = array_slice($groupes, 0, $milieu);
    $colonneDroite = array_slice($groupes, $milieu);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Modifier une professionnelle — Signature Coiffure</title>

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
        <h1>Modifier une professionnelle</h1>
        <p>Mettez à jour sa présentation et ses prestations réalisées.</p>
      </div>
    </div>

    <a href="coiffeurs.php" class="sc-admin-pro-back">
      <i class="bi bi-arrow-left" aria-hidden="true"></i>
      Retour aux professionnelles
    </a>

    <?php if ($coiffeur === null): ?>

      <p class="sc-admin-pro-message">Cette professionnelle est introuvable.</p>

    <?php else: ?>

      <div class="sc-admin-pro-card">

        <form method="post" action="modifier-coiffeur.php?id=<?= $coiffeur['id'] ?>" enctype="multipart/form-data" novalidate>

          <input type="hidden" name="id" value="<?= $coiffeur['id'] ?>">

          <!-- INFORMATIONS -->
          <section aria-labelledby="titre-informations">
            <h2 id="titre-informations" class="sc-admin-pro-section-title">Informations de la professionnelle</h2>

            <div class="row g-3">

              <div class="col-md-6">
                <label for="nom" class="sc-admin-pro-label">Nom <span>*</span></label>
                <input type="text" id="nom" name="nom" class="form-control sc-admin-pro-input<?= isset($donnees['erreurs']['nom']) ? ' is-invalid' : '' ?>" maxlength="50" value="<?= htmlspecialchars($coiffeur['nom']) ?>">
                <?php if (isset($donnees['erreurs']['nom'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['nom']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label for="prenom" class="sc-admin-pro-label">Prénom <span>*</span></label>
                <input type="text" id="prenom" name="prenom" class="form-control sc-admin-pro-input<?= isset($donnees['erreurs']['prenom']) ? ' is-invalid' : '' ?>" maxlength="50" value="<?= htmlspecialchars($coiffeur['prenom']) ?>">
                <?php if (isset($donnees['erreurs']['prenom'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['prenom']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-12">
                <label for="presentation" class="sc-admin-pro-label">Présentation <span>*</span></label>
                <textarea id="presentation" name="presentation" class="form-control sc-admin-pro-input<?= isset($donnees['erreurs']['presentation']) ? ' is-invalid' : '' ?>" rows="3"><?= htmlspecialchars($coiffeur['presentation']) ?></textarea>
                <?php if (isset($donnees['erreurs']['presentation'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['presentation']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label for="disponibilite" class="sc-admin-pro-label">Disponibilité <span>*</span></label>

                <select id="disponibilite" name="est_disponible" class="form-select sc-admin-pro-input">
                  <option value="1" <?= $coiffeur['est_disponible'] ? 'selected' : '' ?>>Disponible</option>
                  <option value="0" <?= !$coiffeur['est_disponible'] ? 'selected' : '' ?>>Indisponible</option>
                </select>
              </div>

              <div class="col-md-6">
                <?php if (!empty($coiffeur['photo'])): ?>
                  <label class="sc-admin-pro-label">Photo actuelle</label>
                  <p><img src="../../assets/images/<?= htmlspecialchars($coiffeur['photo']) ?>" alt="<?= htmlspecialchars($coiffeur['prenom'] . ' ' . $coiffeur['nom']) ?>" class="sc-admin-detail-photo" style="max-width: 160px;"></p>
                <?php endif; ?>

                <label for="photo" class="sc-admin-pro-label">Remplacer la photo <span class="sc-admin-pro-optional">(facultatif)</span></label>
                <input type="file" id="photo" name="photo" class="form-control sc-admin-pro-input" accept=".jpg,.jpeg,.png" aria-describedby="aide-photo">
                <p id="aide-photo" class="sc-admin-pro-help">Formats acceptés : JPG, PNG.</p>
              </div>

            </div>
          </section>

          <!-- PRESTATIONS -->
          <section class="sc-admin-pro-services-section" aria-labelledby="titre-prestations">
            <h2 id="titre-prestations" class="sc-admin-pro-section-title">Prestations réalisées</h2>
            <p class="sc-admin-pro-services-intro">Cochez les prestations que cette professionnelle peut réaliser.</p>

            <div class="row g-3">

              <div class="col-md-6">
                <?php foreach ($colonneGauche as $groupe): ?>
                  <fieldset class="sc-admin-pro-group">
                    <legend><?= htmlspecialchars($groupe['nom']) ?></legend>

                    <div class="sc-admin-pro-options">
                      <?php foreach ($groupe['prestations'] as $prestation): ?>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="prestation-<?= $prestation['id'] ?>" name="prestations[]" value="<?= $prestation['id'] ?>" <?= in_array((int) $prestation['id'], $donnees['idsPrestationsRealisees'], true) ? 'checked' : '' ?>>
                          <label class="form-check-label" for="prestation-<?= $prestation['id'] ?>"><?= htmlspecialchars($prestation['nom']) ?></label>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  </fieldset>
                <?php endforeach; ?>
              </div>

              <div class="col-md-6">
                <?php foreach ($colonneDroite as $groupe): ?>
                  <fieldset class="sc-admin-pro-group">
                    <legend><?= htmlspecialchars($groupe['nom']) ?></legend>

                    <div class="sc-admin-pro-options">
                      <?php foreach ($groupe['prestations'] as $prestation): ?>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="prestation-<?= $prestation['id'] ?>" name="prestations[]" value="<?= $prestation['id'] ?>" <?= in_array((int) $prestation['id'], $donnees['idsPrestationsRealisees'], true) ? 'checked' : '' ?>>
                          <label class="form-check-label" for="prestation-<?= $prestation['id'] ?>"><?= htmlspecialchars($prestation['nom']) ?></label>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  </fieldset>
                <?php endforeach; ?>
              </div>

            </div>
          </section>

          <!-- ACTIONS -->
          <div class="sc-admin-pro-actions">
            <a href="coiffeurs.php" class="sc-admin-pro-cancel">Retour sans enregistrer</a>
            <button type="submit" class="sc-admin-button">Enregistrer les modifications</button>
          </div>

        </form>
      </div>

    <?php endif; ?>

  <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
