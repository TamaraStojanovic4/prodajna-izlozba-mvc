<?php
// api/prijava.php

// 1. Isključujemo prikazivanje sirovih grešaka koje mogu narušiti JSON format odgovora
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');

$metoda = $_SERVER['REQUEST_METHOD'];

if ($metoda === 'POST') {
    // Čitanje sirovih JSON podataka poslatih sa klijentske strane
    $ulazniPodaci = json_decode(file_get_contents('php://input'), true);

    if (!$ulazniPodaci) {
        echo json_encode(['status' => 'greska', 'poruka' => 'Нису послати валидни подаци!']);
        exit;
    }

    try {
        // Direktno povezivanje sa bazom podataka radi izolacije transakcije
        $host = 'localhost'; 
        $baza = 'izlozba'; 
        $korisnik = 'root'; 
        $sifra = '';
        
        $db = new PDO("mysql:host=$host;dbname=$baza;charset=utf8mb4", $korisnik, $sifra);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Započinjanje bazične transakcije
        $db->beginTransaction();

        $izlozbaId = (int)$ulazniPodaci['izlozbaId'];
        
        // Uzimamo mesto održavanja izložbe da bismo znali koji XML fajl da tražimo
        $stmtIzlozba = $db->prepare("SELECT mesto FROM prodajnaIzlozba WHERE izlozbaId = ?");
        $stmtIzlozba->execute([$izlozbaId]);
        $izlozba = $stmtIzlozba->fetch(PDO::FETCH_ASSOC);
        $mesto = $izlozba['mesto'] ?? 'Beograd';

        // Provera poslovnog pravila preko XML fajlova
        $putanjaXml = __DIR__ . '/../config/' . $mesto . '.xml';
        $maxBrojFirmi = 10; // Podrazumevana vrednost ako fajl ne postoji
        
        if (file_exists($putanjaXml)) {
            $xml = simplexml_load_file($putanjaXml);
            $maxBrojFirmi = (int)$xml->MaxBrojFirmi;
        }

        // Brojanje trenutnih prijava za selektovanu izložbu
        $stmtBroj = $db->prepare("SELECT COUNT(*) FROM prijava WHERE izlozbaId = ?");
        $stmtBroj->execute([$izlozbaId]);
        $trenutnoFirmi = (int)$stmtBroj->fetchColumn();

        if ($trenutnoFirmi >= $maxBrojFirmi) {
            $db->rollBack();
            echo json_encode(['status' => 'greska', 'poruka' => 'Пословно правило: Нема слободних места за нове фирме на овој локацији изложбе!']);
            exit;
        }

        // 2. UPIS U MASTER TABELU (prijava)
        $stmtMaster = $db->prepare("INSERT INTO prijava (izlozbaId, nazivFirme, pib, adresa, grad, telefon, email, imeKoordinatora, prezimeKoordinatora) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmtMaster->execute([
            $izlozbaId,
            $ulazniPodaci['nazivFirme'],
            $ulazniPodaci['pib'],
            $ulazniPodaci['adresa'],
            $ulazniPodaci['grad'],
            $ulazniPodaci['telefon'],
            $ulazniPodaci['email'],
            $ulazniPodaci['imeKoordinatora'],
            $ulazniPodaci['prezimeKoordinatora']
        ]);

        // Dobijanje ID-ja generisane prijave za povezivanje sa detail delom
        $noviPrijavaId = $db->lastInsertId();

        // 3. UPIS U DETAIL TABELU (proizvod) - koristi se 'stavke' iz JSON-a
        if (isset($ulazniPodaci['stavke']) && is_array($ulazniPodaci['stavke'])) {
            $stmtDetail = $db->prepare("INSERT INTO proizvod (prijavaId, nazivProizvoda, kategorija, cena, kolicina, opis) VALUES (?, ?, ?, ?, ?, ?)");
            foreach ($ulazniPodaci['stavke'] as $stavka) {
                $stmtDetail->execute([
                    $noviPrijavaId,
                    $stavka['nazivProizvoda'],
                    $stavka['kategorija'],
                    floatval($stavka['cena']),
                    intval($stavka['kolicina']),
                    $stavka['opis']
                ]);
            }
        }

        // Sve operacije su uspešno izvršene, potvrđujemo transakciju
        $db->commit();
        
        echo json_encode(['status' => 'uspeh', 'poruka' => 'Документ је успешно сачуван у бази кроз трансакciju!']);
        exit;

    } catch (Exception $e) {
        if (isset($db) && $db->inTransaction()) {
            $db->rollBack();
        }
        echo json_encode(['status' => 'greska', 'poruka' => 'Грешка на серверу: ' . $e->getMessage()]);
        exit;
    }
} else {
    echo json_encode(['status' => 'greska', 'poruka' => 'Метода није подржана.']);
    exit;
}