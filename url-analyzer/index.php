<?php
require_once 'config.php';
require_once 'functions.php';

$url = '';
$results = [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $url = filter_input(INPUT_POST, 'url', FILTER_SANITIZE_URL);
    
    if (filter_var($url, FILTER_VALIDATE_URL)) {
        $results = analyzeUrl($url);
        if (empty($results)) {
            $error = "Aucune donnée structurée trouvée sur cette page.";
        }
    } else {
        $error = "Veuillez entrer une URL valide.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analyseur de données structurées</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .container {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        input[type="url"] {
            width: 70%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            padding: 8px 15px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .error {
            color: #dc3545;
            margin: 10px 0;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            background: #e9ecef;
            border-radius: 4px;
            white-space: pre-wrap;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Analyseur de données structurées</h1>
        <p>Entrez l'URL d'une page web pour extraire ses données structurées (JSON-LD, Microdata, etc.)</p>
        
        <form method="POST">
            <div class="form-group">
                <input type="url" name="url" placeholder="https://exemple.com" value="<?php echo htmlspecialchars($url); ?>" required>
                <button type="submit">Analyser</button>
            </div>
        </form>

        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (!empty($results)): ?>
            <h2>Résultats :</h2>
            <div class="result">
                <?php 
                foreach ($results as $item) {
                    echo htmlspecialchars(json_encode($item, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                    echo "\n\n";
                }
                ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
