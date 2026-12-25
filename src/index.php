<?php
require_once __DIR__ . '/config/database.php';

$sql = "SELECT * FROM FORMATIONS";
$result = $pdo->query($sql);

$formations = $result->fetchAll(PDO::FETCH_ASSOC);

?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SkillHub - Gestion du catalogue de formations">
    <title>SkillHub | Tableau de bord</title>
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>

    <header class="navbar">
        <a href="index.php" class="logo">
            <span class="logo-icon">S</span>
            <span>SkillHub</span>
        </a>

        <nav class="nav-links" aria-label="Navigation principale">
            <a href="#dashboard" class="active">Tableau de bord</a>
            <a href="#formations">Formations</a>
        </nav>

        <div class="profile">
            <div class="profile-avatar">A</div>
            <div class="profile-info">
                <strong>Administrateur</strong>
                <span>Gestionnaire</span>
            </div>
        </div>
    </header>

    <main class="main-container" id="dashboard">

        <section class="welcome-section">
            <div>
                <span class="section-label">ESPACE ADMINISTRATION</span>
                <h1>Tableau de bord</h1>
                <p>Gérez votre catalogue et suivez vos formations en un seul endroit.</p>
            </div>

            <button type="button" class="primary-button" id="openDialog">
                + Ajouter une formation
            </button>
        </section>

        <!-- KPI -->
        <section class="stats-grid" aria-label="Statistiques du catalogue">

            <article class="stat-card">
                <div class="stat-icon purple">▤</div>
                <div class="stat-information">
                    <span class="stat-label">Total des formations</span>
                    <h2> <?= count($formations) ?> </h2>
                    <small>Formations enregistrées</small>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-icon green">✓</div>
                <div class="stat-information">
                    <span class="stat-label">Disponibles</span>
                    <h2>18</h2>
                    <small>Prêtes à être réservées</small>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-icon orange">◷</div>
                <div class="stat-information">
                    <span class="stat-label">Formations complètes</span>
                    <h2>5</h2>
                    <small>Nombre de places atteint</small>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-icon red">×</div>
                <div class="stat-information">
                    <span class="stat-label">Formations annulées</span>
                    <h2>1</h2>
                    <small>Formations indisponibles</small>
                </div>
            </article>

        </section>


        <!-- CATALOGUE -->
        <section class="catalogue-section" id="formations">

            <div class="catalogue-header">
                <div>
                    <span class="section-label">VOTRE CATALOGUE</span>
                    <h2>Gestion des formations</h2>
                    <p>Consultez, modifiez et gérez toutes vos formations.</p>
                </div>

                <span class="formation-count">3 formations</span>
            </div>

            <!-- SEARCH AND FILTERS -->
            <div class="filters">

                <div class="search-box">
                    <input type="search" id="searchInput" placeholder="Rechercher une formation..."
                        aria-label="Rechercher une formation">
                </div>

                <select id="categoryFilter" aria-label="Filtrer par catégorie">
                    <option value="">Toutes les catégories</option>
                    <option value="Développement Web">Développement Web</option>
                    <option value="Design">Design</option>
                    <option value="Marketing">Marketing</option>
                    <option value="Data">Data</option>
                </select>

                <select id="statusFilter" aria-label="Filtrer par statut">
                    <option value="">Tous les statuts</option>
                    <option value="Disponible">Disponible</option>
                    <option value="Complet">Complet</option>
                    <option value="Annulé">Annulé</option>
                </select>

            </div>

            <!-- FORMATION CARDS -->
            <div class="formations-grid">
                <?php foreach ($formations as $formation): ?>
                    <article class="formation-card" data-category="Développement Web" data-status="Disponible">

                        <div class="formation-image">
                            <img src="<?= htmlspecialchars($formation['PHOTO'], ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($formation['TITRE']) ?>">
                            <span
                                class="status-badge available"><?= htmlspecialchars($formation['STATUT'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>

                        <div class="formation-content">
                            <span
                                class="formation-category"><?= htmlspecialchars($formation['CATEGORIE'], ENT_QUOTES, 'UTF-8') ?></span>

                            <h3><?= htmlspecialchars($formation['TITRE'], ENT_QUOTES, 'UTF-8') ?></h3>

                            <p class="formation-description">
                                <?= htmlspecialchars($formation['DESCRIPTION'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <div class="formation-details">
                                <div class="detail-item">
                                    <span>Formateur</span>
                                    <strong><?= htmlspecialchars($formation['FORMATEUR'], ENT_QUOTES, 'UTF-8') ?></strong>
                                </div>

                                <div class="detail-item">
                                    <span>Niveau</span>
                                    <strong><?= htmlspecialchars($formation['NIVEAU'], ENT_QUOTES, 'UTF-8') ?></strong>
                                </div>

                                <div class="detail-item">
                                    <span>Durée</span>
                                    <strong><?= htmlspecialchars($formation['DUREE'], ENT_QUOTES, 'UTF-8') ?></strong>
                                </div>

                                <div class="detail-item">
                                    <span>Date de début</span>
                                    <strong><?= htmlspecialchars($formation['DATE_DEBUT'], ENT_QUOTES, 'UTF-8') ?></strong>
                                </div>

                                <div class="detail-item">
                                    <span>Places disponibles</span>
                                    <strong><?= htmlspecialchars($formation['NBRE_PLACES'], ENT_QUOTES, 'UTF-8') ?></strong>
                                </div>

                                <div class="detail-item">
                                    <span>Prix</span>
                                    <strong><?= htmlspecialchars($formation['PRIX'], ENT_QUOTES, 'UTF-8') ?> DH</strong>
                                </div>
                            </div>

                            <div class="formation-footer">
                                <span class="formation-id">FORMATION
                                    #<?= htmlspecialchars($formation['ID'], ENT_QUOTES, 'UTF-8') ?></span>

                                <div class="card-actions">
                                    <a href="edit.php?id=<?= $formation['ID'] ?>" class="edit-button">
                                        Modifier
                                    </a>
                                    <a href="delete.php?id=<?= $formation['ID'] ?>" class="delete-button"
                                        onclick="return confirm('etes vous sure de supprimer cette formation')">
                                        Supprimer
                                    </a>
                                </div>
                                <a class="details"
                                    href="details.php?id=<?= htmlspecialchars($formation['ID'], ENT_QUOTES, 'UTF-8') ?>">
                                    Voir détails
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>

            </div>

            <div class="empty-state" id="emptyState" hidden>
                <h3>Aucune formation trouvée</h3>
                <p>Essayez de modifier vos critères de recherche.</p>
            </div>

        </section>

    </main>

    <!-- ADD / EDIT FORM -->
    <dialog class="formation-dialog" id="formationDialog">

        <div class="dialog-header">
            <div>
                <span class="section-label">GESTION DU CATALOGUE</span>
                <h2 id="dialogTitle">Ajouter une formation</h2>
                <p>Remplissez les informations de la formation.</p>
            </div>

            <button type="button" class="close-dialog" id="closeDialog" aria-label="Fermer">&times;</button>
        </div>

        <form action="infos.php" method="POST" class="dialog-form" id="formationForm">

            <div class="form-grid">

                <div class="form-group full-width">
                    <label for="intitule">Intitulé de la formation *</label>
                    <input type="text" id="titre" name="titre" required>
                </div>

                <div class="form-group full-width">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" rows="3" required></textarea>
                </div>

                <div class="form-group">
                    <label for="categorie">Catégorie *</label>
                    <select id="categorie" name="categorie" required>
                        <option value="">Choisir une catégorie</option>
                        <option value="Développement Web">Développement Web</option>
                        <option value="Design">Design</option>
                        <option value="Marketing">Marketing</option>
                        <option value="Data">Data</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="formateur">Formateur *</label>
                    <input type="text" id="formateur" name="formateur" required>
                </div>

                <div class="form-group">
                    <label for="niveau">Niveau *</label>
                    <select id="niveau" name="niveau" required>
                        <option value="">Choisir un niveau</option>
                        <option value="Débutant">Débutant</option>
                        <option value="Intermédiaire">Intermédiaire</option>
                        <option value="Avancé">Avancé</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="duree">Durée (heures) *</label>
                    <input type="number" id="duree" name="duree" min="1" required>
                </div>

                <div class="form-group">
                    <label for="prix">Prix (DH) *</label>
                    <input type="number" id="prix" name="prix" min="0" step="0.01" required>
                </div>

                <div class="form-group">
                    <label for="date_debut">Date de début *</label>
                    <input type="date" id="date_debut" name="date_debut" required>
                </div>

                <div class="form-group">
                    <label for="nombre_places">Nombre de places *</label>
                    <input type="number" id="nombre_places" name="nombre_places" min="1" required>
                </div>

                <div class="form-group">
                    <label for="statut">Statut *</label>
                    <select id="statut" name="statut" required>
                        <option value="Disponible">Disponible</option>
                        <option value="Complet">Complet</option>
                        <option value="Annulé">Annulé</option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label for="image">URL de l'image *</label>
                    <input type="url" id="image" name="image" required>
                </div>

            </div>

            <div class="dialog-actions">
                <button type="button" class="cancel-button" id="cancelDialog">
                    Annuler
                </button>

                <button type="submit" class="primary-button">
                    Enregistrer la formation
                </button>
            </div>

        </form>
    </dialog>
    <script src="/js/script.js" defer></script>
</body>

</html>