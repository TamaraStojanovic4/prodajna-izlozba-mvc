<?php

require_once "../config/Konekcija.php";

class PrijavaController
{
    public function prikaziSve()
    {
        $conn = Konekcija::vratiKonekciju();

        $rezultat =
        $conn->query("SELECT * FROM vwPrijave");

        require
        "../app/views/prijava/lista.php";
    }

    public function obrisi($id)
    {
        $conn = Konekcija::vratiKonekciju();

        $upit =
        $conn->prepare(
        "DELETE FROM prijava
         WHERE prijavaId=?");

        $upit->bind_param("i",$id);

        $upit->execute();

        header("Location:index.php");
    }
}