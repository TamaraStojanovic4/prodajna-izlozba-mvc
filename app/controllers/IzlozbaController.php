<?php
namespace Controllers;

use Models\ProdajnaIzlozba;

class IzlozbaController {
    // Vraća spisak svih izložbi u JSON formatu za potrebe frontenda
    public function apiSve() {
        header("Content-Type: application/json; charset=UTF-8");
        $model = new ProdajnaIzlozba();
        echo json_encode($model->ucitajSve());
    }
}