<?php $p = $produit ?? []; ?>
<h2><?= htmlspecialchars($titre) ?></h2>

<form method="post" action="<?= htmlspecialchars($action) ?>" enctype="multipart/form-data">
    <div class="form-group">
        <label for="nom">Nom</label>
        <input type="text" class="form-control" id="nom" name="nom"
               value="<?= htmlspecialchars($p['nom'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="prix">Prix</label>
        <input type="text" class="form-control" id="prix" name="prix"
               value="<?= htmlspecialchars($p['prix'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($p['description'] ?? '') ?></textarea>
    </div>

    <div class="form-group">
        <label for="note">Note (1 à 5)</label>
        <select class="form-control" id="note" name="note">
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <option value="<?= $i ?>" <?= ((int) ($p['note'] ?? 5) === $i) ? 'selected' : '' ?>><?= $i ?></option>
            <?php endfor; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="categorie_id">Catégorie</label>
        <select class="form-control" id="categorie_id" name="categorie_id">
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= ((int) ($p['categorie_id'] ?? 0) === (int) $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="photo">Photo</label>
        <input type="file" class="form-control-file" id="photo" name="photo" accept="image/*">
    </div>

    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="/admin/produits" class="btn btn-secondary">Annuler</a>
</form>