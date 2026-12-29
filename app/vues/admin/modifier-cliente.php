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

require_once __DIR__ . '/../../controleurs/admin/ModifierClienteControleur.php';

$controleur = new ModifierClienteControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'clients';
$titrePage = 'Clientes';

$client = $donnees['client'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Modifier une cliente — Signature Coiffure</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="sc-admin-body">

  <?php require __DIR__ . '/../../layouts/admin/header.php'; ?>

    <a href="clients.php" class="sc-admin-client-form-back">
      <i class="bi bi-arrow-left" aria-hidden="true"></i>
      <span>Retour aux clientes</span>
    </a>

    <div class="sc-admin-page-heading">
      <div>
        <h1>Modifier une cliente</h1>
        <p>Mettez à jour les coordonnées de cette cliente.</p>
      </div>
    </div>

    <?php if ($client === null): ?>

      <p class="sc-admin-client-form-message">Cette cliente est introuvable.</p>

    <?php else: ?>

      <div class="sc-admin-client-form-card">

        <form method="post" action="modifier-cliente.php?id=<?= $client['id'] ?>" novalidate>
          <input type="hidden" name="id" value="<?= $client['id'] ?>">

          <section aria-labelledby="titre-coordonnees">
            <h2 id="titre-coordonnees" class="sc-admin-client-form-title">Coordonnées de la cliente</h2>

            <div class="row g-4">

              <div class="col-md-6">
                <label for="nom" class="sc-admin-client-form-label">Nom <span>*</span></label>
                <input type="text" id="nom" name="nom" class="form-control sc-admin-client-form-input<?= isset($donnees['erreurs']['nom']) ? ' is-invalid' : '' ?>" maxlength="50" value="<?= htmlspecialchars($client['nom']) ?>">
                <?php if (isset($donnees['erreurs']['nom'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['nom']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label for="prenom" class="sc-admin-client-form-label">Prénom <span>*</span></label>
                <input type="text" id="prenom" name="prenom" class="form-control sc-admin-client-form-input<?= isset($donnees['erreurs']['prenom']) ? ' is-invalid' : '' ?>" maxlength="50" value="<?= htmlspecialchars($client['prenom']) ?>">
                <?php if (isset($donnees['erreurs']['prenom'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['prenom']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label for="email" class="sc-admin-client-form-label">Adresse e-mail <span>*</span></label>
                <input type="email" id="email" name="email" class="form-control sc-admin-client-form-input<?= isset($donnees['erreurs']['email']) ? ' is-invalid' : '' ?>" maxlength="100" value="<?= htmlspecialchars($client['email']) ?>">
                <?php if (isset($donnees['erreurs']['email'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['email']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label for="telephone" class="sc-admin-client-form-label">Téléphone <span>*</span></label>
                <input type="tel" id="telephone" name="telephone" class="form-control sc-admin-client-form-input<?= isset($donnees['erreurs']['telephone']) ? ' is-invalid' : '' ?>" maxlength="20" value="<?= htmlspecialchars($client['telephone']) ?>">
                <?php if (isset($donnees['erreurs']['telephone'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['telephone']) ?></div>
                <?php endif; ?>
              </div>

            </div>
          </section>

          <div class="sc-admin-client-form-actions">
            <a href="clients.php" class="sc-admin-client-form-cancel">Retour sans enregistrer</a>
            <button type="submit" class="sc-admin-button">Enregistrer les modifications</button>
          </div>

        </form>
      </div>

    <?php endif; ?>

  <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
