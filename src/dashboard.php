<?php

// SkillStats — Atelier PHP, Sprint 4 / SkillHub
// Travail à réaliser : remplacer les 8 "return null;" par votre logique.
// Ne modifiez pas les signatures ni le HTML. Le null indique un exercice non terminé.

// ============================================================
// 1. SOURCE DE DONNÉES (fourni)
// ============================================================

// Mode de test : données fictives identiques à celles du support.
$formations = [
    ['id' => 1, 'title' => '  introduction à PHP  ', 'trainer' => 'Salma', 'duration' => 12, 'price' => 500],
    ['id' => 2, 'title' => 'design UI/UX',           'trainer' => 'Youssef', 'duration' => 8, 'price' => 750],
    ['id' => 3, 'title' => ' JavaScript avancé ',    'trainer' => 'Nadia', 'duration' => 20, 'price' => 900],
    ['id' => 4, 'title' => 'PDO et MySQL',           'trainer' => 'Salma', 'duration' => 10, 'price' => 600],
    ['id' => 5, 'title' => 'HTML & CSS',             'trainer' => 'Anas', 'duration' => 6, 'price' => 0],
    ['id' => 6, 'title' => ' PHP : formulaires',     'trainer' => 'Imane', 'duration' => 14, 'price' => 450],
];

/*
Mode SkillHub : après validation des exercices, remplacez le tableau
de test ci-dessus par les lignes suivantes (adaptez les noms de colonnes
et le chemin de connexion à votre projet si nécessaire).

require_once __DIR__ . '/config/db.php';
$stmt = $pdo->query('SELECT id, title, trainer, duration, price FROM formations');
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);

Si les colonnes de votre table ont d'autres noms, utilisez des alias SQL :
SELECT id, intitule AS title, formateur AS trainer,
       duree AS duration, prix AS price FROM formations
Les alias correspondent aux clés attendues par le dashboard.
*/

// ============================================================
// 2. FONCTIONS À COMPLÉTER — modifiez uniquement les corps
// ============================================================

/** Exercice 1 — Compter les formations. Retourner 0 si le tableau est vide. */
function compterFormations(array $formations): ?int
{
    // TODO : retourner le nombre de formations (count).
    return count($formations) ?? 0 ;
}

/** Exercice 2 — Calculer la somme des prix en DH. Retourner 0 si vide. */
function calculerPrixTotal(array $formations): ?float
{
    // TODO : extraire la colonne price et faire la somme (array_column, array_sum).    
    return array_sum(array_column($formations,'price') ?? 0);
}

/** Exercice 3 — Calculer le prix moyen, arrondi à 2 décimales. Retourner 0 si vide. */
function calculerPrixMoyen(array $formations): ?float
{
    // TODO : réutiliser les exercices 1 et 2, éviter la division par zéro, arrondir (round).

    
    return round(array_sum(array_column($formations,'price')) / count($formations),2);
}

/** Exercice 4 — Additionner les durées (en heures). Retourner 0 si vide. */
function calculerDureeTotale(array $formations): ?int
{
    // TODO : utiliser array_reduce avec une valeur initiale de 0.
    return array_reduce(array_column($formations , 'duration'), fn($hour , $sum) => $hour + $sum , 0);
}

/** Exercice 5 — Retourner toutes les lignes, avec le titre nettoyé et la première lettre en majuscule. */
function normaliserTitres(array $formations): ?array
{
    // TODO : utiliser array_map, trim et ucfirst sur la clé title.
    // Conserver toutes les autres clés (id, trainer, duration, price).
    return array_map(function ($formations){
        $formations ['title'] = ucfirst(trim($formations ['title']));
        return $formations;
    
    } , $formations);
}

/** Exercice 6 — Retourner les formations dont le prix est <= au budget. */
function filtrerParPrix(array $formations, ?float $budget): ?array
{
    // TODO : si $budget vaut null, retourner toutes les formations.
    // Sinon, utiliser array_filter. Un budget égal à 0 est valide.
    return array_filter($formations,fn($f) => $f["price"]>= $budget);
}

/** Exercice 7 — Rechercher un mot-clé dans les titres, sans tenir compte de la casse ASCII. */
function rechercherParTitre(array $formations, string $motCle): ?array
{
    // TODO : nettoyer le mot-clé avec trim ; s'il est vide, retourner toutes les formations.
    // Sinon, utiliser array_filter et stripos. Vérifier strictement !== false.
    return null;
}

/** Exercice 8 — Retourner les formations triées par prix, selon 'asc' ou 'desc'. */
function trierParPrix(array $formations, string $ordre): ?array
{
    // TODO : utiliser usort et l'opérateur <=> dans une fonction de comparaison.
    // Retourner le tableau trié (usort trie le tableau passé en argument).
    return null;
}

