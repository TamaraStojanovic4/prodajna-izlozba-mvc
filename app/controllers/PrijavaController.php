<?php
namespace Controllers;

use Models\Prijava;
use Models\ProdajnaIzlozba;

class PrijavaController {

    // Presretanje neautorizovanih pristupa
    private function proveriAutentifikaciju() {
        if (session_status() == PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['korisnik'])) {
            header("Location: ./prijava");
            exit;
        }
    }

    public function prikaziSve() {
        $this->proveriAutentifikaciju();
        $model = new Prijava();
        $filter = $_GET['filter'] ?? '';
        $prijave = $model->ucitajSveFiltrirano($filter);
        require_once __DIR__ . '/../views/prijava/lista.php';
    }

    public function prikaziUnos() {
        $this->proveriAutentifikaciju();
        $izlozbaModel = new ProdajnaIzlozba();
        $izlozbe = $izlozbaModel->ucitajSve();
        require_once __DIR__ . '/../views/prijava/prijavaMasterDetail.php';
    }

    public function stampaSpisak() {
        $this->proveriAutentifikaciju();
        $model = new Prijava();
        $filter = $_GET['filter'] ?? '';
        $prijave = $model->ucitajSveFiltrirano($filter);
        require_once __DIR__ . '/../views/prijava/stampaSve.php';
    }

    public function parametarskaStampa($id) {
        $this->proveriAutentifikaciju();
        $model = new Prijava();
        $prijava = $model->ucitajJednuSaProizvodima($id);
        require_once __DIR__ . '/../views/prijava/parametarskaStampa.php';
    }

    //            REST API METODE 

    // REST POST: Kreiranje kompletnog Master-Detail dokumenta
    public function apiKreiraj() {
        header("Content-Type: application/json; charset=UTF-8");
        $podaci = json_decode(file_get_contents("php://input"), true);

        // 1. СЕРВЕРСКА ВАЛИДАЦИЈА
        if (empty($podaci['izlozbaId']) || empty($podaci['nazivFirme']) || empty($podaci['pib'])) {
            http_response_code(400);
            echo json_encode(["poruka" => "Серверска грешка: Поља Изложба, Назив фирме и ПИБ су обавезна!"]);
            return;
        }
        if (strlen($podaci['pib']) !== 9 || !is_numeric($podaci['pib'])) {
            http_response_code(400);
            echo json_encode(["poruka" => "Серверска грешка: ПИБ мора садржати тачно 9 цифара!"]);
            return;
        }
        if (empty($podaci['proizvodi']) || count($podaci['proizvodi']) == 0) {
            http_response_code(400);
            echo json_encode(["poruka" => "Серверска грешка: Документ мора садржати бар један производ у детаљима!"]);
            return;
        }

        // 2. ПРОВЕРА ПОСЛОВНОГ ПРАВИЛА ИЗ XML-а
        $izlozbaModel = new ProdajnaIzlozba();
        if ($izlozbaModel->proveriKapacitetPrekoXml($podaci['izlozbaId']) === "NE") {
            http_response_code(422); // Unprocessable Entity
            echo json_encode(["poruka" => "Пословно правило: Нема слободних места за нове фирме на овој локацији изложбе!"]);
            return;
        }

        // 3. ПРИПРЕМА И ПУЊЕЊЕ МОДЕЛА ЗА ТРАНСАКЦИЈУ
        $prijava = new Prijava();
        $prijava->izlozbaId = $podaci['izlozbaId'];
        $prijava->nazivFirme = $podaci['nazivFirme'];
        $prijava->pib = $podaci['pib'];
        $prijava->adresa = $podaci['adresa'];
        $prijava->grad = $podaci['grad'];
        $prijava->telefon = $podaci['telefon'];
        $prijava->email = $podaci['email'];
        $prijava->prezimeKoordinatora = $podaci['prezimeKoordinatora'];
        $prijava->imeKoordinatora = $podaci['imeKoordinatora'];
        $prijava->proizvodi = $podaci['proizvodi']; // Kompozicija stavki

        // 4. ИЗВРШАВАЊЕ
        if ($prijava->sacuvaj()) {
            http_response_code(201); // Created
            echo json_encode(["poruka" => "Успех! Пријава и сви њени производи су сачувани кроз базу помоћу трансакције."]);
        } else {
            http_response_code(500);
            echo json_encode(["poruka" => "Критична грешка при упису у базу података."]);
        }
    }

    // REST PUT: Izmena osnovnih podataka dokumenta iz tabele
    public function apiIzmeni($id) {
        header("Content-Type: application/json; charset=UTF-8");
        $podaci = json_decode(file_get_contents("php://input"), true);

        if (empty($podaci['nazivFirme'])) {
            http_response_code(400);
            echo json_encode(["poruka" => "Назив фирме не може бити празан!"]);
            return;
        }

        $prijava = new Prijava();
        $prijava->prijavaId = $id;
        $prijava->nazivFirme = $podaci['nazivFirme'];
        $prijava->grad = $podaci['grad'];
        $prijava->telefon = $podaci['telefon'];
        $prijava->email = $podaci['email'];

        if ($prijava->izmeni()) {
            echo json_encode(["poruka" => "Пријава успешно ажурирана путем REST сервиса."]);
        } else {
            http_response_code(500);
            echo json_encode(["poruka" => "Грешка приликом измене сесије."]);
        }
    }

    // REST DELETE: Asinhrono kaskadno brisanje dokumenta
    public function apiObrisi($id) {
        header("Content-Type: application/json; charset=UTF-8");
        
        $prijava = new Prijava();
        if ($prijava->obrisi($id)) {
            echo json_encode(["poruka" => "Документ пријаве бр. $id и припадајући производи су успешно обрисани."]);
        } else {
            http_response_code(500);
            echo json_encode(["poruka" => "Грешка приликом брисања са сервера."]);
        }
    }
}