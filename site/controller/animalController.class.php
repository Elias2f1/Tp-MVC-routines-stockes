<?php
require_once 'model/c_animalDAO.class.php';

class AnimalController {

    public function listerAnimauxDisponibles() {
        $animaux = AnimalDAO::listerAnimauxDisponibles();
        require 'view/v_listeAnimalDisp.php';
    }

    public function majStatutPaiement() {
        $message = '';
        $messageType = '';
        $adoptions = [];

        // Récupérer les adoptions depuis la base
        $pdo = \Connexion::getConnexion();
        $stmt = $pdo->prepare("SELECT idClient, idAnimal, paye FROM adoption");
        $stmt->execute();
        $adoptions = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idClient = $_POST['idClient'] ?? null;
            $idAnimal = $_POST['idAnimal'] ?? null;
            $paye = isset($_POST['paye']) ? 1 : 0;

            if (!$idClient || !$idAnimal) {
                $message = 'Veuillez sélectionner une adoption.';
                $messageType = 'error';
            } else {
                if (AnimalDAO::majStatutPaiement($idClient, $idAnimal, $paye)) {
                    $message = 'Statut de paiement mis à jour avec succès !';
                    $messageType = 'success';
                    // Rafraîchir la liste
                    $stmt = $pdo->prepare("SELECT idClient, idAnimal, paye FROM adoption");
                    $stmt->execute();
                    $adoptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } else {
                    $message = 'Erreur lors de la mise à jour.';
                    $messageType = 'error';
                }
            }
        }

        require 'view/v_majPaiement.php';
    }
}
