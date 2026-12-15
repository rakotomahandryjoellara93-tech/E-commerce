<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Produits</h2>
    <a href="/admin/produits/ajout" class="btn btn-primary">Ajouter un produit</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prix</th>
            <th>Catégorie</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($produits as $p): ?>
            <tr>
                <td><?= (int) $p['id'] ?></td>
                <td><?= htmlspecialchars($p['nom']) ?></td>
                <td>$<?= number_format($p['prix'], 2) ?></td>
                <td><?= htmlspecialchars($p['categorie']) ?></td>
                <td><a href="/admin/produits/<?= (int) $p['id'] ?>/modifier" class="btn btn-sm btn-warning">Modifier</a></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>