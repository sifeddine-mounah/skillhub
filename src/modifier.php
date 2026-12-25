<?php
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'];
    $titre = trim($_POST['titre']);
    $description = $_POST['description'];
    $categorie = $_POST['categorie'];
    $formateur = $_POST['formateur'];
    $niveau = $_POST['niveau'];
    $duree = $_POST['duree'];
    $prix = $_POST['prix'];
    $date_debut = $_POST['date_debut'];
    $nombre_places = $_POST['nombre_places'];
    $statut = $_POST['statut'];
    $image = $_POST['image'];


    $sql = $pdo->prepare("
    UPDATE FORMATIONS SET
        TITRE = :titre,
        DESCRIPTION = :description,
        CATEGORIE = :categorie,
        FORMATEUR = :formateur,
        NIVEAU = :niveau,
        DUREE = :duree,
        PRIX = :prix,
        DATE_DEBUT = :date_debut,
        NBRE_PLACES = :nombre_places,
        STATUT = :statut,
        PHOTO = :image
    WHERE ID = :id
");

    $sql->execute([
        'titre' => $titre,
        'description' => $description,
        'categorie' => $categorie,
        'formateur' => $formateur,
        'niveau' => $niveau,
        'duree' => $duree,
        'prix' => $prix,
        'date_debut' => $date_debut,
        'nombre_places' => $nombre_places,
        'statut' => $statut,
        'image' => $image,
        'id' => $id
    ]);

    header('location:index.php');
    exit;
}