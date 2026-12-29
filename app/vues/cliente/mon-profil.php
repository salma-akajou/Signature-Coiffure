<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'CLIENT') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/cliente/ProfilControleur.php';

$controleur = new ProfilControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'mon-profil';

$utilisateur = $donnees['utilisateur'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Mon profil — Signature Coiffure</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="sc-site">

  <?php require __DIR__ . '/../../layouts/public/navbar.php'; ?>

  <main class="sc-profile-page">
    <div class="container sc-container">

      <nav class="sc-profile-breadcrumb" aria-label="Fil d'Ariane">
        <a href="../public/accueil.php">Accueil</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Mon profil</span>
      </nav>

      <header class="sc-profile-heading">
        <h1>Mon profil</h1>
        <span class="sc-profile-heading-line" aria-hidden="true"></span>
        <p>Vos coordonnées et votre mot de passe, au même endroit.</p>
      </header>

      <div class="sc-profile-sheet">

        <!-- COORDONNÉES -->
        <section class="sc-profile-section" aria-labelledby="titre-coordonnees">
          <header class="sc-profile-section-heading">
            <p class="sc-profile-eyebrow">01 — Mes informations</p>
            <h2 id="titre-coordonnees">Mes coordonnées</h2>
            <p>Mettez à jour vos informations personnelles.</p>
          </header>

          <?php if ($donnees['succesInfos']): ?>
            <p class="sc-profile-message" role="status">Vos informations ont bien été mises à jour.</p>
          <?php endif; ?>

          <form method="post" action="mon-profil.php" novalidate>
            <input type="hidden" name="formulaire" value="infos">

            <div class="row g-3">
              <div class="col-md-6">
                <label for="nom" class="sc-profile-label">Nom</label>
                <input type="text" id="nom" name="nom" class="form-control sc-profile-input<?= isset($donnees['erreursInfos']['nom']) ? ' is-invalid' : '' ?>" value="<?= htmlspecialchars($utilisateur['nom']) ?>" autocomplete="family-name" maxlength="50">
                <?php if (isset($donnees['erreursInfos']['nom'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursInfos']['nom']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label for="prenom" class="sc-profile-label">Prénom</label>
                <input type="text" id="prenom" name="prenom" class="form-control sc-profile-input<?= isset($donnees['erreursInfos']['prenom']) ? ' is-invalid' : '' ?>" value="<?= htmlspecialchars($utilisateur['prenom']) ?>" autocomplete="given-name" maxlength="50">
                <?php if (isset($donnees['erreursInfos']['prenom'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursInfos']['prenom']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label for="email" class="sc-profile-label">Adresse e-mail</label>
                <input type="email" id="email" name="email" class="form-control sc-profile-input<?= isset($donnees['erreursInfos']['email']) ? ' is-invalid' : '' ?>" value="<?= htmlspecialchars($utilisateur['email']) ?>" autocomplete="email" maxlength="100">
                <?php if (isset($donnees['erreursInfos']['email'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursInfos']['email']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label for="telephone" class="sc-profile-label">Téléphone</label>
                <input type="tel" id="telephone" name="telephone" class="form-control sc-profile-input<?= isset($donnees['erreursInfos']['telephone']) ? ' is-invalid' : '' ?>" value="<?= htmlspecialchars($utilisateur['telephone']) ?>" autocomplete="tel" maxlength="20">
                <?php if (isset($donnees['erreursInfos']['telephone'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursInfos']['telephone']) ?></div>
                <?php endif; ?>
              </div>
            </div>

            <div class="sc-profile-actions">
              <button type="submit" class="sc-profile-button sc-profile-button-primary">Enregistrer</button>
            </div>
          </form>
        </section>

        <!-- MOT DE PASSE -->
        <section class="sc-profile-section" aria-labelledby="titre-mot-de-passe">
          <header class="sc-profile-section-heading">
            <p class="sc-profile-eyebrow">02 — Sécurité du compte</p>
            <h2 id="titre-mot-de-passe">Changer mon mot de passe</h2>
            <p>Renseignez votre mot de passe actuel et choisissez le nouveau.</p>
          </header>

          <?php if ($donnees['succesMotDePasse']): ?>
            <p class="sc-profile-message" role="status">Votre mot de passe a bien été modifié.</p>
          <?php endif; ?>

          <form method="post" action="mon-profil.php" novalidate>
            <input type="hidden" name="formulaire" value="mot_de_passe">

            <div class="row g-3">
              <div class="col-lg-4">
                <label for="mot-de-passe-actuel" class="sc-profile-label">Mot de passe actuel</label>
                <input type="password" id="mot-de-passe-actuel" name="mot_de_passe_actuel" class="form-control sc-profile-input<?= isset($donnees['erreursMotDePasse']['mot_de_passe_actuel']) ? ' is-invalid' : '' ?>" autocomplete="current-password">
                <?php if (isset($donnees['erreursMotDePasse']['mot_de_passe_actuel'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursMotDePasse']['mot_de_passe_actuel']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-lg-4">
                <label for="nouveau-mot-de-passe" class="sc-profile-label">Nouveau mot de passe</label>
                <input type="password" id="nouveau-mot-de-passe" name="nouveau_mot_de_passe" class="form-control sc-profile-input<?= isset($donnees['erreursMotDePasse']['nouveau_mot_de_passe']) ? ' is-invalid' : '' ?>" autocomplete="new-password" aria-describedby="aide-mot-de-passe">
                <?php if (isset($donnees['erreursMotDePasse']['nouveau_mot_de_passe'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursMotDePasse']['nouveau_mot_de_passe']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-lg-4">
                <label for="confirmation" class="sc-profile-label">Confirmer le nouveau mot de passe</label>
                <input type="password" id="confirmation" name="confirmation" class="form-control sc-profile-input<?= isset($donnees['erreursMotDePasse']['confirmation']) ? ' is-invalid' : '' ?>" autocomplete="new-password">
                <?php if (isset($donnees['erreursMotDePasse']['confirmation'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursMotDePasse']['confirmation']) ?></div>
                <?php endif; ?>
              </div>
            </div>

            <div class="sc-profile-password-bottom">
              <p id="aide-mot-de-passe" class="sc-profile-hint">Au moins 8 caractères pour le nouveau mot de passe.</p>
              <button type="submit" class="sc-profile-button sc-profile-button-outline">Modifier le mot de passe</button>
            </div>
          </form>
        </section>

      </div>

      <a href="mes-rendez-vous.php" class="sc-profile-back">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        Retour à mes rendez-vous
      </a>

    </div>
  </main>

  <?php require __DIR__ . '/../../layouts/public/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
