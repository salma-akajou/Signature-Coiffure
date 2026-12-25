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

require_once __DIR__ . '/../../controleurs/admin/ModifierRendezVousControleur.php';

$controleur = new ModifierRendezVousControleur();
$donnees = $controleur->afficher();
$rdv = $donnees['rendezVous'];

$pageActuelle = 'rendez-vous';
$titrePage = 'Rendez-vous';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Modifier un rendez-vous — Signature Coiffure</title>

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
        <h1>Modifier un rendez-vous</h1>
        <p>Mettez à jour les informations de ce rendez-vous.</p>
      </div>
    </div>

    <a href="rendez-vous.php" class="sc-admin-book-back">
      <i class="bi bi-arrow-left" aria-hidden="true"></i>
      Retour aux rendez-vous
    </a>

    <?php if ($rdv === null): ?>

      <p class="sc-admin-book-help">Ce rendez-vous n'est pas modifiable : il est introuvable, terminé ou annulé.</p>

    <?php else: ?>

      <?php if (!empty($donnees['erreurs'])): ?>
        <p class="sc-admin-book-feedback" role="status"><?= htmlspecialchars($donnees['erreurs'][0]) ?></p>
      <?php endif; ?>

      <form id="form-rendez-vous" method="post" action="modifier-rendez-vous.php?id=<?= $rdv['id'] ?>">
        <div class="row g-4 align-items-start">

          <!-- FORMULAIRE -->
          <div class="col-xl-8">
            <div class="sc-admin-book-card">

              <!-- CLIENTE -->
              <section class="sc-admin-book-section">
                <div class="sc-admin-book-section-heading">
                  <h2><span>1</span> La cliente</h2>
                </div>

                <label for="cliente" class="visually-hidden">Choisissez une cliente</label>

                <select id="cliente" name="id_utilisateur" class="form-select sc-admin-book-input" required>
                  <option value="">Choisissez une cliente</option>
                  <?php foreach ($donnees['clients'] as $client): ?>
                    <option value="<?= $client['id'] ?>" data-telephone="<?= htmlspecialchars($client['telephone']) ?>" <?= (int) $client['id'] === (int) $rdv['client_id'] ? 'selected' : '' ?>>
                      <?= htmlspecialchars($client['prenom'] . ' ' . $client['nom']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </section>

              <!-- PRESTATION -->
              <section class="sc-admin-book-section">
                <div class="sc-admin-book-section-heading">
                  <h2><span>2</span> La prestation</h2>
                </div>

                <label for="prestation" class="visually-hidden">Choisissez une prestation</label>

                <select id="prestation" name="id_prestation" class="form-select sc-admin-book-input" required>
                  <option value="">Choisissez une prestation</option>
                </select>
              </section>

              <!-- PROFESSIONNELLE -->
              <section class="sc-admin-book-section">
                <div class="sc-admin-book-section-heading">
                  <h2><span>3</span> La professionnelle</h2>
                </div>

                <label for="professionnelle" class="visually-hidden">Choisissez une professionnelle</label>

                <select id="professionnelle" name="id_professionnel" class="form-select sc-admin-book-input" required>
                  <option value="">Choisissez d'abord une prestation</option>
                </select>
              </section>

              <!-- DATE ET HEURE -->
              <section class="sc-admin-book-section">
                <div class="sc-admin-book-section-heading">
                  <h2><span>4</span> La date et l'heure</h2>
                </div>

                <div class="sc-admin-book-date-wrap">
                  <label for="date-rdv" class="sc-admin-book-label">Date</label>
                  <input type="date" id="date-rdv" name="date_rendez_vous" class="form-control sc-admin-book-input" required>
                </div>

                <fieldset class="sc-admin-book-fieldset">
                  <legend class="sc-admin-book-label">Créneaux disponibles</legend>

                  <div id="message-creneaux" class="sc-admin-book-empty" hidden>
                    <i class="bi bi-clock" aria-hidden="true"></i>
                    <span>Les horaires disponibles s'afficheront après vos choix.</span>
                  </div>

                  <div id="liste-creneaux" class="sc-admin-book-slots"></div>
                </fieldset>

                <p class="sc-admin-book-help">Du lundi au samedi, de 10 h à 21 h. Rendez-vous d'une heure.</p>
              </section>

            </div>
          </div>

          <!-- RÉCAPITULATIF -->
          <div class="col-xl-4">
            <aside class="sc-admin-book-summary">
              <h2>Récapitulatif</h2>

              <dl class="sc-admin-book-summary-list">
                <div><dt>Cliente</dt><dd id="resume-cliente">—</dd></div>
                <div><dt>Téléphone</dt><dd id="resume-telephone">—</dd></div>
                <div><dt>Prestation</dt><dd id="resume-prestation">—</dd></div>
                <div><dt>Professionnelle</dt><dd id="resume-professionnelle">—</dd></div>
                <div><dt>Date</dt><dd id="resume-date">—</dd></div>
                <div><dt>Horaire</dt><dd id="resume-heure">—</dd></div>
              </dl>

              <div class="sc-admin-book-total">
                <span>Total</span>
                <strong id="resume-prix">—</strong>
              </div>

              <label for="statut" class="sc-admin-book-label">Statut du rendez-vous</label>

              <select id="statut" name="statut" class="form-select sc-admin-book-input mb-4" required>
                <option value="CONFIRME" <?= $rdv['statut'] === 'CONFIRME' ? 'selected' : '' ?>>Confirmé</option>
                <option value="TERMINE" <?= $rdv['statut'] === 'TERMINE' ? 'selected' : '' ?>>Terminé</option>
                <option value="ANNULE" <?= $rdv['statut'] === 'ANNULE' ? 'selected' : '' ?>>Annulé</option>
              </select>

              <button type="submit" name="confirmer" value="1" id="enregistrer-rdv" class="sc-admin-book-submit">
                Enregistrer les modifications
              </button>
            </aside>
          </div>

        </div>
      </form>

    <?php endif; ?>

  <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <?php if ($rdv !== null): ?>
  <script>
    // Données nécessaires au formulaire, fournies par PHP une seule fois :
    // tout se met à jour ensuite directement dans la page, sans la recharger.
    const prestations = <?= json_encode(array_map(function ($p) {
        return ['id' => (int) $p['id'], 'nom' => $p['nom'], 'prix' => (float) $p['prix']];
    }, $donnees['prestations'])) ?>;

    const professionnelles = <?= json_encode(array_map(function ($c) {
        return ['id' => (int) $c['id'], 'nom' => $c['prenom'] . ' ' . $c['nom'], 'prestations' => $c['prestations']];
    }, $donnees['coiffeurs'])) ?>;

    const creneauxPossibles = <?= json_encode($donnees['creneauxPossibles']) ?>;

    const creneauxReserves = <?= json_encode(array_map(function ($r) {
        return ['professionnelle' => (int) $r['coiffeur_id'], 'date' => $r['date_rendez_vous'], 'heure' => substr($r['heure_debut'], 0, 5)];
    }, $donnees['creneauxReserves'])) ?>;

    // Créneau d'origine de ce rendez-vous : il reste sélectionnable
    // même s'il apparaît "pris" (il est pris par ce rendez-vous même).
    const origine = {
        prestation: <?= (int) $rdv['prestation_id'] ?>,
        professionnelle: <?= (int) $rdv['coiffeur_id'] ?>,
        date: <?= json_encode($rdv['date_rendez_vous']) ?>,
        heure: <?= json_encode(substr($rdv['heure_debut'], 0, 5)) ?>
    };

    const cliente = document.getElementById('cliente');
    const prestation = document.getElementById('prestation');
    const professionnelle = document.getElementById('professionnelle');
    const dateRdv = document.getElementById('date-rdv');

    const listeCreneaux = document.getElementById('liste-creneaux');
    const messageCreneaux = document.getElementById('message-creneaux');
    const boutonEnregistrer = document.getElementById('enregistrer-rdv');

    const formatPrix = new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 });

    prestations.forEach(function (element) {
      prestation.add(new Option(element.nom + ' — ' + formatPrix.format(element.prix) + ' €', element.id));
    });

    function actualiserResume() {
      const clienteSelectionnee = cliente.selectedOptions[0];
      const prestationSelectionnee = prestations.find(function (element) { return element.id === Number(prestation.value); });
      const professionnelleSelectionnee = professionnelles.find(function (element) { return element.id === Number(professionnelle.value); });
      const heure = listeCreneaux.querySelector('input[name="heure_debut"]:checked');

      document.getElementById('resume-cliente').textContent = cliente.value ? clienteSelectionnee.textContent.trim() : '—';
      document.getElementById('resume-telephone').textContent = cliente.value ? clienteSelectionnee.dataset.telephone : '—';
      document.getElementById('resume-prestation').textContent = prestationSelectionnee ? prestationSelectionnee.nom : '—';
      document.getElementById('resume-professionnelle').textContent = professionnelleSelectionnee ? professionnelleSelectionnee.nom : '—';
      document.getElementById('resume-prix').textContent = prestationSelectionnee ? formatPrix.format(prestationSelectionnee.prix) + ' €' : '—';

      document.getElementById('resume-date').textContent = dateRdv.value
        ? new Date(dateRdv.value + 'T12:00:00').toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' })
        : '—';

      if (heure) {
        const debut = Number(heure.value.split(':')[0]);
        document.getElementById('resume-heure').textContent = heure.value + ' – ' + String(debut + 1).padStart(2, '0') + ':00';
      } else {
        document.getElementById('resume-heure').textContent = '—';
      }

      boutonEnregistrer.disabled = !(cliente.value && prestation.value && professionnelle.value && dateRdv.value && heure);
    }

    function actualiserProfessionnelles(conserverSelection) {
      const idPrestation = Number(prestation.value) || null;
      const professionnelleActuelle = professionnelle.value;

      professionnelle.innerHTML = '';
      professionnelle.add(new Option(idPrestation ? 'Choisissez une professionnelle' : "Choisissez d'abord une prestation", ''));

      professionnelles
        .filter(function (element) { return idPrestation && element.prestations.includes(idPrestation); })
        .forEach(function (element) { professionnelle.add(new Option(element.nom, element.id)); });

      if (conserverSelection) {
        professionnelle.value = professionnelleActuelle;
      }
    }

    function construireCreneaux() {
      listeCreneaux.replaceChildren();

      if (!dateRdv.value) {
        actualiserResume();
        return;
      }

      const jourChoisi = new Date(dateRdv.value + 'T12:00:00');

      if (jourChoisi.getDay() === 0) {
        dateRdv.setCustomValidity('Le salon est fermé le dimanche.');
        dateRdv.reportValidity();
        actualiserResume();
        return;
      }

      dateRdv.setCustomValidity('');

      const idProfessionnelle = Number(professionnelle.value);
      const date = dateRdv.value;
      const estSituationOrigine = idProfessionnelle === origine.professionnelle && date === origine.date;

      const heuresPrises = creneauxReserves
        .filter(function (r) { return r.professionnelle === idProfessionnelle && r.date === date; })
        .map(function (r) { return r.heure; });

      creneauxPossibles.forEach(function (heure) {
        const estCreneauOrigine = estSituationOrigine && heure === origine.heure;
        const indisponible = !estCreneauOrigine && heuresPrises.includes(heure);

        const label = document.createElement('label');
        label.className = 'sc-admin-book-slot';

        const radio = document.createElement('input');
        radio.type = 'radio';
        radio.name = 'heure_debut';
        radio.value = heure;
        radio.required = true;
        radio.disabled = indisponible;
        radio.checked = estCreneauOrigine;
        radio.addEventListener('change', actualiserResume);

        const texte = document.createElement('span');
        texte.textContent = heure;

        label.append(radio, texte);
        listeCreneaux.append(label);
      });

      actualiserResume();
    }

    cliente.addEventListener('change', actualiserResume);

    prestation.addEventListener('change', function () {
      actualiserProfessionnelles(false);
      construireCreneaux();
    });

    professionnelle.addEventListener('change', construireCreneaux);
    dateRdv.addEventListener('change', construireCreneaux);

    // Pré-remplissage avec les données du rendez-vous à modifier.
    cliente.value = <?= json_encode((string) $rdv['client_id']) ?>;
    prestation.value = String(origine.prestation);
    actualiserProfessionnelles(false);
    professionnelle.value = String(origine.professionnelle);
    dateRdv.value = origine.date;

    construireCreneaux();
  </script>
  <?php endif; ?>

</body>
</html>
