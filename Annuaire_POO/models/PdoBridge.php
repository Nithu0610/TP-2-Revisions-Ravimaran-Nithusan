<?php

class PdoBridge
{
    private static string $serveur = 'mysql:host=localhost';
    private static string $bdd = 'dbname=d5_mvc_tp2';
    private static string $user = 'root';
    private static string $mdp = '';
    private static $monPdoBridge = null;
    /**
     * @var PD
     */
    private static PDO $monPdo;

    
    private function __construct()
    {
        PdoBridge::$monPdo = new PDO(PdoBridge::$serveur . ';' . PdoBridge::$bdd, PdoBridge::$user, PdoBridge::$mdp);
        PdoBridge::$monPdo->query("SET CHARACTER SET utf8");
    }

    public function _destruct()
    {
        PdoBridge::$monPdo = null;
    }

    /**

     * @return l'unique 
     */
    public static function getPdoBridge()
    {
        if (PdoBridge::$monPdoBridge == null) {
            PdoBridge::$monPdoBridge = new PdoBridge();
        }
        return PdoBridge::$monPdoBridge;
    }

    public function getLesMembres()
    {
        
        $sql = 'SELECT id,nom,prenom FROM membres';
        $lesLignes = PdoBridge::$monPdo->query($sql);
        return $lesLignes->fetchALL(PDO::FETCH_ASSOC);
    }
    public  function getUnMembre($id){
        $sql = "SELECT id,nom,prenom FROM membres WHERE id=$id";
        $lesLignes = PdoBridge::$monPdo->query($sql);
        return $lesLignes->fetchALL(PDO::FETCH_ASSOC);
    }

    public function getMaxId()
    {
        
        $req = "SELECT max(id) AS maxi FROM membres";
        $res = PdoBridge::$monPdo->query($req);
        $uneLignes = $res->fetch();
        return 1 + intval($uneLignes["maxi"]);
    }

    public function updateMembre($id,$nom, $prenom){
        $sql="UPDATE membres SET nom='$nom', prenom='$prenom' WHERE id=$id";
        $req = PdoBridge::$monPdo->exec($sql);
    }
    public function insertMembre($nom, $prenom)
{
    $id = $this->getMaxId();
    $sql = "INSERT INTO membres (id, nom, prenom) VALUES ($id, '$nom', '$prenom')";
    return PdoBridge::$monPdo->exec($sql);
}

public function deleteMembre($id)
{
    $sql = "DELETE FROM membres WHERE id=$id";
    return PdoBridge::$monPdo->exec($sql);
}

}
