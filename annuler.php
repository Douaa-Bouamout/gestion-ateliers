<?php
/*
 * Annulation d'une inscription (tâche 7).
 */
session_start();
require_once "includes/config.php";
require_once "classes/Atelier.php";
require_once "includes/fonctions.php";

// Code fourni : cette page n'accepte que les formulaires envoyés en POST.
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

// Tâche 7.1 : récupérer l'identifiant de l'inscription.
$inscriptionId = $_POST["inscription_id"];

// Tâche 7.2 : retrouver l'atelier concerné par cette inscription.
$stmt = $pdo->prepare("SELECT atelier_id FROM inscriptions WHERE id = :id");
$stmt->execute(["id" => $inscriptionId]);
$inscription = $stmt->fetch(PDO::FETCH_ASSOC);

if ($inscription === false) {
    header("Location: index.php");
    exit;
}

// Tâche 7.3 : supprimer l'inscription.
$stmt = $pdo->prepare("DELETE FROM inscriptions WHERE id = :id");
$stmt->execute(["id" => $inscriptionId]);

// Tâche 7.4 : libérer la place dans l'atelier et enregistrer le nouveau nombre.
$atelier = trouverAtelier($pdo, $inscription["atelier_id"]);
$atelier->desinscrire();

$stmt = $pdo->prepare(
    "UPDATE ateliers SET inscrits = :inscrits WHERE id = :id"
);
$stmt->execute([
    "inscrits" => $atelier->getInscrits(),
    "id"       => $atelier->getId()
]);

// Tâche 7.5 : message et redirection.
$_SESSION["message"] = "Une inscription à l'atelier « " . $atelier->getTitre()
    . " » a été annulée.";
header("Location: index.php");
exit;
