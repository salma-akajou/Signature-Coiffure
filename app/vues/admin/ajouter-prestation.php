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

require_once __DIR__ . '/../../controleurs/admin/AjouterPrestationControleur.php';

$controleur = new AjouterPrestationControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'prestations';
$titrePage = 'Prestations';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Ajouter une prestation — Signature Coiffure</title>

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
        <h1>Ajouter une prestation</h1>
        <p>Complétez les informations du service proposé au salon.</p>
      </div>
    </div>

    <a href="prestations.php" class="sc-admin-service-form-back">
      <i class="bi bi-arrow-left" aria-hidden="true"></i>
      Retour aux prestations
    </a>

    <!-- FORMULAIRE -->
    <section class="sc-admin-service-form-card" aria-labelledby="titre-formulaire">
      <h2 id="titre-formulaire">Informations de la prestation</h2>

      <form id="form-prestation" method="post" action="ajouter-prestation.php" enctype="multipart/form-data" novalidate>
        <div class="row g-4">

          <!-- NOM -->
          <div class="col-md-6">
            <label for="nom" class="sc-admin-service-form-label">Nom de la prestation <span>*</span></label>
            <input type="text" id="nom" name="nom" class="form-control sc-admin-service-form-input<?= isset($donnees['erreurs']['nom']) ? ' is-invalid' : '' ?>" placeholder="Ex. : Brushing ondulé" maxlength="100" value="<?= htmlspecialchars($donnees['valeurs']['nom']) ?>">
            <?php if (isset($donnees['erreurs']['nom'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['nom']) ?></div>
            <?php endif; ?>
          </div>

          <!-- CATÉGORIE -->
          <div class="col-md-6">
            <label for="categorie" class="sc-admin-service-form-label">Catégorie <span>*</span></label>

            <select id="categorie" name="id_categorie" class="form-select sc-admin-service-form-input<?= isset($donnees['erreurs']['id_categorie']) ? ' is-invalid' : '' ?>">
              <option value="">Choisissez une catégorie</option>
              <?php foreach ($donnees['categories'] as $categorie): ?>
                <option value="<?= $categorie['id_categorie'] ?>" <?= $donnees['valeurs']['idCategorie'] === (int) $categorie['id_categorie'] ? 'selected' : '' ?>>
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
            <input type="number" id="prix" name="prix" class="form-control sc-admin-service-form-input<?= isset($donnees['erreurs']['prix']) ? ' is-invalid' : '' ?>" placeholder="Ex. : 35" min="0.01" step="0.01" value="<?= htmlspecialchars($donnees['valeurs']['prix']) ?>">
            <?php if (isset($donnees['erreurs']['prix'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['prix']) ?></div>
            <?php endif; ?>
          </div>

          <!-- DISPONIBILITÉ -->
          <div class="col-md-6">
            <label for="disponibilite" class="sc-admin-service-form-label">Disponibilité <span>*</span></label>

            <select id="disponibilite" name="est_disponible" class="form-select sc-admin-service-form-input">
              <option value="1" <?= $donnees['valeurs']['estDisponible'] ? 'selected' : '' ?>>Disponible</option>
              <option value="0" <?= !$donnees['valeurs']['estDisponible'] ? 'selected' : '' ?>>Indisponible</option>
            </select>
          </div>

          <!-- DESCRIPTION -->
          <div class="col-12">
            <label for="description" class="sc-admin-service-form-label">Description <span>*</span></label>
            <textarea id="description" name="description" class="form-control sc-admin-service-form-input<?= isset($donnees['erreurs']['description']) ? ' is-invalid' : '' ?>" rows="4" placeholder="Décrivez la prestation et le résultat attendu…"><?= htmlspecialchars($donnees['valeurs']['description']) ?></textarea>
            <?php if (isset($donnees['erreurs']['description'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['description']) ?></div>
            <?php endif; ?>
          </div>

          <!-- PHOTO -->
          <div class="col-12">
            <label for="photo" class="sc-admin-service-form-label">Photo de la prestation <span>*</span></label>
            <input type="file" id="photo" name="photo" class="form-control sc-admin-service-form-input<?= isset($donnees['erreurs']['photo']) ? ' is-invalid' : '' ?>" accept=".jpg,.jpeg,.png" aria-describedby="aide-photo">
            <p id="aide-photo" class="sc-admin-service-form-help">Formats JPG ou PNG, 5 Mo maximum.</p>
            <?php if (isset($donnees['erreurs']['photo'])): ?>
              <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['photo']) ?></div>
            <?php endif; ?>
          </div>

        </div>

        <!-- ACTIONS -->
        <div class="sc-admin-service-form-actions">
          <a href="prestations.php" class="sc-admin-service-form-cancel">Retour sans enregistrer</a>
          <button type="submit" class="sc-admin-button">Ajouter la prestation</button>
        </div>

      </form>
    </section>

  <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
