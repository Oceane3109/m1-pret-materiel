<h2>Nouveau prêt</h2>

<?php if ($erreurs !== []): ?>
  <div class="alert alert-danger">
    <p class="mb-1"><strong>Le formulaire contient des erreurs :</strong></p>
    <ul class="mb-0">
      <?php foreach ($erreurs as $erreur): ?>
        <li><?= e($erreur) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form action="<?= e(url('/prets/nouveau')) ?>" method="post">
  <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
  <input class="form-control" type="text" id="emprunteur" name="emprunteur" value="<?= e($valeurs['emprunteur']) ?>">

  <label class="form-label" for="email">E-mail</label>
  <input class="form-control" type="email" id="email" name="email" value="<?= e($valeurs['email']) ?>">

  <label class="form-label" for="equipement">Équipement</label>
  <select class="form-select" id="equipement" name="equipement">
    <option value="">— Choisir un équipement —</option>
    <?php foreach ($equipements as $eq): ?>
      <option value="<?= (int) $eq['id'] ?>" <?= (int) $valeurs['equipement'] === (int) $eq['id'] ? 'selected' : '' ?>>
        <?= e($eq['reference'] . ' — ' . $eq['designation']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <div class="row">
    <div class="col-md-6">
      <label class="form-label" for="date_sortie">Date de sortie</label>
      <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($valeurs['date_sortie']) ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label" for="date_retour">Retour prévu</label>
      <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($valeurs['date_retour']) ?>">
    </div>
  </div>

  <label class="form-label" for="remarques">Remarques</label>
  <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>

  <button type="submit" class="btn btn-primary mt-3">Enregistrer le prêt</button>
</form>
