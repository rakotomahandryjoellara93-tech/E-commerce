<?php
// app/models/produit.php

function produits_par_categorie($idCategorie)
{
    $stmt = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
    $stmt->execute([$idCategorie]);
    return $stmt->fetchAll();
}

function fiche_produit($id)
{
    $stmt = Flight::db()->prepare('SELECT * FROM produit WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}
function tous_les_produits()
{
    $sql = 'SELECT p.id, p.nom, p.prix, c.nom AS categorie
            FROM produit p
            JOIN categorie c ON c.id = p.categorie_id
            ORDER BY p.id DESC';
    return Flight::db()->query($sql)->fetchAll();
}

function ajouter_produit($nom, $prix, $description, $note, $photo, $categorieId)
{
    $stmt = Flight::db()->prepare(
        'INSERT INTO produit (nom, prix, description, note, photo, categorie_id)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$nom, $prix, $description, $note, $photo, $categorieId]);
    return Flight::db()->lastInsertId();
}

// Déplace la photo envoyée vers public/uploads/ sous un nom unique.
// Retourne le nom du fichier, ou null s'il n'y a pas de fichier valide.
function enregistrer_photo($fichier)
{
    if (!$fichier || $fichier['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $ext = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
        return null;
    }
    $nom = uniqid('p_', true) . '.' . $ext;
    $dest = __DIR__ . '/../../public/uploads/' . $nom;
    return move_uploaded_file($fichier['tmp_name'], $dest) ? $nom : null;
}

// Les photos du template sont dans /assets/images, celles du backoffice dans /uploads
function photo_url($photo)
{
    if (!$photo) {
        return '/assets/images/logo.png';
    }
    if (is_file(__DIR__ . '/../../public/uploads/' . $photo)) {
        return '/uploads/' . rawurlencode($photo);
    }
    return '/assets/images/' . $photo;
}
// Si $photo est null, on garde l'ancienne photo (COALESCE).
function modifier_produit($id, $nom, $prix, $description, $note, $photo, $categorieId)
{
    $stmt = Flight::db()->prepare(
        'UPDATE produit
         SET nom = ?, prix = ?, description = ?, note = ?,
             photo = COALESCE(?, photo), categorie_id = ?
         WHERE id = ?'
    );
    $stmt->execute([$nom, $prix, $description, $note, $photo, $categorieId, $id]);
}