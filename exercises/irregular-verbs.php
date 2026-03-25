<?php
$page_title = 'Verbes irréguliers';
require_once '../includes/header.php';
require_once '../data/irregular_verbs.php';

$verbs_json = json_encode($irregular_verbs, JSON_UNESCAPED_UNICODE);

$inline_js = <<<JS
    initVerbExercise($verbs_json);
JS;
?>

<h1 class="page-title">🔀 Verbes irréguliers</h1>
<p class="page-subtitle">
    Tape le prétérit et le participe passé du verbe affiché. Appuie sur <kbd>Entrée</kbd> pour valider.
</p>

<!-- Onglets : Exercice / Liste complète -->
<div class="tabs">
    <button class="tab-btn active" onclick="switchTab('tab-exercise', this)">Exercice</button>
    <button class="tab-btn"       onclick="switchTab('tab-list', this)">Liste complète</button>
</div>

<!-- ── EXERCICE ── -->
<div id="tab-exercise" class="tab-panel active">

    <div class="score-bar">
        <span class="score-label">Score :</span>
        <span id="score-value" class="score-value">0 / 0</span>
        <div class="progress-wrap">
            <div id="progress-bar" class="progress-bar"></div>
        </div>
        <button class="btn btn-secondary" onclick="Score.reset(); verbQueue=shuffleAll(); verbIndex=0; showVerb();" style="font-size:.8rem;padding:5px 12px;">Réinitialiser</button>
    </div>

    <div class="exercise-box">
        <div class="exercise-question" id="verb-infinitive">—</div>
        <div class="exercise-translation" id="verb-french"></div>
        <p class="exercise-hint">Complète les formes manquantes :</p>

        <div style="max-width:460px;margin:0 auto;">
            <div class="input-row">
                <label for="input-past-simple">Prétérit :</label>
                <input type="text" id="input-past-simple" placeholder="ex: went" autocomplete="off" spellcheck="false">
            </div>
            <div class="input-row">
                <label for="input-past-participle">Participe passé :</label>
                <input type="text" id="input-past-participle" placeholder="ex: gone" autocomplete="off" spellcheck="false">
            </div>
        </div>

        <div id="feedback" class="feedback"></div>

        <div class="btn-group">
            <button id="btn-check" class="btn btn-primary" onclick="checkVerb()">Vérifier ✓</button>
            <button id="btn-next"  class="btn btn-secondary" onclick="nextVerb()" style="display:none">Suivant →</button>
        </div>
    </div>

</div>

<!-- ── LISTE COMPLÈTE ── -->
<div id="tab-list" class="tab-panel">
    <p style="font-size:.88rem;color:#6c757d;margin-bottom:14px;">
        <?= count($irregular_verbs) ?> verbes irréguliers à connaître.
    </p>
    <div style="overflow-x:auto;">
    <table class="verb-table">
        <thead>
            <tr>
                <th>Infinitif</th>
                <th>Prétérit</th>
                <th>Participe passé</th>
                <th>Traduction</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($irregular_verbs as $v): ?>
            <tr>
                <td><?= htmlspecialchars($v['infinitive']) ?></td>
                <td><?= htmlspecialchars($v['past_simple']) ?></td>
                <td><?= htmlspecialchars($v['past_participle']) ?></td>
                <td style="color:#6c757d;font-size:.88rem;"><?= htmlspecialchars($v['french']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>

<script>
function switchTab(id, btn) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    btn.classList.add('active');
}
function shuffleAll() {
    const arr = <?= $verbs_json ?>;
    for (let i = arr.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [arr[i], arr[j]] = [arr[j], arr[i]];
    }
    return arr;
}
</script>

<?php require_once '../includes/footer.php'; ?>
