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

require_once __DIR__ . '/../../controleurs/admin/AjouterClienteControleur.php';

$controleur = new AjouterClienteControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'clients';
$titrePage = 'Clientes';

$depuisReservation = $donnees['retour'] === 'rendez-vous';
$lienRetour = $depuisReservation ? 'ajouter-rendez-vous.php' : 'clients.php';
$texteRetour = $depuisReservation ? 'Retour à la réservation' : 'Retour aux clientes';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Ajouter une cliente — Signature Coiffure</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="sc-admin-body">

  <?php require __DIR__ . '/../../layouts/admin/header.php'; ?>

    <a href="<?= $lienRetour ?>" class="sc-admin-client-form-back">
      <i class="bi bi-arrow-left" aria-hidden="true"></i>
      <span><?= $texteRetour ?></span>
    </a>

    <div class="sc-admin-page-heading">
      <div>
        <h1>Ajouter une cliente</h1>
        <p>Créez un compte pour une cliente reçue au salon ou par téléphone.</p>
      </div>
    </div>

    <div class="sc-admin-client-form-card">

      <form method="post" action="ajouter-cliente.php<?= $depuisReservation ? '?retour=rendez-vous' : '' ?>" novalidate>
        <input type="hidden" name="retour" value="<?= htmlspecialchars($donnees['retour']) ?>">

        <!-- COORDONNÉES -->
        <section aria-labelledby="titre-coordonnees">
          <h2 id="titre-coordonnees" class="sc-admin-client-form-title">Coordonnées de la cliente</h2>

          <div class="row g-4">

            <div class="col-md-6">
              <label for="nom" class="sc-admin-client-form-label">Nom <span>*</span></label>
              <input type="text" id="nom" name="nom" class="form-control sc-admin-client-form-input<?= isset($donnees['erreurs']['nom']) ? ' is-invalid' : '' ?>" placeholder="Nom de la cliente" maxlength="50" value="<?= htmlspecialchars($donnees['valeurs']['nom']) ?>">
              <?php if (isset($donnees['erreurs']['nom'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['nom']) ?></div>
              <?php endif; ?>
            </div>

            <div class="col-md-6">
              <label for="prenom" class="sc-admin-client-form-label">Prénom <span>*</span></label>
              <input type="text" id="prenom" name="prenom" class="form-control sc-admin-client-form-input<?= isset($donnees['erreurs']['prenom']) ? ' is-invalid' : '' ?>" placeholder="Prénom de la cliente" maxlength="50" value="<?= htmlspecialchars($donnees['valeurs']['prenom']) ?>">
              <?php if (isset($donnees['erreurs']['prenom'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['prenom']) ?></div>
              <?php endif; ?>
            </div>

            <div class="col-md-6">
              <label for="email" class="sc-admin-client-form-label">Adresse e-mail <span>*</span></label>
              <input type="email" id="email" name="email" class="form-control sc-admin-client-form-input<?= isset($donnees['erreurs']['email']) ? ' is-invalid' : '' ?>" placeholder="cliente@exemple.fr" maxlength="100" value="<?= htmlspecialchars($donnees['valeurs']['email']) ?>">
              <?php if (isset($donnees['erreurs']['email'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['email']) ?></div>
              <?php endif; ?>
            </div>

            <div class="col-md-6">
              <label for="telephone" class="sc-admin-client-form-label">Téléphone <span>*</span></label>
              <input type="tel" id="telephone" name="telephone" class="form-control sc-admin-client-form-input<?= isset($donnees['erreurs']['telephone']) ? ' is-invalid' : '' ?>" placeholder="Numéro de téléphone" maxlength="20" value="<?= htmlspecialchars($donnees['valeurs']['telephone']) ?>">
              <?php if (isset($donnees['erreurs']['telephone'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['telephone']) ?></div>
              <?php endif; ?>
            </div>

          </div>
        </section>

        <!-- ACCÈS AU COMPTE -->
        <section class="sc-admin-client-access" aria-labelledby="titre-acces">
          <h2 id="titre-acces" class="sc-admin-client-form-title">Accès au compte</h2>

          <div class="row g-4">

            <div class="col-md-6">
              <label for="mot-de-passe" class="sc-admin-client-form-label">Mot de passe provisoire <span>*</span></label>

              <div class="sc-admin-client-password">
                <input type="password" id="mot-de-passe" name="mot_de_passe" class="form-control sc-admin-client-form-input<?= isset($donnees['erreurs']['mot_de_passe']) ? ' is-invalid' : '' ?>" autocomplete="new-password" aria-describedby="aide-mot-de-passe">

                <button type="button" class="sc-admin-client-eye" data-password="mot-de-passe" aria-label="Afficher le mot de passe" aria-controls="mot-de-passe" aria-pressed="false">
                  <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
              </div>

              <p id="aide-mot-de-passe" class="sc-admin-client-form-help">Au moins 8 caractères.</p>
              <?php if (isset($donnees['erreurs']['mot_de_passe'])): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['mot_de_passe']) ?></div>
              <?php endif; ?>
            </div>

            <div class="col-md-6">
              <label for="confirmation" class="sc-admin-client-form-label">Confirmer le mot de passe <span>*</span></label>

              <div class="sc-admin-client-password">
                <input type="password" id="confirmation" name="confirmation" class="form-control sc-admin-client-form-input<?= isset($donnees['erreurs']['confirmation']) ? ' is-invalid' : '' ?>" autocomplete="new-password">

                <button type="button" class="sc-admin-client-eye" data-password="confirmation" aria-label="Afficher le mot de passe" aria-controls="confirmation" aria-pressed="false">
                  <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
              </div>
              <?php if (isset($donnees['erreurs']['confirmation'])): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['confirmation']) ?></div>
              <?php endif; ?>
            </div>

          </div>
        </section>

        <!-- ACTIONS -->
        <div class="sc-admin-client-form-actions">
          <a href="<?= $lienRetour ?>" class="sc-admin-client-form-cancel">Retour sans enregistrer</a>
          <button type="submit" class="sc-admin-button">Créer le compte</button>
        </div>

      </form>
    </div>

  <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Afficher ou masquer un mot de passe.
    document.querySelectorAll('.sc-admin-client-eye').forEach(function (bouton) {
      bouton.addEventListener('click', function () {
        const champ = document.getElementById(bouton.dataset.password);
        const afficher = champ.type === 'password';

        champ.type = afficher ? 'text' : 'password';

        bouton.setAttribute('aria-pressed', String(afficher));
        bouton.setAttribute('aria-label', afficher ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
        bouton.querySelector('i').className = afficher ? 'bi bi-eye-slash' : 'bi bi-eye';
      });
    });

    const motDePasse = document.getElementById('mot-de-passe');
    const confirmation = document.getElementById('confirmation');

    function verifierConfirmation() {
      const differents = confirmation.value !== '' && confirmation.value !== motDePasse.value;
      confirmation.setCustomValidity(differents ? 'Les deux mots de passe doivent être identiques.' : '');
    }

    motDePasse.addEventListener('input', verifierConfirmation);
    confirmation.addEventListener('input', verifierConfirmation);
  </script>

</body>
</html>
