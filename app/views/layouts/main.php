<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>App</title>
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
<div class="container">
    <?php if (!empty($_SESSION['labUser'])): ?>
        <div class="nav">Bonjour, <?= e($_SESSION['labUser']['prenom']) ?></div>
    <?php endif; ?>
    <?php include $content; ?>
</div>
</body>
</html>
