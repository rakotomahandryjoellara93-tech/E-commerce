<?php
// app/models/categorie.php

function liste_categories()
{
    $stmt = Flight::db()->query('SELECT id, nom FROM categorie ORDER BY id');
    return $stmt->fetchAll();
}