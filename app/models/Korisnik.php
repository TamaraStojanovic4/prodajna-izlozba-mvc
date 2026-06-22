<?php
namespace Models;

require_once __DIR__ . '/../../config/Konekcija.php';

class Korisnik extends \Konekcija {
    public $korisnikId;
    public $korisnickoIme;
    public $lozinka;

    // Pronalaženje korisnika radi autentifikacije
    public function pronadjiPoKorisnickomImenu($korisnickoIme) {
        $sql = "SELECT * FROM korisnik WHERE korisnickoIme = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$korisnickoIme]);
        return $stmt->fetch();
    }

    // Registracija novog operatera
    public function registruj($korisnickoIme, $lozinka) {
        $sql = "INSERT INTO korisnik (korisnickoIme, lozinka) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$korisnickoIme, $lozinka]);
    }
}