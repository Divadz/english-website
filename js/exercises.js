/* =====================================================
   English Practice – Logique des exercices
   ===================================================== */

'use strict';

// ── Utilitaires ──────────────────────────────────────

function shuffle(arr) {
    const a = [...arr];
    for (let i = a.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [a[i], a[j]] = [a[j], a[i]];
    }
    return a;
}

/**
 * Normalise une chaîne : minuscules, espaces multiples réduits, trim.
 * On enlève également les articles en début de chaîne (a, an, the).
 */
function normalize(str) {
    return str.trim().toLowerCase()
              .replace(/\s+/g, ' ')
              .replace(/^(a |an |the )/, '');
}

/**
 * Vérifie si `input` correspond à l'une des réponses acceptées.
 * Les réponses multiples sont séparées par " / " ou "/".
 */
function checkAny(input, correct) {
    const normalInput = normalize(input);
    return correct.split('/').map(s => normalize(s.trim())).includes(normalInput);
}

// ── Gestion du score ─────────────────────────────────

const Score = {
    correct: 0,
    total:   0,

    add(isCorrect) {
        this.total++;
        if (isCorrect) this.correct++;
        this.render();
    },

    reset() {
        this.correct = 0;
        this.total   = 0;
        this.render();
    },

    render() {
        const el = document.getElementById('score-value');
        const pb = document.getElementById('progress-bar');
        if (el) el.textContent = `${this.correct} / ${this.total}`;
        if (pb) {
            const pct = this.total > 0 ? Math.round((this.correct / this.total) * 100) : 0;
            pb.style.width = pct + '%';
        }
    }
};

// ══════════════════════════════════════════════════════
//  EXERCICE 1 : Verbes irréguliers
// ══════════════════════════════════════════════════════

let verbQueue = [];
let verbIndex = 0;

function initVerbExercise(verbs) {
    verbQueue = shuffle(verbs);
    verbIndex = 0;
    Score.reset();
    showVerb();
}

function showVerb() {
    if (verbIndex >= verbQueue.length) {
        verbQueue = shuffle(verbQueue);
        verbIndex = 0;
    }
    const v = verbQueue[verbIndex];

    document.getElementById('verb-infinitive').textContent  = v.infinitive;
    document.getElementById('verb-french').textContent      = '(' + v.french + ')';
    document.getElementById('input-past-simple').value      = '';
    document.getElementById('input-past-participle').value  = '';
    document.getElementById('input-past-simple').classList.remove('correct','incorrect');
    document.getElementById('input-past-participle').classList.remove('correct','incorrect');

    hideFeedback();
    document.getElementById('btn-check').style.display  = '';
    document.getElementById('btn-next').style.display   = 'none';
    document.getElementById('input-past-simple').focus();
}

function checkVerb() {
    const v        = verbQueue[verbIndex];
    const ps_val   = document.getElementById('input-past-simple').value;
    const pp_val   = document.getElementById('input-past-participle').value;
    const ps_ok    = checkAny(ps_val, v.past_simple);
    const pp_ok    = checkAny(pp_val, v.past_participle);
    const allOk    = ps_ok && pp_ok;

    document.getElementById('input-past-simple').classList.add(ps_ok ? 'correct' : 'incorrect');
    document.getElementById('input-past-participle').classList.add(pp_ok ? 'correct' : 'incorrect');

    Score.add(allOk);

    if (allOk) {
        showFeedback('correct', '✔ Bravo ! Les deux formes sont correctes.');
    } else {
        let msg = '✘ ';
        if (!ps_ok) msg += `Prétérit : <strong>${v.past_simple}</strong>. `;
        if (!pp_ok) msg += `Participe passé : <strong>${v.past_participle}</strong>.`;
        showFeedback('incorrect', msg);
    }

    document.getElementById('btn-check').style.display = 'none';
    document.getElementById('btn-next').style.display  = '';
}

function nextVerb() {
    verbIndex++;
    showVerb();
}

// ══════════════════════════════════════════════════════
//  EXERCICE 2 : Vocabulaire
// ══════════════════════════════════════════════════════

let vocabQueue  = [];
let vocabIndex  = 0;
let currentVocabData = {};

function initVocabExercise(data, themeKey) {
    currentVocabData = data;
    loadTheme(themeKey || Object.keys(data)[0]);
}

function loadTheme(themeKey) {
    const theme = currentVocabData[themeKey];
    if (!theme) return;

    // Mettre à jour les boutons
    document.querySelectorAll('.theme-btn').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.theme === themeKey);
    });

    vocabQueue = shuffle(theme.words);
    vocabIndex = 0;
    Score.reset();
    showVocab();
}

function showVocab() {
    if (vocabIndex >= vocabQueue.length) {
        vocabQueue = shuffle(vocabQueue);
        vocabIndex = 0;
    }
    const w = vocabQueue[vocabIndex];

    document.getElementById('vocab-french').textContent   = w.french;
    document.getElementById('vocab-hint').textContent     = 'Indice : ' + w.hint;
    document.getElementById('input-vocab').value          = '';
    document.getElementById('input-vocab').classList.remove('correct', 'incorrect');

    hideFeedback();
    document.getElementById('btn-check').style.display = '';
    document.getElementById('btn-next').style.display  = 'none';
    document.getElementById('input-vocab').focus();
}

