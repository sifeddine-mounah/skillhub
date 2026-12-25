<?php
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST["titre"]);
    $description = trim($_POST["description"]);
    $categorie = $_POST["categorie"];
    $formateur = trim($_POST["formateur"]);
    $niveau = $_POST["niveau"];
    $duree = filter_var($_POST["duree"], FILTER_VALIDATE_INT);
    $prix = filter_var($_POST["prix"], FILTER_VALIDATE_FLOAT);
    $date_debut = $_POST["date_debut"];
    $nombre_places = filter_var($_POST["nombre_places"], FILTER_VALIDATE_INT);
    $image = trim($_POST["image"]);
    $statut = $_POST["statut"];

    if (
        empty($titre) ||
        empty($description) ||
        empty($categorie) ||
        empty($formateur) ||
        empty($niveau) ||
        empty($duree) ||
        empty($prix) ||
        empty($date_debut) ||
        empty($nombre_places) ||
        empty($image) ||
        empty($statut)
    ) {
        die("veuillez remplir les champs correctement");
    }

    if ($duree === false || $duree <= 0) {
        die("La durée doit être un nombre entier positif.");
    }

    if ($prix === false || $prix <= 0) {
        die("Le prix doit être un nombre positif ou égal à zéro.");
    }

    if ($nombre_places === false || $nombre_places <= 0) {
        die("Le nombre de places doit être positif.");
    }

    $requete = "INSERT INTO FORMATIONS
(TITRE, DESCRIPTION, CATEGORIE, FORMATEUR, NIVEAU, DUREE, PRIX, DATE_DEBUT, NBRE_PLACES, PHOTO, STATUT, DATE_CREATION)
VALUES
(:titre, :description, :categorie, :formateur, :niveau, :duree, :prix, :date_debut, :nombre_places, :image, :statut, NOW())";

    $stmt = $pdo->prepare($requete);
    $stmt->execute([
        ':titre' => $titre,
        ':description' => $description,
        ':categorie' => $categorie,
        ':formateur' => $formateur,
        ':niveau' => $niveau,
        ':duree' => $duree,
        ':prix' => $prix,
        ':date_debut' => $date_debut,
        ':nombre_places' => $nombre_places,
        ':image' => $image,
        ':statut' => $statut,
    ]);

    header('location:index.php ');
    exit;
}