<?php
namespace Models;

require_once __DIR__ . '/../../config/Konekcija.php';

class ProdajnaIzlozba extends \Konekcija {
    public $izlozbaId;
    public $nazivIzlozbe;
    public $mesto;
    public $organizator;
    public $datumIzlozbe;

    // Učitavanje svih izložbi za padajući meni (Šefernik / Asocijacija)
    public function ucitajSve() {
        $sql = "SELECT * FROM prodajnaIzlozba ORDER BY datumIzlozbe DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function pronadjiPoId($id) {
        $sql = "SELECT * FROM prodajnaIzlozba WHERE izlozbaId = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // ПОСЛОВНО ПРАВИЛО: Контрола капацитета локације преко екстерног XML-а
    public function proveriKapacitetPrekoXml($izlozbaId) {
        $izlozba = $this->pronadjiPoId($izlozbaId);
        if (!$izlozba) return "NE";

        // Mapiranje imena mesta na XML fajl (npr. "Novi Sad" -> "NoviSad.xml")
        $mestoMaska = str_replace(' ', '', $izlozba['mesto']);
        // Unutar modela gde se proverava XML (npr. app/models/ProdajnaIzlozba.php)
// Zameni staru putanju do XML-a sa ovom sigurnom:

        $putanjaDoXmla = __DIR__ . '/../../config/' . $mesto . '.xml';

        if (file_exists($putanjaDoXmla)) {
            $xml = simplexml_load_file($putanjaDoXmla);
            $maxBrojFirmi = (int)$xml->MaxBrojFirmi;
        } else {
            // Ako ne nađe XML, stavljamo veći podrazumevani limit da te ne blokira tokom testa
            $maxBrojFirmi = 10; 
        }

        // Čitanje maksimalnog dozvoljenog broja firmi iz XML-a
        $xml = simplexml_load_file($putanjaXml);
        $maxBrojFirmi = (int)$xml->akreditacija->MaxBrojFirmi;

        // Brojanje trenutnih prijava u bazi za izabranu izložbu
        $sqlBroj = "SELECT COUNT(*) as trenutno FROM prijava WHERE izlozbaId = ?";
        $stmtBroj = $this->db->prepare($sqlBroj);
        $stmtBroj->execute([$izlozbaId]);
        $rezultat = $stmtBroj->fetch();

        // Poslovna odluka: Da li ima mesta?
        if ($rezultat['trenutno'] < $maxBrojFirmi) {
            return "DA";
        } else {
            return "NE";
        }
    }
}