<?php
namespace Controllers;

use Models\Korisnik;

class KorisnikController {
    
    public function prikaziLogin() {
        require_once __DIR__ . '/../views/korisnik/prijava.php';
    }

    public function prikaziRegistraciju() {
        require_once __DIR__ . '/../views/korisnik/registracija.php';
    }

    public function procesuirajLogin() {
        if (session_status() == PHP_SESSION_NONE) session_start();
        
        $korisnickoIme = $_POST['korisnickoIme'] ?? '';
        $lozinka = $_POST['lozinka'] ?? '';

        // СЕРВЕРСКА ВАЛИДАЦИЈА
        if (empty($korisnickoIme) || empty($lozinka)) {
            $_SESSION['greska'] = "Сва поља су обавезна за пријаву!";
            header("Location: ./prijava");
            exit;
        }

        $model = new Korisnik();
        $korisnik = $model->pronadjiPoKorisnickomImenu($korisnickoIme);

        // Koristimo trim() da uklonimo nevidljive razmake ako su slučajno ubačeni
        if ($korisnik && trim($korisnik['lozinka']) === trim($lozinka)) {
            $_SESSION['korisnik'] = $korisnik['korisnickoIme'];
            header("Location: ./prijave/lista");
            exit;
        } else {
            $_SESSION['greska'] = "Неисправно корисничко име или лозинка!";
            header("Location: ./prijava");
        }
        exit;
    }

    public function odjava() {
        if (session_status() == PHP_SESSION_NONE) session_start();
        session_destroy();
        header("Location: ./prijava");
        exit;
    }
}