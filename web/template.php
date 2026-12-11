<?php
// ROLA: spoločná šablóna navigácie a HTML rámu.
$messages = [
    'created' => 'Záznam bol pridaný.', 'updated' => 'Záznam bol upravený.',
    'deleted' => 'Záznam bol odstránený.', 'duplicate' => 'Taký názov už existuje.',
    'in_use' => 'Záznam sa používa a nemožno ho odstrániť.', 'invalid' => 'Skontroluj zadané údaje.',
];
?><!doctype html>
<html lang="sk">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?> | Predikčné analýzy</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="css/style.css" rel="stylesheet"></head>
<body>
<nav class="navbar navbar-expand-md navbar-dark fixed-top site-nav"><div class="container"><a class="navbar-brand" href="index.php">Predikčné analýzy</a><button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteMenu" aria-controls="siteMenu" aria-expanded="false" aria-label="Otvoriť menu"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="siteMenu"><ul class="navbar-nav ms-auto">
<li class="nav-item"><a class="nav-link <?= $active === 'index' ? 'active' : '' ?>" href="index.php">Domov</a></li>
<li class="nav-item"><a class="nav-link <?= $active === 'predictions' ? 'active' : '' ?>" href="predictions.php">Zoznam</a></li>
<li class="nav-item"><a class="nav-link <?= $active === 'add' ? 'active' : '' ?>" href="add-prediction.php">Nová predikcia</a></li>
<li class="nav-item"><a class="nav-link <?= $active === 'data' ? 'active' : '' ?>" href="data.php">Databáza</a></li>
<li class="nav-item"><a class="nav-link <?= $active === 'stats' ? 'active' : '' ?>" href="stats.php">Prehľad</a></li>
<li class="nav-item"><a class="nav-link <?= $active === 'contact' ? 'active' : '' ?>" href="contact.php">Kontakt</a></li>
</ul></div></div></nav>
<main class="container py-5"><h1 class="display-6 fw-bold mb-4"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
<?php if (isset($_GET['msg'], $messages[$_GET['msg']])): ?><p class="alert alert-info"><?= htmlspecialchars($messages[$_GET['msg']], ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<?php include $content; ?>
</main><footer class="site-footer py-4"><div class="container d-flex justify-content-between"><span>Ales Jandera</span><span><?= date('Y') ?></span></div></footer><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>