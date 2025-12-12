<?php
require_once 'controller/animalController.class.php';
require_once 'controller/especeController.class.php';

$action = $_GET['chx2'] ?? 'accueilProcedure';

switch ($action) {
    case 'accueilProcedure':
        include 'view/headerProcedure.php'; 
        include 'view/v_accueilProc.html'; 
        break;

    case 'animParEspece':
        $controller = new EspeceController();
        $controller->afficherListe();
        break;


    case 'animDispo':
        $controller = new AnimalController();
        $controller->listerAnimauxDisponibles() ;
        break;

    case 'addEspece':
        $controller = new EspeceController();
        $controller->ajouter();
        break;

    case 'majPaiement':
        $controller = new AnimalController();
        $controller->majStatutPaiement();
        break;

    default:
        echo "Action non reconnue.";
}
