<?php

// Doit être tout en haut, avant le moindre affichage : le contrôleur
// de connexion utilise $_SESSION sans démarrer lui-même la session.
session_start();

require_once __DIR__ . '/../../controleurs/public/ConnexionControleur.php';

$controleur = new ConnexionControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'connexion';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Connexion — Signature Coiffure</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="sc-site sc-auth-page">

  <div class="sc-auth-shell">

    <a href="accueil.php" class="sc-auth-back">
      <i class="bi bi-arrow-left" aria-hidden="true"></i>
      Retour à l’accueil
    </a>

    <div class="sc-auth-brand-wrap">
      <a href="accueil.php" class="sc-brand" aria-label="Signature Coiffure, accueil">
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

    <main class="sc-auth-card">

      <div class="sc-auth-visual">
        <img
          src="../../assets/images/salon-interieur.png"
          alt="Intérieur du salon Signature Coiffure"
          width="900"
          height="1100">

        <p>Votre prochain moment beauté commence ici.</p>
      </div>

      <section class="sc-auth-form-wrap" aria-labelledby="titre-connexion">

        <div class="sc-auth-heading">
          <p class="sc-auth-eyebrow">Heureuse de vous retrouver</p>

          <h1 id="titre-connexion">Se connecter</h1>

          <p class="sc-auth-description">
            Retrouvez vos rendez-vous et réservez
            votre prochaine parenthèse beauté.
          </p>
        </div>

        <form method="post" novalidate>

          <?php if (!empty($donnees['erreurs']['general'])): ?>
            <p class="sc-auth-message" role="status">
              <?= htmlspecialchars($donnees['erreurs']['general']) ?>
            </p>
          <?php endif; ?>

          <div class="mb-3">
            <label for="email" class="form-label">Adresse e-mail</label>

            <input
              type="email"
              class="form-control<?= isset($donnees['erreurs']['email']) ? ' is-invalid' : '' ?>"
              id="email"
              name="email"
              placeholder="vous@exemple.fr"
              autocomplete="username"
              value="<?= htmlspecialchars($donnees['email']) ?>">
            <?php if (isset($donnees['erreurs']['email'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['email']) ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-4">
            <label for="motdepasse" class="form-label">Mot de passe</label>

            <div class="sc-auth-password">
              <input
                type="password"
                class="form-control<?= isset($donnees['erreurs']['mot_de_passe']) ? ' is-invalid' : '' ?>"
                id="motdepasse"
                name="mot_de_passe"
                autocomplete="current-password">

              <button
                type="button"
                class="sc-auth-eye"
                id="afficher-motdepasse"
                aria-label="Afficher le mot de passe"
                aria-controls="motdepasse"
                aria-pressed="false">
                <i class="bi bi-eye" aria-hidden="true"></i>
              </button>
            </div>
            <?php if (isset($donnees['erreurs']['mot_de_passe'])): ?>
              <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['mot_de_passe']) ?></div>
            <?php endif; ?>
          </div>

          <button type="submit" class="sc-button sc-button-primary sc-auth-submit">
            Se connecter
          </button>

          <p class="sc-auth-switch">
            Pas encore de compte ?
            <a href="inscription.php">Créer un compte</a>
          </p>

        </form>

      </section>

    </main>

  </div>

  <script>
    const motdepasse = document.getElementById("motdepasse");
    const boutonAfficher = document.getElementById("afficher-motdepasse");

    boutonAfficher.addEventListener("click", function () {
      const afficher = motdepasse.type === "password";

      motdepasse.type = afficher ? "text" : "password";

      boutonAfficher.setAttribute("aria-pressed", String(afficher));
      boutonAfficher.setAttribute(
        "aria-label",
        afficher ? "Masquer le mot de passe" : "Afficher le mot de passe"
      );

      boutonAfficher.querySelector("i").className =
        afficher ? "bi bi-eye-slash" : "bi bi-eye";
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
