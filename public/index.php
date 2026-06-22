<?php
// public/index.php

if (session_status() == PHP_SESSION_NONE) session_start();

// Automatsko učitavanje klasa koristeći apsolutne putanje
spl_autoload_register(function ($klasa) {
    $klasa = ltrim($klasa, '\\');
    $delovi = explode('\\', $klasa);
    $nazivKlase = end($delovi);
    
    // Provera da li je u pitanju Controller ili Model
    $folder = (strpos($klasa, 'Controllers') !== false) ? 'controllers' : 'models';
    
    $putanja = __DIR__ . '/../app/' . $folder . '/' . $nazivKlase . '.php';
    
    if (file_exists($putanja)) {
        require_once $putanja;
    }
});

// Izdvajanje URL-a iz zahteva
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';

// Učitavanje rutera
require_once __DIR__ . '/../api/router.php';