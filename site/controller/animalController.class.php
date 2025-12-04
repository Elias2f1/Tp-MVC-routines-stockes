<?php
require_once 'model/c_animalDAO.class.php';

class AnimalController {

    public function listerAnimauxDisponibles() {
        $animaux = AnimalDAO::listerAnimauxDisponibles();
        require 'view/v_listeAnimalDisp.php';
    }
}
