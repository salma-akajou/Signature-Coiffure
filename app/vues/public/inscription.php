<?php

session_start();

require_once __DIR__ . '/../../controleurs/public/InscriptionControleur.php';

$controleur = new InscriptionControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'inscription';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Créer un compte — Signature Coiffure</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="sc-site sc-register-page">

  <div class="sc-register-shell">

    <a href="accueil.php" class="sc-register-back">
      <i class="bi bi-arrow-left" aria-hidden="true"></i>
      Retour à l’accueil
    </a>

    <div class="sc-register-brand-wrap">
      <a href="accueil.php" class="sc-brand sc-register-brand" aria-label="Signature Coiffure — Accueil">
        <span class="sc-monogram" aria-hidden="true">
          <span>S</span>
          <span>C</span>
        </span>

        <span class="sc-brand-text">
          <span>Signature Coiffure</span>
          <small>COIFFURE &amp; BEAUTÉ</small>
        </span>
      </a>
    </div>

    <main class="sc-register-card">

      <aside class="sc-register-visual">
        <img
          src="../../assets/images/salon-interieur.png"
          alt="Intérieur du salon Signature Coiffure aux teintes lavande">

        <p>
          Un compte, mille envies<br>
          de prendre soin de vous.
        </p>

        <span class="sc-register-decoration" aria-hidden="true"></span>
      </aside>

      <section class="sc-register-content" aria-labelledby="titre-inscription">

        <header class="sc-register-heading">
          <p class="sc-register-eyebrow">Bienvenue chez Signature Coiffure</p>

          <h1 id="titre-inscription">Créer un compte</h1>

          <p class="sc-register-description">
            Réservez vos moments beauté et retrouvez vos
            rendez-vous en toute simplicité.
          </p>
        </header>

        <form method="post" novalidate>

          <div class="row g-3">

            <div class="col-sm-6">
              <label for="nom" class="sc-register-label">Nom <span>*</span></label>

              <input
                type="text"
                id="nom"
                name="nom"
                class="form-control sc-register-input<?= isset($donnees['erreurs']['nom']) ? ' is-invalid' : '' ?>"
                placeholder="Votre nom"
                autocomplete="family-name"
                maxlength="50"
                value="<?= htmlspecialchars($donnees['valeurs']['nom']) ?>">
              <?php if (isset($donnees['erreurs']['nom'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['nom']) ?></div>
              <?php endif; ?>
            </div>

            <div class="col-sm-6">
              <label for="prenom" class="sc-register-label">Prénom <span>*</span></label>

              <input
                type="text"
                id="prenom"
                name="prenom"
                class="form-control sc-register-input<?= isset($donnees['erreurs']['prenom']) ? ' is-invalid' : '' ?>"
                placeholder="Votre prénom"
                autocomplete="given-name"
                maxlength="50"
                value="<?= htmlspecialchars($donnees['valeurs']['prenom']) ?>">
              <?php if (isset($donnees['erreurs']['prenom'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['prenom']) ?></div>
              <?php endif; ?>
            </div>

            <div class="col-12">
              <label for="email" class="sc-register-label">Adresse e-mail <span>*</span></label>

              <input
                type="email"
                id="email"
                name="email"
                class="form-control sc-register-input<?= isset($donnees['erreurs']['email']) ? ' is-invalid' : '' ?>"
                placeholder="vous@exemple.fr"
                autocomplete="email"
                maxlength="100"
                value="<?= htmlspecialchars($donnees['valeurs']['email']) ?>">
              <?php if (isset($donnees['erreurs']['email'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['email']) ?></div>
              <?php endif; ?>
            </div>

            <div class="col-12">
              <label for="telephone" class="sc-register-label">Téléphone <span>*</span></label>

              <input
                type="tel"
                id="telephone"
                name="telephone"
                class="form-control sc-register-input<?= isset($donnees['erreurs']['telephone']) ? ' is-invalid' : '' ?>"
                placeholder="Votre numéro de téléphone"
                autocomplete="tel"
                maxlength="20"
                value="<?= htmlspecialchars($donnees['valeurs']['telephone']) ?>">
              <?php if (isset($donnees['erreurs']['telephone'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['telephone']) ?></div>
              <?php endif; ?>
            </div>

            <div class="col-sm-6">
              <label for="mot-de-passe" class="sc-register-label">Mot de passe <span>*</span></label>

              <div class="sc-register-password">
                <input
                  type="password"
                  id="mot-de-passe"
                  name="mot_de_passe"
                  class="form-control sc-register-input<?= isset($donnees['erreurs']['mot_de_passe']) ? ' is-invalid' : '' ?>"
                  autocomplete="new-password"
                  aria-describedby="aide-mot-de-passe">

                <button
                  type="button"
                  class="sc-register-eye"
                  data-password="mot-de-passe"
                  aria-label="Afficher le mot de passe"
                  aria-controls="mot-de-passe"
                  aria-pressed="false">
                  <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
              </div>
              <?php if (isset($donnees['erreurs']['mot_de_passe'])): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['mot_de_passe']) ?></div>
              <?php endif; ?>
            </div>

            <div class="col-sm-6">
              <label for="confirmation" class="sc-register-label">Confirmation <span>*</span></label>

              <div class="sc-register-password">
                <input
                  type="password"
                  id="confirmation"
                  name="confirmation"
                  class="form-control sc-register-input<?= isset($donnees['erreurs']['confirmation']) ? ' is-invalid' : '' ?>"
                  autocomplete="new-password">

                <button
                  type="button"
                  class="sc-register-eye"
                  data-password="confirmation"
                  aria-label="Afficher la confirmation du mot de passe"
                  aria-controls="confirmation"
                  aria-pressed="false">
                  <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
              </div>
              <?php if (isset($donnees['erreurs']['confirmation'])): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['confirmation']) ?></div>
              <?php endif; ?>
            </div>

          </div>

          <p id="aide-mot-de-passe" class="sc-register-hint">
            Au moins 8 caractères pour votre mot de passe.
          </p>

          <button type="submit" class="sc-register-submit">
            Créer mon compte
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </button>

          <p class="sc-register-switch">
            Déjà un compte ?
            <a href="connexion.php">Se connecter</a>
          </p>

        </form>

      </section>

    </main>

  </div>

  <script>
    const motDePasse = document.getElementById("mot-de-passe");
    const confirmation = document.getElementById("confirmation");

    document.querySelectorAll(".sc-register-eye").forEach(function (bouton) {
      bouton.addEventListener("click", function () {
        const champ = document.getElementById(bouton.dataset.password);
        const afficher = champ.type === "password";

        champ.type = afficher ? "text" : "password";

        bouton.setAttribute("aria-pressed", String(afficher));
        bouton.setAttribute(
          "aria-label",
          afficher ? "Masquer le mot de passe" : "Afficher le mot de passe"
        );

        bouton.querySelector("i").className =
          afficher ? "bi bi-eye-slash" : "bi bi-eye";
      });
    });

    function verifierConfirmation() {
      const differents =
        confirmation.value !== "" &&
        confirmation.value !== motDePasse.value;

      confirmation.setCustomValidity(
        differents ? "Les deux mots de passe doivent être identiques." : ""
      );
    }

    motDePasse.addEventListener("input", verifierConfirmation);
    confirmation.addEventListener("input", verifierConfirmation);
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
