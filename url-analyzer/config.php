<?php
// Configuration de l'application
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Configuration de la base de données (si nécessaire plus tard)
$config = [
    'db' => [
        'host' => 'localhost',
        'dbname' => 'url_analyzer',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4'
    ]
];

// Fonction pour se connecter à la base de données (optionnel pour le moment)
function getDbConnection() {
    global $config;
    
    try {
        $dsn = "mysql:host={$config['db']['host']};dbname={$config['db']['dbname']};charset={$config['db']['charset']}";
        $pdo = new PDO($dsn, $config['db']['username'], $config['db']['password']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        // En production, vous devriez logger cette erreur
        die("Erreur de connexion à la base de données : " . $e->getMessage());
    }
}
?>
