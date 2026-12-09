<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="La Capsule temporelle : créez et partagez vos souvenirs pour le futur.">
    <title><?= htmlspecialchars($title ?? 'La Capsule temporelle') ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

    <?php require __DIR__ . '/../partials/header.php'; ?>
    
    <main>
        <?php require $view; ?>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>

</body>
</html>