<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= htmlspecialchars($produit['nom']) ?></h2>
                    <span>Fiche produit</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="product">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="left-images">
                    <img src="/assets/images/<?= htmlspecialchars($produit['photo']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="right-content">
                    <h4><?= htmlspecialchars($produit['nom']) ?></h4>
                    <span class="price">$<?= number_format($produit['prix'], 2) ?></span>
                    <ul class="stars">
                        <?php for ($i = 0; $i < (int) $produit['note']; $i++): ?>
                            <li><i class="fa fa-star"></i></li>
                        <?php endfor; ?>
                    </ul>
                    <span><?= nl2br(htmlspecialchars($produit['description'])) ?></span>

                    <div class="quantity-content">
                        <div class="left-content">
                            <h6>Quantité</h6>
                        </div>
                        <div class="right-content">
                            <div class="quantity buttons_added">
                                <input type="button" value="-" class="minus">
                                <input type="number" step="1" min="1" name="quantity" value="1" title="Qty" class="input-text qty text" id="quantite">
                                <input type="button" value="+" class="plus">
                            </div>
                        </div>
                    </div>

                    <div class="total">
                        <h4>Total : $<span id="total"><?= number_format($produit['prix'], 2, '.', '') ?></span></h4>
                        <div class="main-border-button"><a href="/categorie/<?= (int) $produit['categorie_id'] ?>">Retour à la catégorie</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    var prix = <?= json_encode((float) $produit['prix']) ?>;
    var champ = document.getElementById('quantite');
    var total = document.getElementById('total');

    function maj() {
        var n = parseInt(champ.value, 10);
        if (isNaN(n) || n < 1) { n = 1; }
        total.textContent = (prix * n).toFixed(2);
    }

    // quantity.js modifie la valeur au clic sur + et - ; on relit juste après
    document.querySelectorAll('.minus, .plus').forEach(function (b) {
        b.addEventListener('click', function () { setTimeout(maj, 0); });
    });
    champ.addEventListener('input', maj);
})();
</script>