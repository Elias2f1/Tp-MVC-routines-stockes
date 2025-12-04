<?php
//require_once 'controller/ClientController.class.php';
//require_once 'controller/especeController.class.php';

$action = $_GET['chx1'] ?? 'accueil';

switch ($action) {
    case 'accueil':
        include 'view/header.php'; 
        include 'view/v_accueil.html'; 
        break;

    case 'procedure':
        include("controller/procedureController.php");
        break;



    default:
        echo "Action non reconnue.";
}
