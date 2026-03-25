<?php
// Détermination du chemin de base (racine vs sous-dossier exercises/)
$base_path = (strpos($_SERVER['PHP_SELF'], '/exercises/') !== false) ? '../' : '';

// Page courante pour la nav active
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' — ' : '' ?>English Practice</title>
    <link rel="stylesheet" href="<?= $base_path ?>css/style.css">
</head>
<body>

<header>
    <div class="header-inner">
        <div class="site-logo">📖</div>
        <div>
            <div class="site-title">English Practice</div>
            <div class="site-subtitle">Exercices d'anglais — 4<sup>ème</sup></div>
        </div>
    </div>
</header>

<nav>
    <ul>
        <li>
            <a href="<?= $base_path ?>index.php"
               <?= ($current_page === 'index') ? 'class="active"' : '' ?>>
               🏠 Accueil
            </a>
        </li>
        <li>
            <a href="<?= $base_path ?>exercises/irregular-verbs.php"
               <?= ($current_page === 'irregular-verbs') ? 'class="active"' : '' ?>>
               🔀 Verbes irréguliers
            </a>
        </li>
        <li>
            <a href="<?= $base_path ?>exercises/vocabulary.php"
               <?= ($current_page === 'vocabulary') ? 'class="active"' : '' ?>>
               💬 Vocabulaire
            </a>
        </li>
        <li>
            <a href="<?= $base_path ?>exercises/grammar.php"
               <?= ($current_page === 'grammar') ? 'class="active"' : '' ?>>
               📝 Grammaire
            </a>
        </li>
        <li>
            <a href="<?= $base_path ?>exercises/translation.php"
               <?= ($current_page === 'translation') ? 'class="active"' : '' ?>>
               🔤 Traduction
            </a>
        </li>
    </ul>
</nav>

<main>
