<?php
include 'connexion.php';

$idMarche = (int) $_GET['id'];

if ($idMarche > 0) {

    // Récupérer le chemin de l'image pour la supprimer du disque
    $req = $connexion->prepare("SELECT image FROM marche WHERE idMarche = :id");
    $req->execute([':id' => $idMarche]);
    $marche = $req->fetch();

    if ($marche && !empty($marche['image']) && file_exists($marche['image'])) {
        unlink($marche['image']);
    }

    $requete = "DELETE FROM marche WHERE idMarche = :id";
    $execution = $connexion->prepare($requete);
    $execution->execute([':id' => $idMarche]);

    header("location: index.php?delete=1");
    exit;

} else {
    header("location: index.php");
    exit;
}
?>
