 <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une tâche</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>

<?php

$taches=[];

// Lire le fichier JSON si il existe
if (file_exists("projet1.json")) {
    $jsonFileContent= file_get_contents("projet1.json");

    // Mettre le contenu du JSON dans le tableau $taches
    $taches= json_decode($jsonFileContent,true);
}

// Réparation si le JSON était cassé ou vide
if (!is_array($taches)) {
    $taches = [];
}



//verifier si on a cliqué sur le bouton ajouter
if (isset($_POST['btnAjout'])) {
    //recuperation des valeurs des champs du formulaire
    $titre= $_POST['titre'];
    $description= $_POST['description'];
    $priorite= $_POST['priorite'];
    $date_limite= $_POST['date_limite'];

    //créer un tableau associatif pour une seule tache
    $tache=[
        "id" => uniqid(), // Générer un identifiant unique pour chaque tâche
        "titre"=> $titre,
        "description"=> $description,
        "priorite"=> $priorite,
        "statut"=> "à faire",
        "date_creation"=> date("Y-m-d"),
        "date_limite"=> $date_limite
    ];
    $taches[]= $tache;
    // Reconvertir le tableau en json
    $nouveauJson = json_encode($taches, JSON_PRETTY_PRINT);
    file_put_contents("projet1.json", $nouveauJson);
}





// Suppression d'une tache

// Vérifier si l'URL contient l'indice de la tâche à supprimer
if (isset($_GET['indice'])) {

    // Récupérer l'indice et le convertir en entier
    $indice = (int) $_GET['indice'];

    // Vérifier si cet indice existe bien dans le tableau $taches
    if (isset($taches[$indice])) {

        // Supprimer la tache correspondant à cet indice
        // array_splice modifie directement le tableau $taches
        array_splice($taches, $indice, 1);

        // Convertir le tableau mis à jour en JSON
        $nouveauJson = json_encode($taches, JSON_PRETTY_PRINT);

        // Écrire le JSON mis à jour dans le fichier projet1.json
        file_put_contents("projet1.json", $nouveauJson);

        // Rediriger vers la page principale pour recharger la liste
        header("Location: projet1.php");
        exit; // Arreter l'exécution après la redirection
    }
}

// lire le fichier json et le transformer en tableau associatif
$taches = json_decode(file_get_contents("projet1.json"), true);

// Récupérer les paramètres GET envoyés par le formulaire
$mot = $_GET['mot'] ?? "";
$statut = $_GET['statut'] ?? "";
$priorite = $_GET['priorite'] ?? "";

// Fonction de  recherche et de filtrage des tâches
function filtrerTaches($taches, $mot = "", $statut = "", $priorite = "") {
    $resultats = [];
    foreach ($taches as $tache) {
        $okMot = empty($mot) || stripos($tache['titre'], $mot) !== false || stripos($tache['description'], $mot) !== false;
        $okStatut = empty($statut) || $tache['statut'] === $statut;
        $okPriorite = empty($priorite) || $tache['priorite'] === $priorite;

        if ($okMot && $okStatut && $okPriorite) {
            $resultats[] = $tache;
        }
    }
    return $resultats;
}

// Appliquer le filtre
$resultats = filtrerTaches($taches, $mot, $statut, $priorite);



// Changer le statut d'une tache

// Vérifier si l'URL contient l'action 'changerStatut'
if (isset($_GET['action']) && $_GET['action'] === 'changerStatut') {

    // Récupérer l'ID de la tache depuis l'URL
    $id = $_GET['id'];

    // Parcourir toutes les taches du tableau $taches
    // Le & devant $tache permet de modifier directement le tableau
    foreach ($taches as &$tache) {

        // Vérifier si l'ID de la tache correspond à l'ID passé dans l'URL
        if ($tache['id'] === $id) {

            // Changer le statut en fonction du statut actuel
            if ($tache['statut'] === 'à faire') {
                $tache['statut'] = 'en cours'; // 'à faire' → 'en cours'
            } elseif ($tache['statut'] === 'en cours') {
                $tache['statut'] = 'terminée'; // 'en cours' → 'terminée'
            } elseif ($tache['statut'] === 'terminée') {
                $tache['statut'] = 'à faire'; // 'terminée' → 'à faire' (boucle)
            }

            // Une fois la tache modifiée, sortir de la boucle
            break;
        }
    }

    // Convertir le tableau mis à jour en JSON pour sauvegarde
    $nouveauJson = json_encode($taches, JSON_PRETTY_PRINT);

    // Écrire le JSON mis à jour dans le fichier projet1.json
    file_put_contents("projet1.json", $nouveauJson);
}




