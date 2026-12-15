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