<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titre) ?></title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/admin/produits">Backoffice</a>
            <a class="text-white" href="/">Voir la boutique</a>
        </div>
    </nav>
    <div class="container">
        <?= $contenu ?>
    </div>
</body>
</html>