?>

<body>

<div class="card col-6 offset-3 mt-5">
    <div class="card-header h2">Ajouter une tache</div>
    <div class="card-body">

        <form method="post">

            <div class="mb-3">
                <label class="form-label">Titre</label>
                <input  type="text" name="titre" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" required></textarea>

            </div>

            <div class="mb-3">
                <label class="form-label">Priorité</label>
                <select  name="priorite" class="form-select">
                    <option value="basse" >Basse</option>
                    <option value ="moyenne" >Moyenne</option>
                    <option value="haute" >Haute</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Date limite</label>
                <input   type="date" name="date_limite" class="form-control" required>
            </div>

            <button type="submit" name="btnAjout" class="btn btn-primary">
                Ajouter la tâche
            </button>
           

           
        </form>

    </div>
</div>



<!-- Formulaire des taches -->

<h1 class="text-center mt-5">Liste des taches</h1>
<?php foreach ($taches as $key => $tache) : ?>
    <div class="card col-6 offset-3 mt-3">
        <div class="card-header">
            <h2><?= htmlspecialchars($tache['titre']) ?></h2>
        </div>
        <div class="card-body">
            <p><strong>Description:</strong> <?= htmlspecialchars($tache['description']) ?></p>
            <p><strong>Priorité:</strong> <?= htmlspecialchars($tache['priorite']) ?></p>
            
            <p><strong>Statut:</strong> 
                <?php 
                if ($tache['statut'] == 'à faire') {
                    echo '<span class="badge bg-warning text-dark">À faire</span>';
                } elseif ($tache['statut'] == 'en cours') {
                    echo '<span class="badge bg-primary">En cours</span>';
                } else {
                    echo '<span class="badge bg-success">Terminé</span>';
                }
                ?>
            <p><strong>Date de création:</strong> <?= htmlspecialchars($tache['date_creation']) ?></p>
            <p><strong>Date limite:</strong> <?= htmlspecialchars($tache['date_limite']) ?></p>
             
    <a onclick="return confirm('voulez vous supprimmer cette tache ?')" class="btn btn-danger" href="?indice=<?= $key ?>">Supprimer</a>
      <a class="btn btn-info" href="?action=changerStatut&id=<?= $tache['id'] ?>">Changer de statut</a>      
        </div>
    </div>
<?php endforeach; ?>

<h1 class="mb-4">Rechercher une tache</h1>

  <!-- Formulaire de recherche et filtres -->
  <form class="row g-3 mb-3" method="get" action="projet1.php">
    <!-- Recherche -->
    <div class="col-md-4">
      <input type="search" class="form-control" name="mot" placeholder="Mot-clé..." value="<?= htmlspecialchars($mot) ?>">
    </div>

    <!-- Filtre statut -->
    <div class="col-md-3">
      <select class="form-select" name="statut">
        <option value="">-- Statut --</option>
        <option value="à faire" <?= $statut=="à faire"?"selected":"" ?>>À faire</option>
        <option value="en cours" <?= $statut=="en cours"?"selected":"" ?>>En cours</option>
        <option value="terminée" <?= $statut=="terminée"?"selected":"" ?>>Terminée</option>
      </select>
    </div>

    <!-- Filtre priorité -->
    <div class="col-md-3">
      <select class="form-select" name="priorite">
        <option value="">-- Priorité --</option>
        <option value="basse" <?= $priorite=="basse"?"selected":"" ?>>Basse</option>
        <option value="moyenne" <?= $priorite=="moyenne"?"selected":"" ?>>Moyenne</option>
        <option value="haute" <?= $priorite=="haute"?"selected":"" ?>>Haute</option>
      </select>
    </div>

    <!-- Bouton -->
    <div class="col-md-2">
      <button type="submit" class="btn btn-success w-100">
        <i class="bi bi-search"></i> Filtrer
      </button>
    </div>
  </form>

  <!-- Résultats -->
  <?php if (empty($resultats)): ?>
    <div class="alert alert-warning">Aucune tache trouvée.</div>
  <?php else: ?>
    <?php foreach ($resultats as $tache): ?>
      <div class="card mb-2">
        <div class="card-body">
          <h5 class="card-title"><?= htmlspecialchars($tache['titre']) ?></h5>
          <p class="card-text"><?= htmlspecialchars($tache['description']) ?></p>
          <span class="badge bg-info"><?= $tache['statut'] ?></span>
          <span class="badge bg-warning"><?= $tache['priorite'] ?></span>
          <small class="text-muted">Date limite : <?= $tache['date_limite'] ?? "N/A" ?></small>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>



    
</body>
</html>