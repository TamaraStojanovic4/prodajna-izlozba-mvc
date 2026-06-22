<?php
// config/Konekcija.php

abstract class Konekcija {
    protected $db;

    public function __construct() {
        // Učitavanje eksternih parametara baze iz XML fajla
        $putanjaXml = __DIR__ . '/parametri_baze.xml';
        if (!file_exists($putanjaXml)) {
            die("Грешка: Недостаје конфигурациони XML фајл за базу.");
        }
        
        $xml = simplexml_load_file($putanjaXml);
        $host = (string)$xml->host;
        $baza = (string)$xml->baza;
        $korisnik = (string)$xml->korisnik;
        $sifra = (string)$xml->sifra;

        try {
            $dsn = "mysql:host=$host;dbname=$baza;charset=utf8mb4";
            $this->db = new PDO($dsn, $korisnik, $sifra);
            // Postavljanje PDO izuzetaka za rukovanje greškama
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Грешка при повезивању са базом података: " . $e->getMessage());
        }
    }

    // МЕТОДЕ ЗА УПРАВЉАЊЕ ТРАНСАКЦИЈАМА (Опциони захтев)
    protected function zapocniTransakciju() {
        return $this->db->beginTransaction();
    }

    protected function potvrdiTransakciju() {
        return $this->db->commit();
    }

    protected function ponistiTransakciju() {
        return $this->db->rollBack();
    }
}