<?php

class BaseService{
        public string $nom;
        public string $description;

        public function __construct($nom="",$description="")
        {
            $this->nom=$nom;
            $this->description=$description;
        }
        public function valide(){
            if(strlen($this->nom) < 3 || strlen($this->description) < 3){
                throw new Exception("must be superior then 3 letters");
            }
        }
}