<?php
// ============================================================
// connexion.php - Connexion PostgreSQL
// À MODIFIER : Changez le mot de passe ligne 10
// ============================================================

$host     = 'localhost';
$port     = '5432';
$dbname   = 'marchesBenin';
$user     = 'postgres';
$password = 'azerty';  // ← VOTRE MOT DE PASSE ICI

try {
    $connexion = new PDO(
        "pgsql:host=$host;port=$port;dbname=$dbname",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
