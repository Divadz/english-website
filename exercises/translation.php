<?php
$page_title = 'Traduction';
require_once '../includes/header.php';
require_once '../data/translation.php';

$questions_json = json_encode($translation_questions, JSON_UNESCAPED_UNICODE);

$inline_js = <<<JS
    initMCExercise($questions_json);
JS;
?>

<h1 class="page-title">🔤 Traduction</h1>
<p class="page-subtitle">
    Lis la phrase en français et choisis sa traduction correcte en anglais.
</p>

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

    <!-- Phrase française -->
    <div style="background:#fff3cd;border:1px solid #ffeeba;border-radius:6px;padding:14px 18px;margin-bottom:18px;">
        <span style="font-size:.78rem;font-weight:bold;color:#856404;text-transform:uppercase;letter-spacing:.5px;">
            🇫🇷 Phrase à traduire
        </span>
        <div style="font-size:1.2rem;color:#212529;margin-top:6px;font-weight:bold;" id="mc-french">
            — Chargement…
        </div>
    </div>

    <!-- Choix -->
    <p style="font-size:.88rem;color:#6c757d;margin-bottom:10px;">Quelle est la traduction correcte ?</p>
    <div id="choices-container" class="choices"></div>
    <div id="mc-question" style="display:none;"></div>

    <div id="feedback" class="feedback"></div>

    <div class="btn-group">
        <button id="btn-next" class="btn btn-secondary" onclick="nextMC()" style="display:none">
            Phrase suivante →
        </button>
    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
