<?php
$page_title = 'Grammaire';
require_once '../includes/header.php';
require_once '../data/grammar.php';

$questions_json = json_encode($grammar_questions, JSON_UNESCAPED_UNICODE);

$inline_js = <<<JS
    initGrammarWithFilter($questions_json);
JS;
?>

<h1 class="page-title">📝 Grammaire</h1>
<p class="page-subtitle">
    Choisis la bonne réponse parmi les quatre propositions.
</p>

<!-- Filtre par catégorie -->
<div style="display:flex;align-items:center;gap:12px;margin-bottom:18px;flex-wrap:wrap;">
    <label for="grammar-category" style="font-size:.9rem;font-weight:bold;color:#003366;">
        Catégorie :
    </label>
    <select id="grammar-category" style="padding:7px 12px;border:2px solid #dee2e6;border-radius:6px;font-size:.9rem;font-family:inherit;">
        <!-- Rempli dynamiquement par JS -->
    </select>
    <span style="font-size:.82rem;color:#6c757d;"><?= count($grammar_questions) ?> questions au total</span>
</div>

<!-- Score -->
<div class="score-bar">
    <span class="score-label">Score :</span>
    <span id="score-value" class="score-value">0 / 0</span>
    <div class="progress-wrap">
        <div id="progress-bar" class="progress-bar"></div>
    </div>
</div>

<!-- Exercice -->
<div class="card">
    <div style="font-size:.78rem;font-weight:bold;color:#0056b3;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;"
         id="mc-category"></div>
    <div style="font-size:1.15rem;line-height:1.6;color:#212529;margin-bottom:6px;" id="mc-question">
        — Chargement…
    </div>
    <style>.blank { display:inline-block; border-bottom:2px solid #003366; min-width:60px; color:#003366; }</style>

    <div id="choices-container" class="choices"></div>

    <div id="feedback" class="feedback"></div>

    <div class="btn-group">
        <button id="btn-next" class="btn btn-secondary" onclick="nextMC()" style="display:none">
            Question suivante →
        </button>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
