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

require_once __DIR__ . '/../../controleurs/admin/GestionClientsControleur.php';

$controleur = new GestionClientsControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'clients';
$titrePage = 'Clientes';

$messagesSucces = [
    'cliente-ajoutee' => 'Le compte de la cliente a bien été créé.',
    'cliente-modifiee' => 'Les informations de la cliente ont bien été modifiées.',
];
$messageSucces = $messagesSucces[$_GET['action'] ?? ''] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Gestion des clientes — Signature Coiffure</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="sc-admin-body">

  <?php require __DIR__ . '/../../layouts/admin/header.php'; ?>

    <!-- EN-TÊTE -->
    <div class="sc-admin-page-heading">
      <div>
        <h1>Gestion des clientes</h1>
        <p>Retrouvez les coordonnées des clientes et gérez leurs informations.</p>
      </div>

      <a href="ajouter-cliente.php" class="sc-admin-button">
        <i class="bi bi-plus-lg" aria-hidden="true"></i>
        Ajouter une cliente
      </a>
    </div>

    <?php if ($messageSucces !== null): ?>
      <p class="sc-admin-services-message" role="status"><?= htmlspecialchars($messageSucces) ?></p>
    <?php endif; ?>

    <!-- RECHERCHE -->
    <section class="sc-admin-clients-search-card" aria-labelledby="titre-recherche">
      <h2 id="titre-recherche">
        <label for="recherche-cliente">Rechercher une cliente</label>
      </h2>

      <div class="sc-admin-clients-search">
        <i class="bi bi-search" aria-hidden="true"></i>
        <input type="search" id="recherche-cliente" class="form-control sc-admin-clients-input" placeholder="Nom, prénom, e-mail ou téléphone…" aria-controls="liste-clientes">
      </div>
    </section>

    <!-- LISTE -->
    <section class="sc-admin-panel" aria-labelledby="titre-clientes">
      <div class="sc-admin-panel-heading">
        <div>
          <h2 id="titre-clientes">Les clientes</h2>
          <p id="nombre-clientes" class="sc-admin-clients-count" role="status"><?= count($donnees['clients']) ?> clientes</p>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table sc-admin-table sc-admin-clients-table">

          <caption class="visually-hidden">Liste des clientes et de leurs coordonnées</caption>

          <thead>
            <tr>
              <th scope="col">Cliente</th>
              <th scope="col">Adresse e-mail</th>
              <th scope="col">Téléphone</th>
              <th scope="col">Inscription</th>
              <th scope="col" class="text-center">Action</th>
            </tr>
          </thead>

          <tbody id="liste-clientes">
            <?php foreach ($donnees['clients'] as $client): ?>
              <?php $initiales = mb_strtoupper(mb_substr($client['prenom'], 0, 1) . mb_substr($client['nom'], 0, 1)); ?>
              <tr>
                <th scope="row">
                  <div class="sc-admin-client-person">
                    <span class="sc-admin-client-initials" aria-hidden="true"><?= htmlspecialchars($initiales) ?></span>
                    <span class="sc-admin-client-name"><?= htmlspecialchars($client['prenom'] . ' ' . $client['nom']) ?></span>
                  </div>
                </th>

                <td>
                  <a href="mailto:<?= htmlspecialchars($client['email']) ?>" class="sc-admin-client-email"><?= htmlspecialchars($client['email']) ?></a>
                </td>

                <td class="text-nowrap">
                  <a href="tel:<?= htmlspecialchars($client['telephone']) ?>" class="sc-admin-client-phone"><?= htmlspecialchars($client['telephone']) ?></a>
                </td>

                <td class="text-nowrap">
                  <time datetime="<?= $client['date_creation'] ?>"><?= date('d/m/Y', strtotime($client['date_creation'])) ?></time>
                </td>

                <td class="text-center">
                  <a href="modifier-cliente.php?id=<?= $client['id'] ?>" class="sc-admin-icon-button" aria-label="Modifier les coordonnées de <?= htmlspecialchars($client['prenom'] . ' ' . $client['nom']) ?>" title="Modifier">
                    <i class="bi bi-pencil" aria-hidden="true"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>

        </table>
      </div>

      <p id="aucune-cliente" class="sc-admin-clients-empty" hidden>Aucune cliente ne correspond à votre recherche.</p>

    </section>

  <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const recherche = document.getElementById('recherche-cliente');
    const lignes = document.querySelectorAll('#liste-clientes tr');
    const compteur = document.getElementById('nombre-clientes');
    const messageVide = document.getElementById('aucune-cliente');

    function normaliser(texte) {
      return texte.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    }

    function filtrerClientes() {
      const texteRecherche = normaliser(recherche.value);

      // Permet aussi de rechercher un téléphone sans espaces.
      const chiffresRecherche = recherche.value.replace(/\D/g, '');
      const rechercheTelephone = /^[\d\s+().-]+$/.test(recherche.value.trim()) && chiffresRecherche !== '';

      let nombreVisible = 0;

      lignes.forEach(function (ligne) {
        const nom = normaliser(ligne.querySelector('.sc-admin-client-name').textContent);
        const email = normaliser(ligne.querySelector('.sc-admin-client-email').textContent);
        const telephone = ligne.querySelector('.sc-admin-client-phone').textContent.replace(/\D/g, '');

        const afficher = nom.includes(texteRecherche)
          || email.includes(texteRecherche)
          || (rechercheTelephone && telephone.includes(chiffresRecherche));

        ligne.hidden = !afficher;

        if (afficher) nombreVisible++;
      });

      compteur.textContent = nombreVisible + (nombreVisible === 1 ? ' cliente' : ' clientes');
      messageVide.hidden = nombreVisible !== 0;
    }

    recherche.addEventListener('input', filtrerClientes);
  </script>

</body>
</html>
