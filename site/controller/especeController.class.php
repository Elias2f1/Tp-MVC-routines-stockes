<?php
require_once 'model/c_especeDAO.class.php';

class EspeceController {

    public function afficherListe() {
        $especes = EspeceDAO::getAll();
        require 'view/v_listeEspeces.php';
    }
}
