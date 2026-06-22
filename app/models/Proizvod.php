<?php
namespace Models;

require_once __DIR__ . '/../../config/Konekcija.php';

class Proizvod extends \Konekcija {
    public $proizvodId;
    public $prijavaId; // Veza ka Master tabeli
    public $nazivProizvoda;
    public $kategorija;
    public $cena;
    public $kolicina;
    public $opis;
}