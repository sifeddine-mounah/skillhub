<?php
require_once __DIR__ . '/config/database.php';

$id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
if ($id === false) {
    exit("Formation Invalide");
}
$stmt = $pdo->prepare("SELECT * FROM FORMATIONS WHERE ID = ?");
$stmt->execute([$id]);
$formation = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<link rel="stylesheet" href="/css/style.css">

    <section class="selected-formation">

        <?php if ($formation === false): ?>

            <h2>Formation introuvable</h2>

        <?php else: ?>

            <div class="selected-formation-image">
                <img src="<?= htmlspecialchars($formation['PHOTO'] , ENT_QUOTES , 'UTF-8') ?>" alt="<?= htmlspecialchars($formation['TITRE']) ?>">
            </div>

            <div class="selected-formation-content">

                <span>
                    <?= htmlspecialchars($formation['STATUT']) ?>
                </span>

                <h2>
                    <?= htmlspecialchars($formation['TITRE']) ?>
                </h2>

                <p>
                    <?= htmlspecialchars($formation['DESCRIPTION']) ?>
                </p>

                <div class="selected-formation-info">

                    <div>
                        <span>Formateur</span>
                        <strong>
                            <?= htmlspecialchars($formation['FORMATEUR']) ?>
                        </strong>
                    </div>

                    <div>
                        <span>Catégorie</span>
                        <strong>
                            <?= htmlspecialchars($formation['CATEGORIE']) ?>
                        </strong>
                    </div>

                    <div>
                        <span>Niveau</span>
                        <strong>
                            <?= htmlspecialchars($formation['NIVEAU']) ?>
                        </strong>
                    </div>

                    <div>
                        <span>Durée</span>
                        <strong>
                            <?= htmlspecialchars($formation['DUREE']) ?> heures
                        </strong>
                    </div>

                    <div>
                        <span>Date de début</span>
                        <strong>
                            <?= htmlspecialchars($formation['DATE_DEBUT']) ?>
                        </strong>
                    </div>

                    <div>
                        <span>Places disponibles</span>
                        <strong>
                            <?= htmlspecialchars($formation['NBRE_PLACES']) ?>
                        </strong>
                    </div>

                    <div>
                        <span>Prix</span>
                        <strong>
                            <?= htmlspecialchars($formation['PRIX']) ?> DH
                        </strong>
                    </div>

                </div>

                <a href="index.php">Retour au catalogue</a>

            </div>

        <?php endif; ?>

    </section>