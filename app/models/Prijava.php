<?php
namespace Models;

require_once __DIR__ . '/../../config/Konekcija.php';

class Prijava extends \Konekcija {
    public $prijavaId;
    public $izlozbaId;
    public $nazivFirme;
    public $pib;
    public $adresa;
    public $grad;
    public $telefon;
    public $email;
    public $prezimeKoordinatora;
    public $imeKoordinatora;

    // КОМПОЗИЦИЈА: Листа делова (производа) унутар једне целине (пријаве)
    public $proizvodi = [];

    // Коришћење ПОГЛЕДА (VIEW) из базе за табеларни приказ са филтером
    public function ucitajSveFiltrirano($filterFirma = '') {
        if (!empty($filterFirma)) {
            $sql = "SELECT * FROM vwPrijave WHERE nazivFirme LIKE ? ORDER BY prijavaId DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(["%$filterFirma%"]);
            return $stmt->fetchAll();
        }
        $sql = "SELECT * FROM vwPrijave ORDER BY prijavaId DESC";
        return $this->db->query($sql)->fetchAll();
    }

    // Učitavanje kompletnog Master-Detail dokumenta za parametarsku štampu
    public function ucitajJednuSaProizvodima($id) {
        $sql = "SELECT p.*, i.nazivIzlozbe, i.mesto, i.organizator, i.datumIzlozbe 
                FROM prijava p 
                INNER JOIN prodajnaIzlozba i ON p.izlozbaId = i.izlozbaId 
                WHERE p.prijavaId = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $prijava = $stmt->fetch();

        if ($prijava) {
            // Učitavanje detalja (proizvoda) za taj ID dokumenta
            $sqlP = "SELECT * FROM proizvod WHERE prijavaId = ?";
            $stmtP = $this->db->prepare($sqlP);
            $stmtP->execute([$id]);
            $prijava['proizvodi'] = $stmtP->fetchAll();
        }
        return $prijava;
    }

    // МАСТЕР-ДЕТАИЛ УНОС УЗ ПРИМЕНУ ТРАНСАКЦИЈА (Све или ништа)
    public function sacuvaj() {
        try {
            // 1. Pokretanje transakcije preko nasleđene bazne metode
            $this->zapocniTransakciju();

            // 2. Upis u Master tabelu (Prijava)
            $sqlM = "INSERT INTO prijava (izlozbaId, nazivFirme, pib, adresa, grad, telefon, email, prezimeKoordinatora, imeKoordinatora) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmtM = $this->db->prepare($sqlM);
            $stmtM->execute([
                $this->izlozbaId, $this->nazivFirme, $this->pib, $this->adresa,
                $this->grad, $this->telefon, $this->email, $this->prezimeKoordinatora, $this->imeKoordinatora
            ]);

            // Uzimanje generisanog ID-ja ključa za stavke
            $generisaniId = $this->db->lastInsertId();

            // 3. Upis u Detail tabelu (Proizvodi) kroz petlju
            $sqlD = "INSERT INTO proizvod (prijavaId, nazivProizvoda, kategorija, cena, kolicina, opis) VALUES (?, ?, ?, ?, ?, ?)";
            $stmtD = $this->db->prepare($sqlD);

            foreach ($this->proizvodi as $p) {
                $stmtD->execute([
                    $generisaniId,
                    $p['nazivProizvoda'],
                    $p['kategorija'],
                    $p['cena'],
                    $p['kolicina'],
                    $p['opis']
                ]);
            }

            // Ako je sve prošlo bez greške, potvrdi transakciju u bazi
            $this->potvrdiTransakciju();
            return true;
        } catch (\Exception $e) {
            // U slučaju bilo kakve greške, poništi sve izmene (Rollback)
            $this->ponistiTransakciju();
            return false;
        }
    }

    // REST API Ažuriranje izmene podataka
    public function izmeni() {
        $sql = "UPDATE prijava SET nazivFirme = ?, grad = ?, telefon = ?, email = ? WHERE prijavaId = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$this->nazivFirme, $this->grad, $this->telefon, $this->email, $this->prijavaId]);
    }

    // REST API Brisanje (Kaskadno preko baze briše i proizvode)
    public function obrisi($id) {
        $sql = "DELETE FROM prijava WHERE prijavaId = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}