function checkVocab() {
    const w    = vocabQueue[vocabIndex];
    const val  = document.getElementById('input-vocab').value;
    const ok   = checkAny(val, w.english);

    document.getElementById('input-vocab').classList.add(ok ? 'correct' : 'incorrect');
    Score.add(ok);

    if (ok) {
        showFeedback('correct', '✔ Correct ! <strong>' + w.hint + '</strong>');
    } else {
        showFeedback('incorrect', '✘ La bonne réponse était : <strong>' + w.hint + '</strong>');
    }

    document.getElementById('btn-check').style.display = 'none';
    document.getElementById('btn-next').style.display  = '';
}

function nextVocab() {
    vocabIndex++;
    showVocab();
}

// ══════════════════════════════════════════════════════
//  EXERCICE 3 & 4 : QCM (Grammaire & Traduction)
// ══════════════════════════════════════════════════════

let mcQueue  = [];
let mcIndex  = 0;
let mcAnswered = false;

function initMCExercise(questions, filterFn) {
    mcQueue = shuffle(filterFn ? questions.filter(filterFn) : questions);
    mcIndex = 0;
    Score.reset();
    showMC();
}

function showMC() {
    if (mcIndex >= mcQueue.length) {
        mcQueue = shuffle(mcQueue);
        mcIndex = 0;
    }
    const q = mcQueue[mcIndex];
    mcAnswered = false;

    // Question
    const qEl = document.getElementById('mc-question');
    if (qEl) qEl.innerHTML = q.question
        ? q.question.replace(/_+/g, '<span class="blank">___</span>')
        : '';

    // Pour la traduction : afficher la phrase française
    const frEl = document.getElementById('mc-french');
    if (frEl) frEl.textContent = q.french || '';

    // Catégorie
    const catEl = document.getElementById('mc-category');
    if (catEl) catEl.textContent = q.category || '';

    // Choix
    const container = document.getElementById('choices-container');
    container.innerHTML = '';
    q.choices.forEach((choice, idx) => {
        const btn = document.createElement('button');
        btn.className   = 'choice-btn';
        btn.textContent = choice;
        btn.dataset.idx = idx;
        btn.addEventListener('click', () => selectChoice(idx));
        container.appendChild(btn);
    });

    hideFeedback();
    document.getElementById('btn-next').style.display = 'none';
}

function selectChoice(idx) {
    if (mcAnswered) return;
    mcAnswered = true;

    const q    = mcQueue[mcIndex];
    const ok   = idx === q.answer;
    const btns = document.querySelectorAll('.choice-btn');

    btns.forEach(btn => {
        btn.disabled = true;
        const i = parseInt(btn.dataset.idx);
        if (i === q.answer) btn.classList.add('correct');
        else if (i === idx && !ok) btn.classList.add('incorrect');
    });

    Score.add(ok);

    if (ok) {
        showFeedback('correct', '✔ Bonne réponse ! ' + (q.explanation || ''));
    } else {
        showFeedback('incorrect', '✘ ' + (q.explanation || 'La réponse correcte est : <strong>' + q.choices[q.answer] + '</strong>.'));
    }

    document.getElementById('btn-next').style.display = '';
}

function nextMC() {
    mcIndex++;
    showMC();
}

// ── Filtrage par catégorie (grammaire) ───────────────

let allGrammarQuestions = [];

function initGrammarWithFilter(questions) {
    allGrammarQuestions = questions;

    // Construire la liste unique de catégories
    const cats = [...new Set(questions.map(q => q.category))];
    const sel  = document.getElementById('grammar-category');
    if (!sel) return;

    sel.innerHTML = '<option value="">Toutes les catégories</option>';
    cats.forEach(c => {
        const opt       = document.createElement('option');
        opt.value       = c;
        opt.textContent = c;
        sel.appendChild(opt);
    });

    sel.addEventListener('change', () => {
        const cat = sel.value;
        mcQueue = shuffle(cat ? questions.filter(q => q.category === cat) : questions);
        mcIndex = 0;
        Score.reset();
        showMC();
    });

    initMCExercise(questions);
}

// ── Utilitaires UI ────────────────────────────────────

function showFeedback(type, html) {
    const el = document.getElementById('feedback');
    if (!el) return;
    el.className   = 'feedback show ' + type;
    el.innerHTML   = html;
}

function hideFeedback() {
    const el = document.getElementById('feedback');
    if (el) { el.className = 'feedback'; el.innerHTML = ''; }
}

// Soumettre avec Entrée sur les champs texte
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        const checkBtn = document.getElementById('btn-check');
        const nextBtn  = document.getElementById('btn-next');
        if (checkBtn && checkBtn.style.display !== 'none') checkBtn.click();
        else if (nextBtn && nextBtn.style.display !== 'none') nextBtn.click();
    }
});
