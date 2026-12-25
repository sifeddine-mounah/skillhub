<?php
require_once __DIR__ . '/config/database.php';

$id = filter_var($_GET['id'], FILTER_VALIDATE_INT);

if ($id === false || $id === null) {
    die('Formation Invalide');
}

$sql = $pdo->prepare('SELECT * FROM FORMATIONS WHERE ID = ?');
$sql->execute([$id]);
$formation = $sql->fetch(PDO::FETCH_ASSOC);

if ($formation === false) {
    die('formation introuvable');
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une formation</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="main-container">
        <div class="edit-header">
            <h1>Modifier une formation</h1>
            <p>Modifiez les informations de votre formation.</p>
        </div>
        <form action="modifier.php" method="POST" class="dialog-form" id="formationForm">
            <input type="hidden" name="id" value="<?= $formation['ID'] ?>">
            <div class="form-grid">

                <div class="form-group full-width">
                    <label for="intitule">Intitulé de la formation *</label>
                    <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($formation['TITRE']) ?>"
                        required>
                </div>

                <div class="form-group full-width">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" rows="3"
                        required><?= htmlspecialchars($formation['DESCRIPTION']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="categorie">Catégorie *</label>
                    <select id="categorie" name="categorie" required>
                        <option value="">Choisir une catégorie</option>
                        <option value="Développement Web" <?= $formation['CATEGORIE'] === 'Développement Web' ? 'selected' : '' ?>>Développement Web</option>
                        <option value="Design" <?= $formation['CATEGORIE'] === 'Design' ? 'selected' : '' ?>>Design
                        </option>
                        <option value="Marketing" <?= $formation['CATEGORIE'] === 'Marketing' ? 'selected' : '' ?>>
                            Marketing
                        </option>
                        <option value="Data" <?= $formation['CATEGORIE'] === 'Data' ? 'selected' : '' ?>>Data</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="formateur">Formateur *</label>
                    <input type="text" id="formateur" name="formateur"
                        value="<?= htmlspecialchars($formation['FORMATEUR']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="niveau">Niveau *</label>
                    <select id="niveau" name="niveau" required>
                        <option value="">Choisir un niveau</option>
                        <option value="Débutant" <?= $formation['NIVEAU'] === 'Débutant' ? 'selected' : '' ?>>Débutant
                        </option>
                        <option value="Intérmediaire" <?= $formation['NIVEAU'] === 'Intérmediaire' ? 'selected' : '' ?>>
                            Intermédiaire</option>
                        <option value="Avancé" <?= $formation['NIVEAU'] === 'Avancé' ? 'selected' : '' ?>>Avancé</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="duree">Durée (heures) *</label>
                    <input type="number" id="duree" name="duree" value="<?= htmlspecialchars($formation['DUREE']) ?>"
                        min="1" required>
                </div>

                <div class="form-group">
                    <label for="prix">Prix (DH) *</label>
                    <input type="number" id="prix" name="prix" value="<?= htmlspecialchars($formation['PRIX']) ?>"
                        min="0" step="0.01" required>
                </div>

                <div class="form-group">
                    <label for="date_debut">Date de début *</label>
                    <input type="date" id="date_debut" name="date_debut"
                        value="<?= htmlspecialchars($formation['DATE_DEBUT']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="nombre_places">Nombre de places *</label>
                    <input type="number" id="nombre_places" name="nombre_places"
                        value="<?= htmlspecialchars($formation['NBRE_PLACES']) ?>" min="1" required>
                </div>

                <div class="form-group">
                    <label for="statut">Statut *</label>
                    <select id="statut" name="statut" required>
                        <option value="Disponible" <?= $formation['STATUT'] === 'Disponible' ? 'selected' : '' ?>>
                            Disponible
                        </option>
                        <option value="Complet" <?= $formation['STATUT'] === 'Complet' ? 'selected' : '' ?>>Complet
                        </option>
                        <option value="Annulé" <?= $formation['STATUT'] === 'Annulé' ? 'selected' : '' ?>>Annulé</option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label for="image">URL de l'image *</label>
                    <input type="url" id="image" name="image" value="<?= htmlspecialchars($formation['PHOTO']) ?>"
                        required>
                </div>

            </div>

            <div class="dialog-actions">
                <a href="index.php" class="cancel-button">Annuler</a>

                <button type="submit" class="primary-button">
                    Enregistrer la Modification
                </button>
            </div>

        </form>
    </div>
</body>

</html>