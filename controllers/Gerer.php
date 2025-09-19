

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
   
    public function modifier():void
    {
        $id=$_REQUEST['id'];
        $unMembre=$this->pdo->getUnMembre($id);
        $unMembre=$unMembre[0];
        require "views/v_saisiemembre.php";
    }


public function supprimer():void
{
    $les_membres = $this->pdo->getLesMembres();
    require "views/v_supprimermembre.php";
}

    public function saisir()
  {
    require 'views/v_Saisir.php';
   }

   public function ajouter() {
    
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom']; 
    require_once 'models/PdoBridge.php';
    
    $this->pdo->ajouterMembre($nom, $prenom);
    header('Location: index.php?action=lister');
    exit;
}
    public function update() {
        $id = $_POST['id'];
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $this->pdo->updateMembre($id, $nom, $prenom);
        header('Location: index.php?action=lister');
        exit;
    }

      public function delete() {
        $id = $_POST['id'];
        $this->pdo->supprimerMembre($id);
        header('Location: index.php?action=lister');
        exit;
    }

    
    public function error():void
    {
        $_SESSION["message_erreur"] = "Site en construction";
        include("views/404.php");
    }
}
