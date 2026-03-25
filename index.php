<?php
$page_title = 'Accueil';
require_once 'includes/header.php';

// Petits comptages
require_once 'data/irregular_verbs.php';
require_once 'data/vocabulary.php';
require_once 'data/grammar.php';
require_once 'data/translation.php';

$nb_verbs   = count($irregular_verbs);
$nb_words   = array_sum(array_map(fn($t) => count($t['words']), $vocabulary));
$nb_grammar = count($grammar_questions);
$nb_transl  = count($translation_questions);
?>

<h1 class="page-title">Bienvenue !</h1>
<p class="page-subtitle">Choisis un exercice pour commencer à pratiquer ton anglais.</p>

<div class="stats-grid">
    <div class="stat-box">
        <div class="stat-number"><?= $nb_verbs ?></div>
        <div class="stat-label">Verbes irréguliers</div>
    </div>
    <div class="stat-box">
        <div class="stat-number"><?= $nb_words ?></div>
        <div class="stat-label">Mots de vocabulaire</div>
    </div>
    <div class="stat-box">
        <div class="stat-number"><?= $nb_grammar + $nb_transl ?></div>
        <div class="stat-label">Exercices de grammaire &amp; traduction</div>
    </div>
</div>

<div class="card-grid">

    <a href="exercises/irregular-verbs.php" class="category-card">
        <span class="icon">🔀</span>
        <h3>Verbes irréguliers</h3>
        <p>Entraîne-toi à conjuguer les <?= $nb_verbs ?> verbes irréguliers essentiels.</p>
    </a>

    <a href="exercises/vocabulary.php" class="category-card">
        <span class="icon">💬</span>
        <h3>Vocabulaire</h3>
        <p>Apprends <?= $nb_words ?> mots classés par thèmes (animaux, école, maison…).</p>
    </a>

    <a href="exercises/grammar.php" class="category-card">
        <span class="icon">📝</span>
        <h3>Grammaire</h3>
        <p><?= $nb_grammar ?> questions sur le présent, le passé, les modaux et plus encore.</p>
    </a>

    <a href="exercises/translation.php" class="category-card">
        <span class="icon">🔤</span>
        <h3>Traduction</h3>
        <p><?= $nb_transl ?> phrases françaises à traduire en anglais (QCM).</p>
    </a>

</div>

<div class="card" style="margin-top:28px;">
    <strong>💡 Conseils pour bien travailler :</strong>
    <ul style="margin-top:10px; padding-left:20px; color:#495057; font-size:.9rem; line-height:2;">
        <li>Commence par les <strong>verbes irréguliers</strong> — ils sont très importants en 4ème.</li>
        <li>Fais au moins <strong>10 exercices par jour</strong> pour bien mémoriser.</li>
        <li>Lis les <strong>explications</strong> quand tu te trompes, elles t'aident à comprendre la règle.</li>
        <li>Utilise la touche <strong>Entrée</strong> pour valider ou passer à la question suivante.</li>
    </ul>
</div>

<?php require_once 'includes/footer.php'; ?>
