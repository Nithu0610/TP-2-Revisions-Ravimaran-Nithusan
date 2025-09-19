<?php

class Gerer
{
    private $pdo;
    public function __construct()
    {
        $this->pdo=PdoBridge::getPdoBridge();
    }
    public function accueil():void
    {
        $message="Ce site permet d'enregistrer les participants à une épreuve.";
        include("views/v_accueil.php");
    }
    public function lister()
    {
        $les_membres=$this->pdo->getLesMembres();
        require 'views/v_listemembres.php';
    }
    public function choisir():void
    {
        $les_membres = $this->pdo->getLesMembres();
        require 'views/v_choisirmembre.php';
    }
   
    public function modifier(): void
{
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nom"]) && isset($_POST["prenom"])) {
        
        $id = $_POST["id"];
        $nom = $_POST["nom"];
        $prenom = $_POST["prenom"];

        $this->pdo->updateMembre($id, $nom, $prenom);

        
        $this->lister();
    } else {
        
        $id = $_REQUEST["id"];
        $unMembre = $this->pdo->getUnMembre($id);
        $unMembre = $unMembre[0];
        require "views/v_saisiemembre.php";
    }
}

    public function error():void
    {
        $_SESSION["message_erreur"] = "Site en construction";
        include("views/404.php");
    }

    public function ajouter():void
{
    // si formulaire soumis
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nom = $_POST["nom"];
        $prenom = $_POST["prenom"];
        $this->pdo->insertMembre($nom, $prenom);
        // après ajout, on revient à la liste
        $this->lister();
    } else {
        require "views/v_ajoutermembre.php"; // formulaire
    }
}

public function supprimer():void
{
    if (isset($_GET["id"])) {
        $id = $_GET["id"];
        $this->pdo->deleteMembre($id);
    }
    $this->lister();
}

}
