<?php

require_once __DIR__ . "/../dao/GroupeMusculaireDAO.php";
require_once __DIR__ . "/BaseService.php";
class Services  extends BaseService{
    public GestionGroupeMusculaireDAO $gestion;

    public function __construct()
    {
        $this->gestion = new GestionGroupeMusculaireDAO();
    }

    public function listerGroupeMusculaire(){
        $groupes = $this->gestion->afficherTous();
        $data =[];
        foreach($groupes as $groupe){
            $data[]=[
                "id"=>$groupe->getId(),
                "nom"=>$groupe->getNom(),
                "description"=>$groupe->getDescription()
            ];
        }
        return $data;
    }

    public function ajouterGroupeMusculaire(){
        $input= json_decode(file_get_contents("php://input"),true);
        try{
            $this->gestion->ajouter($input["nom"],$input["description"]);
            return ["message"=>"ajouter succes","success"=>true];
        }catch(Exception $e){
            return ["message"=>$e->getMessage(),"success"=>false];
        }
    }
}