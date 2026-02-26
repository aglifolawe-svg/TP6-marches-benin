<?php
include 'connexion.php';

if (isset($_POST['submit'])) {

    // Récupération et sécurisation des données
    $nomMarche   = trim($_POST['nomMarche']);
    $description = trim($_POST['description']);
    $capacite    = (int) $_POST['capacite'];
    $adresse     = trim($_POST['adresse']);
    $telephone   = trim($_POST['telephone']);
    $idVille     = !empty($_POST['idVille']) ? (int) $_POST['idVille'] : null;

    // Gestion de l'image
    $chemin = null;
    if (!empty($_FILES['image']['name'])) {
        $extension     = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $tabExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($extension, $tabExtensions)) {
            $nomFichier   = uniqid() . '.' . $extension;
            $chemin       = 'image/' . $nomFichier;
            $fichierTemp  = $_FILES['image']['tmp_name'];
            move_uploaded_file($fichierTemp, $chemin);
        }
    }

    // Vérification des champs obligatoires
    if (!empty($nomMarche) && $capacite > 0) {

        $requete = "INSERT INTO marche (nomMarche, description, capacite, adresse, telephone, image, idVille)
                    VALUES (:nomMarche, :description, :capacite, :adresse, :telephone, :image, :idVille)";
        $execution = $connexion->prepare($requete);
        $execution->execute([
            ':nomMarche'   => $nomMarche,
            ':description' => !empty($description) ? $description : null,
            ':capacite'    => $capacite,
            ':adresse'     => !empty($adresse) ? $adresse : null,
            ':telephone'   => !empty($telephone) ? $telephone : null,
            ':image'       => $chemin,
            ':idVille'     => $idVille
        ]);

        header("location: index.php?success=1");
        exit;

    } else {
        header("location: create.php?error=1");
        exit;
    }
}

// Récupérer les villes pour le select
$req_villes = "SELECT idVille, nomVille FROM ville ORDER BY nomVille ASC";
$res_villes = $connexion->query($req_villes)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marchés du Bénin - Ajouter</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
    </style>
</head>
<body>

    <div class="fixed-top">
        <?php include('menu.php'); ?>
    </div>

    <div class="container mt-5 pt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0 mt-3">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0 fw-bold">➕ Ajouter un nouveau Marché</h5>
                    </div>
                    <div class="card-body p-4">

                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                ❌ Une erreur est survenue. Veuillez vérifier les champs obligatoires.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="create.php" method="post" enctype="multipart/form-data">

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nom du marché <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nomMarche"
                                       placeholder="Nom du marché" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="description" rows="3"
                                          placeholder="Nom du groupe"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Capacité du marché <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="capacite"
                                       placeholder="Capacité du marché" min="1" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Adresse</label>
                                <input type="text" class="form-control" name="adresse"
                                       placeholder="Adresse">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Téléphone</label>
                                <input type="text" class="form-control" name="telephone"
                                       placeholder="Téléphone">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Ville</label>
                                <select class="form-select" name="idVille">
                                    <option value="">--- Choisir une ville ---</option>
                                    <?php foreach ($res_villes as $ville): ?>
                                        <option value="<?php echo $ville['idville']; ?>">
                                            <?php echo htmlspecialchars($ville['nomville']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Image</label>
                                <input type="file" class="form-control" name="image"
                                       accept=".jpg,.jpeg,.png,.gif">
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="index.php" class="btn btn-secondary">Annuler</a>
                                <button type="submit" class="btn btn-success" name="submit">
                                    Enregistrer
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
