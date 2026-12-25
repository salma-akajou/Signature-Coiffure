<?php

session_start();

require_once __DIR__ . '/../../controleurs/public/PrestationsControleur.php';

$controleur = new PrestationsControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'prestations';

$nombre = count($donnees['prestations']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Nos prestations — Signature Coiffure</title>

  <meta name="description" content="Découvrez les prestations de coiffure, onglerie, soins, bien-être et maquillage de Signature Coiffure.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="sc-site sc-catalog-page">

  <?php require __DIR__ . '/../../layouts/public/navbar.php'; ?>

  <main>

    <!-- Présentation -->
    <section class="sc-catalog-hero" aria-labelledby="titre-catalogue">

      <div class="container sc-container">

        <nav class="sc-catalog-breadcrumb" aria-label="Fil d’Ariane">
          <ol>
            <li><a href="accueil.php">Accueil</a></li>
            <li aria-current="page">Prestations</li>
          </ol>
        </nav>

        <div class="sc-catalog-intro">
          <h1 id="titre-catalogue">
            À chaque envie, sa touche de beauté.
          </h1>

          <p>
            Coiffure, soins et mise en beauté : découvrez nos prestations
            et choisissez votre prochain moment pour vous.
          </p>
        </div>

      </div>
    </section>

    <div class="container sc-container">

      <!-- Recherche et filtre -->
      <!-- "#resultats" évite que la page remonte tout en haut après un filtre. -->
      <form method="get" action="prestations.php#resultats" class="sc-catalog-filters" aria-label="Rechercher une prestation">

        <div class="sc-catalog-search">
          <label for="recherche" class="visually-hidden">Rechercher une prestation</label>

          <i class="bi bi-search" aria-hidden="true"></i>

          <input
            type="search"
            id="recherche"
            name="recherche"
            class="form-control"
            placeholder="Rechercher une prestation…"
            value="<?= htmlspecialchars($donnees['recherche']) ?>">
        </div>

        <div class="sc-catalog-category">
          <label for="categorie">Catégorie</label>

          <select id="categorie" name="categorie" class="form-select" onchange="this.form.submit()">
            <option value="">Toutes les catégories</option>
            <?php foreach ($donnees['categories'] as $categorie): ?>
              <option value="<?= (int) $categorie['id_categorie'] ?>" <?= $donnees['idCategorie'] === (int) $categorie['id_categorie'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($categorie['nom']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <button type="submit" class="visually-hidden">Filtrer</button>

      </form>

      <p class="sc-catalog-slot-note">
        Un rendez-vous, une prestation, un créneau d’une heure.
      </p>

      <!-- Catalogue -->
      <section id="resultats" class="sc-catalog-section" aria-labelledby="titre-prestations">

        <div class="sc-catalog-heading">
          <h2 id="titre-prestations">Nos prestations</h2>

          <span class="sc-catalog-count">
            <?= $nombre ?> prestation<?= $nombre > 1 ? 's' : '' ?>
          </span>
        </div>

        <?php if ($nombre === 0): ?>

          <div class="sc-catalog-empty">
            <i class="bi bi-search" aria-hidden="true"></i>
            <p>Aucune prestation ne correspond à votre recherche.</p>
          </div>

        <?php else: ?>

          <div class="sc-catalog-grid">

            <?php foreach ($donnees['prestations'] as $prestation): ?>
              <article class="sc-catalog-card">
                <img
                  src="../../assets/images/<?= htmlspecialchars($prestation['photo']) ?>"
                  alt="<?= htmlspecialchars($prestation['nom']) ?>">

                <div class="sc-catalog-card-content">
                  <h3><?= htmlspecialchars($prestation['nom']) ?></h3>
                  <p><?= htmlspecialchars($prestation['description']) ?></p>

                  <div class="sc-catalog-card-bottom">
                    <span class="sc-catalog-price"><?= number_format((float) $prestation['prix'], 2, ',', ' ') ?> €</span>

                    <a href="../cliente/reserver-rendez-vous.php?prestation=<?= (int) $prestation['id'] ?>"
                       class="sc-catalog-book"
                       aria-label="Réserver : <?= htmlspecialchars($prestation['nom']) ?>">
                      Réserver
                    </a>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>

          </div>

        <?php endif; ?>

      </section>
    </div>

  </main>

  <?php require __DIR__ . '/../../layouts/public/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
