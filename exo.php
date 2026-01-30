<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des tâches</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>

<?php

// Déclarer le tableau qui va contenir toutes les tâches
$taches = [];

// Lire le contenu du fichier JSON
if (file_exists("taches.json")) {
    $jsonFileContent = file_get_contents("taches.json");
    // Convertir le JSON en tableau associatif PHP
    $taches = json_decode($jsonFileContent, true);
}

/*SUPPRESSION D’UNE TÂCHE*/
if (isset($_GET['indice'])) {
    // Récupérer l’indice de la tâche à supprimer
    $indice = $_GET['indice'];

    // Supprimer la tâche à l’indice donné
    array_splice($taches, $indice, 1);

    // Réécrire le tableau dans le fichier JSON
    $nouveauJson = json_encode($taches, JSON_PRETTY_PRINT);
    file_put_contents("taches.json", $nouveauJson);

    // Redirection pour éviter la suppression multiple
    header("location: exo.php");
}

/* RÉCUPÉRATION D’UNE TÂCHE À MODIFIER*/
$tache_a_modifier = [];

if (isset($_GET['indiceM'])) {
    // Récupérer l’indice de la tâche à modifier
    $indice = $_GET['indiceM'];
    // Récupérer la tâche correspondante
    $tache_a_modifier = $taches[$indice];
}

/*AJOUT OU MODIFICATION D’UNE TÂCHE*/
if (isset($_POST['btnAjout'])) {

    // Récupération des données du formulaire
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $statut = $_POST['statut'];

    // Création d’un tableau associatif pour une tâche
    $tache = [
        "titre" => $titre,
        "description" => $description,
        "statut" => $statut
    ];

    // Si on modifie une tâche
    if (isset($_GET['indiceM'])) {
        $taches[$_GET['indiceM']] = $tache;
    }
    // Sinon on ajoute une nouvelle tâche
    else {
        $taches[] = $tache;
    }

    // Conversion du tableau en JSON
    $nouveauJson = json_encode($taches, JSON_PRETTY_PRINT);
    // Écriture dans le fichier JSON
    file_put_contents("taches.json", $nouveauJson);

    // Redirection
    header("location: exo.php");
}
?>

<body>

<h1 class="text-center mt-4">Gestion des Tâches</h1>

<!-- FORMULAIRE -->
<div class="container mt-4">
    <div class="card col-md-6 offset-md-3">
        <div class="card-header bg-primary text-white">
            Ajouter une tâche
        </div>
        <div class="card-body">
            <form method="post">

                <div class="mb-3">
                    <label>Titre</label>
                    <input type="text" name="titre" class="form-control"
                        value="<?= isset($_GET['indiceM']) ? $tache_a_modifier['titre'] : '' ?>">
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control"><?= isset($_GET['indiceM']) ? $tache_a_modifier['description'] : '' ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Statut</label>
                    <select name="statut" class="form-control">
                        <option value="En cours"
                            <?= (isset($_GET['indiceM']) && $tache_a_modifier['statut'] == "En cours") ? "selected" : "" ?>>
                            En cours
                        </option>
                        <option value="Terminée"
                            <?= (isset($_GET['indiceM']) && $tache_a_modifier['statut'] == "Terminée") ? "selected" : "" ?>>
                            Terminée
                        </option>
                    </select>
                </div>

                <button type="submit" name="btnAjout" class="btn btn-success">
                    Ajouter la tache
                </button>

            </form>
        </div>
    </div>
</div>

<!-- TaCHES -->
<div class="container mt-5">
    <h3>Liste des tâches</h3>

    <div class="row">
        <?php foreach ($taches as $key => $tache) : ?>
            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-body">
                        <h5><?= $tache['titre'] ?></h5>
                        <p><?= $tache['description'] ?></p>

                        <span class="badge <?= $tache['statut'] == 'Terminée' ? 'bg-success' : 'bg-warning' ?>">
                            <?= $tache['statut'] ?>
                        </span>

                        <div class="mt-3">
                            <a href="?indiceM=<?= $key ?>" class="btn btn-primary btn-sm">Modifier</a>
                            <a onclick="return confirm('Voulez-vous supprimer cette tâche ?')"
                               href="?indice=<?= $key ?>" class="btn btn-danger btn-sm">
                    
                               Supprimer
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>