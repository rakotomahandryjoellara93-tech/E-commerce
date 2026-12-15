<?php
// public/index.php
require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';

function page($vue, $donnees = [])
{
    Flight::render('partials/header', ['categories' => liste_categories()], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Hexashop']);
}

function admin_page($vue, $donnees = [])
{
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('admin/layout', ['titre' => $donnees['titre'] ?? 'Backoffice']);
}

Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $categorie = trouver_categorie($id);
    if (!$categorie) { Flight::notFound(); return; }
    page('produits', [
        'titre'     => $categorie['nom'],
        'categorie' => $categorie,
        'produits'  => produits_par_categorie($id),
    ]);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) { Flight::notFound(); return; }
    page('fiche', [
        'titre'   => $produit['nom'],
        'produit' => $produit,
    ]);
});

// ---------- Backoffice ----------
Flight::route('GET /admin/produits', function () {
    admin_page('admin/produits_liste', [
        'titre'    => 'Produits',
        'produits' => tous_les_produits(),
    ]);
});

Flight::route('GET /admin/produits/ajout', function () {
    admin_page('admin/produit_form', [
        'titre'      => 'Ajouter un produit',
        'action'     => '/admin/produits/ajout',
        'categories' => liste_categories(),
    ]);
});

Flight::route('POST /admin/produits/ajout', function () {
    $d = Flight::request()->data;
    $photo = enregistrer_photo($_FILES['photo'] ?? null);

    ajouter_produit(
        trim((string) $d->nom),
        (float) $d->prix,
        trim((string) $d->description),
        (int) $d->note,
        $photo,
        (int) $d->categorie_id
    );

    Flight::redirect('/admin/produits');
});
Flight::route('GET /admin/produits/@id:[0-9]+/modifier', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) { Flight::notFound(); return; }

    admin_page('admin/produit_form', [
        'titre'      => 'Modifier le produit',
        'action'     => '/admin/produits/' . (int) $id . '/modifier',
        'categories' => liste_categories(),
        'produit'    => $produit,
    ]);
});

Flight::route('POST /admin/produits/@id:[0-9]+/modifier', function ($id) {
    if (!fiche_produit($id)) { Flight::notFound(); return; }

    $d = Flight::request()->data;
    $photo = enregistrer_photo($_FILES['photo'] ?? null); // null = on garde l'ancienne

    modifier_produit(
        $id,
        trim((string) $d->nom),
        (float) $d->prix,
        trim((string) $d->description),
        (int) $d->note,
        $photo,
        (int) $d->categorie_id
    );

    Flight::redirect('/admin/produits');
});
Flight::start();