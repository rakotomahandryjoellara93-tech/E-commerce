<?php
// app/models/categorie.php

function liste_categories()
{
    $stmt = Flight::db()->query('SELECT id, nom FROM categorie ORDER BY id');
    return $stmt->fetchAll();
}

function trouver_categorie($id)
{
    $stmt = Flight::db()->prepare('SELECT id, nom FROM categorie WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}