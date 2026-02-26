<?php
include 'connexion.php';

// Récupérer tous les marchés avec le nom de la ville
$requete = "SELECT m.idMarche, m.nomMarche, m.description, m.capacite,
                   m.adresse, m.telephone, m.image,
                   v.nomVille
            FROM marche m
            LEFT JOIN ville v ON m.idVille = v.idVille
            ORDER BY m.nomMarche ASC";
$execution = $connexion->query($requete);
$marches = $execution->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marchés du Bénin - Liste</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .card { transition: transform 0.2s; border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .card:hover { transform: translateY(-5px); box-shadow: 0 6px 16px rgba(0,0,0,0.15); }
        .card-img-top { height: 200px; object-fit: cover; }
        .badge-capacite { font-size: 0.9rem; }
        .no-image { height: 200px; background: #e9ecef; display: flex; align-items: center; justify-content: center; color: #6c757d; font-size: 3rem; }
    </style>
</head>
<body>

    <div class="fixed-top">
        <?php include('menu.php'); ?>
    </div>

    <div class="container mt-5 pt-5">
        <div class="d-flex justify-content-between align-items-center mb-4 pt-3">
            <h4 class="text-success fw-bold">
                🏪 Liste des Marchés du Bénin
                <span class="badge bg-success ms-2"><?php echo count($marches); ?></span>
            </h4>
            <a href="create.php" class="btn btn-success">
                ➕ Ajouter un Marché
            </a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                ✅ Marché ajouté avec succès !
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['delete'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                🗑️ Marché supprimé avec succès !
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (count($marches) > 0): ?>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php foreach ($marches as $marche): ?>
                <div class="col">
                    <div class="card h-100">
                        <?php if (!empty($marche['image']) && file_exists($marche['image'])): ?>
                            <img src="<?php echo htmlspecialchars($marche['image']); ?>"
                                 class="card-img-top" alt="<?php echo htmlspecialchars($marche['nommarche']); ?>">
                        <?php else: ?>
                            <div class="no-image rounded-top">🏪</div>
                        <?php endif; ?>

                        <div class="card-body">
                            <h5 class="card-title text-success fw-bold">
                                <?php echo htmlspecialchars($marche['nommarche']); ?>
                            </h5>

                            <?php if (!empty($marche['nomville'])): ?>
                                <p class="text-muted small mb-1">
                                    📍 <?php echo htmlspecialchars($marche['nomville']); ?>
                                </p>
                            <?php endif; ?>

                            <?php if (!empty($marche['description'])): ?>
                                <p class="card-text text-secondary small">
                                    <?php echo htmlspecialchars(mb_substr($marche['description'], 0, 100)) . (mb_strlen($marche['description']) > 100 ? '...' : ''); ?>
                                </p>
                            <?php endif; ?>

                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="badge bg-warning text-dark badge-capacite">
                                    Capacité : <?php echo number_format($marche['capacite'], 0, ',', ' '); ?> places
                                </span>
                                <?php if (!empty($marche['telephone'])): ?>
                                    <small class="text-muted">📞 <?php echo htmlspecialchars($marche['telephone']); ?></small>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($marche['adresse'])): ?>
                                <p class="card-text mt-2 small text-muted">
                                    🏠 <?php echo htmlspecialchars($marche['adresse']); ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="card-footer bg-transparent border-0 pb-3">
                            <a href="supprimer_marche.php?id=<?php echo $marche['idmarche']; ?>"
                               class="btn btn-outline-danger btn-sm w-100"
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce marché ?')">
                                🗑️ Supprimer
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center py-5">
                <h5>Aucun marché enregistré pour le moment.</h5>
                <a href="create.php" class="btn btn-success mt-2">Ajouter le premier marché</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
