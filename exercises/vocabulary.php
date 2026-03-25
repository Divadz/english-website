<?php
$page_title = 'Vocabulaire';
require_once '../includes/header.php';
require_once '../data/vocabulary.php';

$vocab_json      = json_encode($vocabulary, JSON_UNESCAPED_UNICODE);
$first_theme_key = array_key_first($vocabulary);

$inline_js = <<<JS
    initVocabExercise($vocab_json, '{$first_theme_key}');
JS;
?>

<h1 class="page-title">💬 Vocabulaire</h1>
<p class="page-subtitle">
    Tape la traduction anglaise du mot ou de l'expression affiché(e) en français.
</p>

<!-- Sélecteur de thème -->
<div class="theme-selector">
<?php foreach ($vocabulary as $key => $theme): ?>
    <button class="theme-btn <?= ($key === $first_theme_key) ? 'active' : '' ?>"
            data-theme="<?= htmlspecialchars($key) ?>"
            onclick="loadTheme('<?= htmlspecialchars($key) ?>')">
        <?= $theme['icon'] ?> <?= htmlspecialchars($theme['label']) ?>
        <span class="badge"><?= count($theme['words']) ?></span>
    </button>
<?php endforeach; ?>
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
<div class="exercise-box">
    <div class="exercise-hint">Comment dit-on en anglais ?</div>
    <div class="exercise-question" id="vocab-french">—</div>
    <div class="exercise-translation" id="vocab-hint"></div>

    <div style="max-width:380px;margin:16px auto 0;">
        <div class="input-row">
            <label for="input-vocab">Réponse :</label>
            <input type="text" id="input-vocab" placeholder="Tape ta réponse ici…"
                   autocomplete="off" spellcheck="false">
        </div>
    </div>

    <div id="feedback" class="feedback"></div>

    <div class="btn-group">
        <button id="btn-check" class="btn btn-primary"    onclick="checkVocab()">Vérifier ✓</button>
        <button id="btn-next"  class="btn btn-secondary"  onclick="nextVocab()" style="display:none">Suivant →</button>
    </div>
</div>

<p style="font-size:.82rem;color:#6c757d;margin-top:8px;text-align:center;">
    💡 Les articles (a, an, the) sont optionnels — l'essentiel est le mot lui-même.
</p>

<?php require_once '../includes/footer.php'; ?>