// ============================================================
// 3. TRAITEMENT ET AFFICHAGE (fourni — ne pas modifier)
// ============================================================

function echapper(mixed $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function afficherIndicateur(?float $valeur, int $decimales = 0, string $unite = ''): string
{
    if ($valeur === null) {
        return 'À compléter';
    }
    return number_format($valeur, $decimales, ',', ' ') . $unite;
}

$recherche = isset($_GET['q']) && is_string($_GET['q']) ? $_GET['q'] : '';
$budgetBrut = isset($_GET['budget']) && is_string($_GET['budget']) ? trim($_GET['budget']) : '';
$budget = null;
$erreurBudget = '';
if ($budgetBrut !== '') {
    $budgetValide = filter_var($budgetBrut, FILTER_VALIDATE_FLOAT);
    if ($budgetValide === false || !is_finite($budgetValide) || $budgetValide < 0) {
        $erreurBudget = 'Saisissez un budget positif ou nul.';
    } else {
        $budget = $budgetValide;
    }
}
$ordre = ($_GET['ordre'] ?? '') === 'desc' ? 'desc' : 'asc';

$nombre = compterFormations($formations);
$prixTotal = calculerPrixTotal($formations);
// Le prix moyen dépend des exercices 1 et 2.
$prixMoyen = ($nombre === null || $prixTotal === null) ? null : calculerPrixMoyen($formations);
$dureeTotale = calculerDureeTotale($formations);

// Application en chaîne : un exercice inachevé laisse les données inchangées.
$normalisees = normaliserTitres($formations);
$affichees = $normalisees ?? $formations;
$filtrees = filtrerParPrix($affichees, $budget);
$affichees = $filtrees ?? $affichees;
$recherchees = rechercherParTitre($affichees, $recherche);
$affichees = $recherchees ?? $affichees;
$triees = trierParPrix($affichees, $ordre);
$affichees = $triees ?? $affichees;

$exercices = [
    'Compter' => $nombre,
    'Prix total' => $prixTotal,
    'Prix moyen' => $prixMoyen,
    'Durée totale' => $dureeTotale,
    'Normaliser' => $normalisees,
    'Filtrer' => $filtrees,
    'Rechercher' => $recherchees,
    'Trier' => $triees,
];
$progression = 0;
foreach ($exercices as $resultat) {
    if ($resultat !== null) {
        $progression++;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SkillStats — Dashboard</title>
    <!-- Tailwind CSS Play CDN : adapté à un atelier local, sans compilation. -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
<header class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex min-h-16 max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
        <a class="text-xl font-extrabold tracking-tight text-slate-900" href="index.php">Skill<span class="text-blue-700">Hub</span></a>
        <a href="index.php" class="rounded-md text-sm font-semibold text-blue-700 hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600">← Retour au catalogue</a>
    </div>
</header>
<main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
    <section aria-labelledby="dashboard-title">
        <h1 id="dashboard-title" class="text-3xl font-bold tracking-tight sm:text-4xl">SkillStats</h1>
        <p class="mt-2 text-sm text-slate-600 sm:text-base">Tableau de bord du catalogue de formations</p>

        <div class="mb-6 mt-6 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
            <article class="min-w-0 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <span class="block text-sm font-medium text-slate-600">Formations</span>
                <strong class="mt-3 block break-words font-semibold tracking-tight tabular-nums <?= $nombre === null ? 'text-sm text-slate-500' : 'text-xl text-slate-900 sm:text-2xl' ?>"><?= echapper(afficherIndicateur($nombre)) ?></strong>
            </article>
            <article class="min-w-0 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <span class="block text-sm font-medium text-slate-600">Somme des prix</span>
                <strong class="mt-3 block break-words font-semibold tracking-tight tabular-nums <?= $prixTotal === null ? 'text-sm text-slate-500' : 'text-xl text-slate-900 sm:text-2xl' ?>"><?= echapper(afficherIndicateur($prixTotal, 2, ' DH')) ?></strong>
            </article>
            <article class="min-w-0 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <span class="block text-sm font-medium text-slate-600">Prix moyen</span>
                <strong class="mt-3 block break-words font-semibold tracking-tight tabular-nums <?= $prixMoyen === null ? 'text-sm text-slate-500' : 'text-xl text-slate-900 sm:text-2xl' ?>"><?= echapper(afficherIndicateur($prixMoyen, 2, ' DH')) ?></strong>
            </article>
            <article class="min-w-0 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <span class="block text-sm font-medium text-slate-600">Durée totale</span>
                <strong class="mt-3 block break-words font-semibold tracking-tight tabular-nums <?= $dureeTotale === null ? 'text-sm text-slate-500' : 'text-xl text-slate-900 sm:text-2xl' ?>"><?= echapper(afficherIndicateur($dureeTotale, 0, ' h')) ?></strong>
            </article>
        </div>
    </section>

    <section class="mb-6 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6" aria-labelledby="progress-title">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h2 id="progress-title" class="text-lg font-semibold tracking-tight">Progression de l'atelier</h2>
            <strong class="text-sm font-semibold text-blue-700 tabular-nums"><?= $progression ?>/8 fonctions renseignées</strong>
        </div>
        <progress class="h-2.5 w-full overflow-hidden rounded-full accent-blue-700 [&::-webkit-progress-bar]:rounded-full [&::-webkit-progress-bar]:bg-slate-100 [&::-webkit-progress-value]:rounded-full [&::-webkit-progress-value]:bg-blue-700 [&::-moz-progress-bar]:rounded-full [&::-moz-progress-bar]:bg-blue-700" value="<?= $progression ?>" max="8" aria-label="Fonctions renseignées"><?= $progression ?>/8</progress>
        <div class="mt-4 grid grid-cols-2 gap-2 lg:grid-cols-4">
            <?php foreach ($exercices as $nom => $resultat): ?>
                <div class="rounded-lg border px-3 py-2 text-xs font-medium sm:text-sm <?= $resultat !== null ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-slate-200 bg-slate-50 text-slate-600' ?>">
                    <?= echapper($nom) ?> — <?= $resultat !== null ? 'À tester' : 'À faire' ?>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="mt-4 text-sm text-slate-600">La progression détecte un résultat non nul ; elle ne garantit pas la justesse du code.</p>
    </section>

    <section class="mb-6 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6" aria-labelledby="catalogue-title">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h2 id="catalogue-title" class="text-lg font-semibold tracking-tight">Catalogue des formations</h2>
            <span class="text-sm font-medium text-slate-600"><?= count($affichees) ?> résultat(s)</span>
        </div>

        <form method="GET" action="dashboard.php" class="mb-4 grid grid-cols-1 items-end gap-3 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_auto]">
            <div>
                <label for="q" class="mb-1.5 block text-sm font-semibold text-slate-700">Rechercher par intitulé</label>
                <input class="w-full min-w-0 rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20 placeholder:text-slate-400" id="q" name="q" type="search" placeholder="Ex. PHP" value="<?= echapper($recherche) ?>">
            </div>
            <div>
                <label for="budget" class="mb-1.5 block text-sm font-semibold text-slate-700">Budget maximal (DH)</label>
                <input class="w-full min-w-0 rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20 placeholder:text-slate-400" id="budget" name="budget" type="number" min="0" step="0.01" placeholder="Sans limite" value="<?= echapper($budgetBrut) ?>">
            </div>
            <div>
                <label for="ordre" class="mb-1.5 block text-sm font-semibold text-slate-700">Trier par prix</label>
                <select class="w-full min-w-0 rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20" id="ordre" name="ordre">
                    <option value="asc" <?= $ordre === 'asc' ? 'selected' : '' ?>>Croissant</option>
                    <option value="desc" <?= $ordre === 'desc' ? 'selected' : '' ?>>Décroissant</option>
                </select>
            </div>
            <button type="submit" class="cursor-pointer rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Appliquer</button>
        </form>
        <?php if ($erreurBudget !== ''): ?>
            <p class="mb-3 text-sm font-medium text-red-700" role="alert"><?= echapper($erreurBudget) ?></p>
        <?php endif; ?>
        <p class="mb-4"><a href="dashboard.php" class="text-sm font-semibold text-blue-700 hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600">Réinitialiser les filtres</a></p>

        <div class="overflow-x-auto rounded-lg border border-slate-200">
            <table class="w-full min-w-[560px] border-collapse text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600">
                    <tr>
                        <th scope="col" class="whitespace-nowrap px-4 py-3">ID</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3">Intitulé</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3">Formateur</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 text-right">Durée (h)</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 text-right">Prix (DH)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (empty($affichees)): ?>
                        <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Aucune formation ne correspond aux critères.</td></tr>
                    <?php else: ?>
                        <?php foreach ($affichees as $formation): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 text-slate-500 tabular-nums"><?= echapper($formation['id']) ?></td>
                                <td class="px-4 py-3 font-medium text-slate-900"><?= echapper($formation['title']) ?></td>
                                <td class="px-4 py-3 text-slate-700"><?= echapper($formation['trainer']) ?></td>
                                <td class="whitespace-nowrap px-4 py-3 text-right text-slate-700 tabular-nums"><?= echapper($formation['duration']) ?></td>
                                <td class="whitespace-nowrap px-4 py-3 text-right text-slate-700 tabular-nums"><?= echapper(number_format((float) $formation['price'], 2, ',', ' ')) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p class="mt-4 text-sm text-slate-600">Les indicateurs du haut portent sur l'ensemble du catalogue, indépendamment des filtres.</p>
    </section>
</main>
</body>
</html>
