<?php

session_start();

// Page réservée aux clientes/clients connectés.
if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'CLIENT') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/cliente/ReserverRendezVousControleur.php';

$controleur = new ReserverRendezVousControleur();
$donnees = $controleur->afficher();

// Après une réservation réussie, direction "Mes rendez-vous".
if ($donnees['succes']) {
    header('Location: mes-rendez-vous.php?confirmation=1');
    exit;
}

$pageActuelle = 'reserver';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Réserver — Signature Coiffure</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="sc-site">

  <?php require __DIR__ . '/../../layouts/public/navbar.php'; ?>

  <main class="sc-book-page">
    <div class="container sc-container">

      <nav class="sc-book-breadcrumb" aria-label="Fil d'Ariane">
        <a href="../public/accueil.php">Accueil</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Réserver</span>
      </nav>

      <header class="sc-book-heading">
        <p class="sc-book-eyebrow">Votre parenthèse beauté</p>
        <h1>Réserver un rendez-vous</h1>
        <p>Votre prochain moment beauté commence ici.</p>
      </header>

      <?php if (!empty($donnees['erreurs'])): ?>
        <p class="sc-book-feedback" role="status"><?= htmlspecialchars($donnees['erreurs'][0]) ?></p>
      <?php endif; ?>

      <form id="form-reservation" method="post" action="reserver-rendez-vous.php">
        <div class="row g-4 align-items-start">

          <!-- FORMULAIRE -->
          <div class="col-lg-8">
            <div class="sc-book-form-card">

              <!-- PRESTATION -->
              <section class="sc-book-section">
                <h2 class="sc-book-section-title">
                  <span>1</span>
                  Votre prestation
                </h2>

                <label for="prestation" class="visually-hidden">Choisissez une prestation</label>

                <select id="prestation" name="id_prestation" class="form-select sc-book-input" required>
                  <option value="">Choisissez une prestation</option>
                  <?php foreach ($donnees['prestations'] as $prestation): ?>
                    <option value="<?= $prestation['id'] ?>">
                      <?= htmlspecialchars($prestation['nom']) ?> — <?= number_format((float) $prestation['prix'], 0, ',', ' ') ?> €
                    </option>
                  <?php endforeach; ?>
                </select>
              </section>

              <!-- PROFESSIONNELLE -->
              <section class="sc-book-section">
                <h2 class="sc-book-section-title">
                  <span>2</span>
                  Votre professionnelle
                </h2>

                <label for="professionnelle" class="visually-hidden">Choisissez une professionnelle</label>

                <select id="professionnelle" name="id_coiffeur" class="form-select sc-book-input" disabled required>
                  <option value="">Choisissez d'abord une prestation</option>
                </select>
              </section>

              <!-- DATE ET HEURE -->
              <section class="sc-book-section">
                <h2 class="sc-book-section-title">
                  <span>3</span>
                  La date et l'heure
                </h2>

                <label for="date-rendez-vous" class="sc-book-label">Date du rendez-vous</label>

                <input
                  type="date"
                  id="date-rendez-vous"
                  name="date_rendez_vous"
                  class="form-control sc-book-input sc-book-date"
                  min="<?= date('Y-m-d') ?>"
                  disabled
                  required
                >

                <fieldset class="sc-book-slots-fieldset">
                  <legend class="sc-book-label">Créneaux disponibles</legend>

                  <div id="conteneur-creneaux" class="sc-book-empty">
                    <i class="bi bi-clock" aria-hidden="true"></i>
                    <span>Les horaires disponibles s'afficheront après vos choix.</span>
                  </div>
                </fieldset>

                <p class="sc-book-note">Du lundi au samedi, de 10 h à 21 h. Rendez-vous d'une heure.</p>
              </section>

              <!-- TÉLÉPHONE -->
              <section class="sc-book-section">
                <h2 class="sc-book-section-title">
                  <span>4</span>
                  Votre contact
                </h2>

                <label for="telephone" class="sc-book-label">Téléphone de contact</label>

                <input
                  type="tel"
                  id="telephone"
                  class="form-control sc-book-input"
                  value="<?= htmlspecialchars($donnees['telephone']) ?>"
                  readonly
                >

                <p class="sc-book-contact-help">
                  Le salon vous joindra au numéro de votre profil si nécessaire.
                  <a href="mon-profil.php">Modifier mon numéro</a>.
                </p>
              </section>

            </div>
          </div>

          <!-- RÉCAPITULATIF -->
          <div class="col-lg-4">
            <aside class="sc-book-summary">
              <h2>Votre rendez-vous</h2>

              <p id="resume-intro" class="sc-book-summary-intro">
                Le récapitulatif se complétera au fil de vos choix.
              </p>

              <dl class="sc-book-summary-list">
                <div>
                  <dt>Prestation</dt>
                  <dd id="resume-prestation">—</dd>
                </div>

                <div>
                  <dt>Professionnelle</dt>
                  <dd id="resume-professionnelle">—</dd>
                </div>

                <div>
                  <dt>Date</dt>
                  <dd id="resume-date">—</dd>
                </div>

                <div>
                  <dt>Horaire</dt>
                  <dd id="resume-heure">—</dd>
                </div>
              </dl>

              <div class="sc-book-total">
                <span>Total</span>
                <strong id="resume-prix">—</strong>
              </div>

              <button type="submit" name="confirmer" value="1" id="confirmer-reservation" class="sc-book-confirm" disabled>
                Confirmer mon rendez-vous
              </button>

              <p class="sc-book-payment">Paiement au salon.</p>
            </aside>
          </div>

        </div>
      </form>

    </div>
  </main>

  <?php require __DIR__ . '/../../layouts/public/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Données nécessaires au formulaire, fournies par PHP une seule fois :
    // tout se met à jour ensuite directement dans la page, sans la recharger.
    const prestations = <?= json_encode(array_map(function ($p) {
        return ['id' => (int) $p['id'], 'nom' => $p['nom'], 'prix' => (float) $p['prix']];
    }, $donnees['prestations'])) ?>;

    const coiffeurs = <?= json_encode(array_map(function ($c) {
        return ['id' => (int) $c['id'], 'nom' => $c['prenom'] . ' ' . $c['nom'], 'prestations' => $c['prestations']];
    }, $donnees['coiffeurs'])) ?>;

    const creneauxPossibles = <?= json_encode($donnees['creneauxPossibles']) ?>;

    const creneauxReserves = <?= json_encode(array_map(function ($r) {
        return ['coiffeur' => (int) $r['coiffeur_id'], 'date' => $r['date_rendez_vous'], 'heure' => substr($r['heure_debut'], 0, 5)];
    }, $donnees['creneauxReserves'])) ?>;

    // Valeurs à restaurer au chargement : soit un lien "Réserver" depuis
    // une autre page, soit la saisie précédente si la confirmation a échoué.
    const idPrestationInitial = <?= json_encode($donnees['idPrestation']) ?>;
    const idCoiffeurInitial = <?= json_encode($donnees['idCoiffeur']) ?>;
    const dateInitiale = <?= json_encode($donnees['date']) ?>;
    const heureInitiale = <?= json_encode($donnees['heure']) ?>;

    const champPrestation = document.getElementById('prestation');
    const champProfessionnelle = document.getElementById('professionnelle');
    const champDate = document.getElementById('date-rendez-vous');
    const conteneurCreneaux = document.getElementById('conteneur-creneaux');
    const boutonConfirmer = document.getElementById('confirmer-reservation');
    const resumeIntro = document.getElementById('resume-intro');

    const formatPrix = new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 });

    function trouverPrestation(id) {
      return prestations.find(function (p) { return p.id === Number(id); });
    }

    function trouverCoiffeur(id) {
      return coiffeurs.find(function (c) { return c.id === Number(id); });
    }

    function messageCreneaux(texte) {
      conteneurCreneaux.className = 'sc-book-empty';
      conteneurCreneaux.innerHTML = '<i class="bi bi-clock" aria-hidden="true"></i><span>' + texte + '</span>';
    }

    function actualiserResume() {
      const prestation = trouverPrestation(champPrestation.value);
      const coiffeur = trouverCoiffeur(champProfessionnelle.value);
      const heure = conteneurCreneaux.querySelector('input[name="heure_debut"]:checked');

      resumeIntro.hidden = Boolean(prestation);

      document.getElementById('resume-prestation').textContent = prestation ? prestation.nom : '—';
      document.getElementById('resume-professionnelle').textContent = coiffeur ? coiffeur.nom : '—';

      document.getElementById('resume-date').textContent = champDate.value
        ? new Date(champDate.value + 'T12:00:00').toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' })
        : '—';

      if (heure) {
        const debut = Number(heure.value.split(':')[0]);
        document.getElementById('resume-heure').textContent = heure.value + ' – ' + String(debut + 1).padStart(2, '0') + ':00';
      } else {
        document.getElementById('resume-heure').textContent = '—';
      }

      document.getElementById('resume-prix').textContent = prestation ? formatPrix.format(prestation.prix) + ' €' : '—';

      boutonConfirmer.disabled = !(prestation && coiffeur && champDate.value && heure);
    }

    // Remplit la liste des professionnelles selon la prestation choisie.
    function actualiserProfessionnelles() {
      const idPrestation = Number(champPrestation.value) || null;

      champProfessionnelle.innerHTML = '';
      champDate.value = '';
      champDate.disabled = true;
      messageCreneaux("Les horaires disponibles s'afficheront après vos choix.");

      if (!idPrestation) {
        champProfessionnelle.disabled = true;
        champProfessionnelle.add(new Option("Choisissez d'abord une prestation", ''));
        actualiserResume();
        return;
      }

      champProfessionnelle.disabled = false;
      champProfessionnelle.add(new Option('Choisissez une professionnelle', ''));

      coiffeurs
        .filter(function (c) { return c.prestations.includes(idPrestation); })
        .forEach(function (c) { champProfessionnelle.add(new Option(c.nom, c.id)); });

      actualiserResume();
    }

    // Construit les créneaux de la date choisie, en grisant ceux déjà pris.
    function actualiserCreneaux() {
      if (!champProfessionnelle.value || !champDate.value) {
        messageCreneaux("Les horaires disponibles s'afficheront après vos choix.");
        actualiserResume();
        return;
      }

      const idCoiffeur = Number(champProfessionnelle.value);
      const date = champDate.value;

      const heuresPrises = creneauxReserves
        .filter(function (r) { return r.coiffeur === idCoiffeur && r.date === date; })
        .map(function (r) { return r.heure; });

      const maintenant = new Date();
      const aujourdHui = maintenant.toISOString().slice(0, 10);
      const heureActuelle = maintenant.toTimeString().slice(0, 5);

      conteneurCreneaux.className = 'sc-book-slots';
      conteneurCreneaux.innerHTML = '';

      // Chaque créneau reste affiché ; seuls ceux déjà pris ou passés
      // sont grisés (disabled), comme dans la maquette.
      creneauxPossibles.forEach(function (heure) {
        const indisponible = heuresPrises.includes(heure) || (date === aujourdHui && heure <= heureActuelle);

        const label = document.createElement('label');
        label.className = 'sc-book-slot';

        const radio = document.createElement('input');
        radio.type = 'radio';
        radio.name = 'heure_debut';
        radio.value = heure;
        radio.disabled = indisponible;
        radio.required = true;
        radio.addEventListener('change', actualiserResume);

        const texte = document.createElement('span');
        texte.textContent = heure;

        label.append(radio, texte);
        conteneurCreneaux.append(label);
      });

      actualiserResume();
    }

    champPrestation.addEventListener('change', actualiserProfessionnelles);

    champProfessionnelle.addEventListener('change', function () {
      champDate.value = '';
      champDate.disabled = !champProfessionnelle.value;
      messageCreneaux("Les horaires disponibles s'afficheront après vos choix.");
      actualiserResume();
    });

    champDate.addEventListener('change', actualiserCreneaux);

    // Restaure la présélection ou la saisie précédente, s'il y en a une.
    if (idPrestationInitial) {
      champPrestation.value = idPrestationInitial;
      actualiserProfessionnelles();

      if (idCoiffeurInitial && trouverCoiffeur(idCoiffeurInitial)) {
        champProfessionnelle.value = idCoiffeurInitial;
        champDate.disabled = false;

        if (dateInitiale) {
          champDate.value = dateInitiale;
          actualiserCreneaux();

          if (heureInitiale) {
            const radio = conteneurCreneaux.querySelector('input[value="' + heureInitiale + '"]');
            if (radio) radio.checked = true;
          }
        }
      }
    } else if (idCoiffeurInitial) {
      const coiffeur = trouverCoiffeur(idCoiffeurInitial);

      if (coiffeur) {
        Array.from(champPrestation.options).forEach(function (option) {
          if (option.value && !coiffeur.prestations.includes(Number(option.value))) {
            option.remove();
          }
        });
      }
    }

    actualiserResume();
  </script>
</body>
</html>
