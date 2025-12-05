<?php
require_once 'model/c_especeDAO.class.php';

class EspeceController {

    public function afficherListe() {
        $especes = EspeceDAO::getAll();
        require 'view/v_listeEspeces.php';
    }

    public function ajouter() {
        $message = '';
        $messageType = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $libelleEspece = trim($_POST['libelleEspece'] ?? '');

            if (empty($libelleEspece)) {
                $message = 'Le libellé de l\'espèce est obligatoire.';
                $messageType = 'error';
            } else if (strlen($libelleEspece) > 100) {
                $message = 'Le libellé ne doit pas dépasser 100 caractères.';
                $messageType = 'error';
            } else {
                $resultat = EspeceDAO::ajouter($libelleEspece);
                
                if ($resultat === true) {
                    $message = 'Espèce "' . htmlspecialchars($libelleEspece) . '" ajoutée avec succès !';
                    $messageType = 'success';
                    $_POST['libelleEspece'] = '';
                } else if ($resultat === false) {
                    $message = 'Cette espèce existe déjà.';
                    $messageType = 'warning';
                } else {
                    $message = 'Erreur lors de l\'ajout de l\'espèce.';
                    $messageType = 'error';
                }
            }
        }

        require 'view/v_addEspece.php';
    }
}
