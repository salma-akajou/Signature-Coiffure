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

require_once __DIR__ . '/../../controleurs/admin/ModifierPrestationControleur.php';

$controleur = new ModifierPrestationControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'prestations';
$titrePage = 'Prestations';

$prestation = $donnees['prestation'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Modifier une prestation — Signature Coiffure</title>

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
        <h1>Modifier une prestation</h1>
        <p>Mettez à jour les informations de ce service.</p>
      </div>
    </div>

    <a href="prestations.php" class="sc-admin-service-form-back">
      <i class="bi bi-arrow-left" aria-hidden="true"></i>
      Retour aux prestations
    </a>

    <?php if ($prestation === null): ?>

      <p class="sc-admin-service-form-help">Cette prestation est introuvable.</p>

    <?php else: ?>

      <section class="sc-admin-service-form-card" aria-labelledby="titre-formulaire">
        <h2 id="titre-formulaire">Informations de la prestation</h2>

        <form method="post" action="modifier-prestation.php?id=<?= $prestation['id'] ?>" enctype="multipart/form-data" novalidate>

          <input type="hidden" name="id" value="<?= $prestation['id'] ?>">

          <div class="row g-4">

            <!-- NOM -->
            <div class="col-md-6">
              <label for="nom" class="sc-admin-service-form-label">Nom de la prestation <span>*</span></label>
              <input type="text" id="nom" name="nom" class="form-control sc-admin-service-form-input<?= isset($donnees['erreurs']['nom']) ? ' is-invalid' : '' ?>" maxlength="100" value="<?= htmlspecialchars($prestation['nom']) ?>">
              <?php if (isset($donnees['erreurs']['nom'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['nom']) ?></div>
              <?php endif; ?>
            </div>

            <!-- CATÉGORIE -->
            <div class="col-md-6">
              <label for="categorie" class="sc-admin-service-form-label">Catégorie <span>*</span></label>

              <select id="categorie" name="id_categorie" class="form-select sc-admin-service-form-input<?= isset($donnees['erreurs']['id_categorie']) ? ' is-invalid' : '' ?>">
                <?php foreach ($donnees['categories'] as $categorie): ?>
                  <option value="<?= $categorie['id_categorie'] ?>" <?= (int) $categorie['id_categorie'] === (int) $prestation['id_categorie'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($categorie['nom']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <?php if (isset($donnees['erreurs']['id_categorie'])): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['id_categorie']) ?></div>
              <?php endif; ?>
            </div>

            <!-- PRIX -->
            <div class="col-md-6">
              <label for="prix" class="sc-admin-service-form-label">Prix (€) <span>*</span></label>
              <input type="number" id="prix" name="prix" class="form-control sc-admin-service-form-input<?= isset($donnees['erreurs']['prix']) ? ' is-invalid' : '' ?>" min="0.01" step="0.01" value="<?= htmlspecialchars((string) $prestation['prix']) ?>">
              <?php if (isset($donnees['erreurs']['prix'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['prix']) ?></div>
              <?php endif; ?>
            </div>

            <!-- DISPONIBILITÉ -->
            <div class="col-md-6">
              <label for="disponibilite" class="sc-admin-service-form-label">Disponibilité <span>*</span></label>

              <select id="disponibilite" name="est_disponible" class="form-select sc-admin-service-form-input">
                <option value="1" <?= $prestation['est_disponible'] ? 'selected' : '' ?>>Disponible</option>
                <option value="0" <?= !$prestation['est_disponible'] ? 'selected' : '' ?>>Indisponible</option>
              </select>
            </div>

            <!-- DESCRIPTION -->
            <div class="col-12">
              <label for="description" class="sc-admin-service-form-label">Description <span>*</span></label>
              <textarea id="description" name="description" class="form-control sc-admin-service-form-input<?= isset($donnees['erreurs']['description']) ? ' is-invalid' : '' ?>" rows="4"><?= htmlspecialchars($prestation['description']) ?></textarea>
              <?php if (isset($donnees['erreurs']['description'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['description']) ?></div>
              <?php endif; ?>
            </div>

            <!-- PHOTO -->
            <div class="col-12">
              <label class="sc-admin-service-form-label">Photo actuelle</label>
              <p><img src="../../assets/images/<?= htmlspecialchars($prestation['photo']) ?>" alt="<?= htmlspecialchars($prestation['nom']) ?>" class="sc-admin-detail-photo" style="max-width: 160px;"></p>

              <label for="photo" class="sc-admin-service-form-label">Remplacer la photo <span>(facultatif)</span></label>
              <input type="file" id="photo" name="photo" class="form-control sc-admin-service-form-input" accept=".jpg,.jpeg,.png" aria-describedby="aide-photo">
              <p id="aide-photo" class="sc-admin-service-form-help">Formats JPG ou PNG, 5 Mo maximum.</p>
            </div>

          </div>

          <!-- ACTIONS -->
          <div class="sc-admin-service-form-actions">
            <a href="prestations.php" class="sc-admin-service-form-cancel">Retour sans enregistrer</a>
            <button type="submit" class="sc-admin-button">Enregistrer les modifications</button>
          </div>

        </form>
      </section>

    <?php endif; ?>

  <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
