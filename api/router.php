<?php

$metoda = $_SERVER['REQUEST_METHOD'];

// VIŠESTRANIČNE VEB RUTE (Klasičan prikaz stranica)
if ($url === '' || $url === 'prijava') {
    $k = new \Controllers\KorisnikController();
    if ($metoda === 'GET') $k->prikaziLogin();
    if ($metoda === 'POST') $k->procesuirajLogin();
} elseif ($url === 'odjava') {
    $k = new \Controllers\KorisnikController();
    $k->odjava();
} elseif ($url === 'prijave/lista') {
    $p = new \Controllers\PrijavaController();
    $p->prikaziSve();
} elseif ($url === 'prijave/unos') {
    $p = new \Controllers\PrijavaController();
    $p->prikaziUnos();
} elseif ($url === 'prijave/stampa') {
    $p = new \Controllers\PrijavaController();
    $p->stampaSpisak();
} elseif (preg_match('/^prijave\/stampa\/([0-9]+)$/', $url, $poklapanja)) {
    $p = new \Controllers\PrijavaController();
    $p->parametarskaStampa($poklapanja[1]);
} 
// REST API RUTE (Asinhroni servisi za JSON podatke)
elseif ($url === 'api/izlozbe') {
    $i = new \Controllers\IzlozbaController();
    $i->apiSve();
} elseif ($url === 'api/prijave') {
    require_once __DIR__ . '/prijava.php';
} elseif (preg_match('/^api\/prijave\/([0-9]+)$/', $url, $poklapanja)) {
    $idZapis = $poklapanja[1];
    require_once __DIR__ . '/prijava.php';
} else {
    header("HTTP/1.0 404 Not Found");
    echo "<h1 style='font-family:Arial; text-align:center; margin-top:50px;'>404 - Страница није пронађена</h1>";
}