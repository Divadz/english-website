<?php
$grammar_questions = [

    // --- PRESENT SIMPLE ---
    [
        'category'    => 'Présent simple',
        'question'    => 'She ___ to school every day.',
        'choices'     => ['go', 'goes', 'is going', 'went'],
        'answer'      => 1,
        'explanation' => 'Avec "she/he/it", on ajoute -s au présent simple : "goes".',
    ],
    [
        'category'    => 'Présent simple',
        'question'    => 'They ___ football every weekend.',
        'choices'     => ['plays', 'is playing', 'play', 'played'],
        'answer'      => 2,
        'explanation' => 'Avec "they", le verbe reste à l\'infinitif sans -s : "play".',
    ],
    [
        'category'    => 'Présent simple',
        'question'    => '___ he like pizza?',
        'choices'     => ['Do', 'Does', 'Is', 'Has'],
        'answer'      => 1,
        'explanation' => 'Pour former une question au présent simple avec "he", on utilise "Does".',
    ],
    [
        'category'    => 'Présent simple',
        'question'    => 'She ___ speak Chinese.',
        'choices'     => ['don\'t', 'doesn\'t', 'isn\'t', 'hasn\'t'],
        'answer'      => 1,
        'explanation' => 'La forme négative avec "she" est "doesn\'t" + verbe à l\'infinitif.',
    ],
    [
        'category'    => 'Présent simple',
        'question'    => 'My parents ___ in Paris.',
        'choices'     => ['lives', 'is living', 'live', 'lived'],
        'answer'      => 2,
        'explanation' => '"My parents" est un sujet pluriel : on utilise "live" sans -s.',
    ],

    // --- PRESENT CONTINUOUS ---
    [
        'category'    => 'Présent continu',
        'question'    => 'Look! She ___ outside.',
        'choices'     => ['runs', 'run', 'is running', 'was running'],
        'answer'      => 2,
        'explanation' => '"Look!" indique une action en cours maintenant → présent continu "is running".',
    ],
    [
        'category'    => 'Présent continu',
        'question'    => 'We ___ a film right now.',
        'choices'     => ['watch', 'are watching', 'watches', 'watched'],
        'answer'      => 1,
        'explanation' => '"Right now" indique que l\'action se passe en ce moment → "are watching".',
    ],
    [
        'category'    => 'Présent continu',
        'question'    => '___ you listening to me?',
        'choices'     => ['Do', 'Does', 'Are', 'Is'],
        'answer'      => 2,
        'explanation' => 'La question au présent continu avec "you" commence par "Are".',
    ],
    [
        'category'    => 'Présent continu',
        'question'    => 'He ___ his homework at the moment.',
        'choices'     => ['does', 'do', 'is doing', 'are doing'],
        'answer'      => 2,
        'explanation' => '"At the moment" → présent continu. Avec "he" : "is doing".',
    ],

    // --- PAST SIMPLE ---
    [
        'category'    => 'Passé simple',
        'question'    => 'Yesterday, I ___ to the cinema.',
        'choices'     => ['go', 'goes', 'went', 'gone'],
        'answer'      => 2,
        'explanation' => '"Yesterday" indique le passé. "Go" est irrégulier : went.',
    ],
    [
        'category'    => 'Passé simple',
        'question'    => 'She ___ a letter last week.',
        'choices'     => ['write', 'writes', 'written', 'wrote'],
        'answer'      => 3,
        'explanation' => '"Last week" → passé. "Write" est irrégulier : wrote.',
    ],
    [
        'category'    => 'Passé simple',
        'question'    => '___ you see the match last night?',
        'choices'     => ['Do', 'Does', 'Did', 'Have'],
        'answer'      => 2,
        'explanation' => 'Pour les questions au passé simple, on utilise "Did" + infinitif.',
    ],
    [
        'category'    => 'Passé simple',
        'question'    => 'They ___ not come to the party.',
        'choices'     => ['do', 'does', 'did', 'have'],
        'answer'      => 2,
        'explanation' => 'La forme négative au passé simple est "did not" (didn\'t) + infinitif.',
    ],
    [
        'category'    => 'Passé simple',
        'question'    => 'I ___ very tired after school.',
        'choices'     => ['am', 'is', 'are', 'was'],
        'answer'      => 3,
        'explanation' => 'Au passé, "be" devient "was" avec "I".',
    ],

    // --- MODAUX ---
    [
        'category'    => 'Modaux (can/must/should)',
        'question'    => 'She ___ swim very well. She is a champion!',
        'choices'     => ['can', 'must', 'should', 'have to'],
        'answer'      => 0,
        'explanation' => '"Can" exprime une capacité / une aptitude.',
    ],
    [
        'category'    => 'Modaux (can/must/should)',
        'question'    => 'You ___ be quiet in the library.',
        'choices'     => ['can', 'must', 'should', 'could'],
        'answer'      => 1,
        'explanation' => '"Must" exprime une obligation stricte.',
    ],
    [
        'category'    => 'Modaux (can/must/should)',
        'question'    => 'You look tired. You ___ go to bed early.',
        'choices'     => ['must', 'can', 'should', 'will'],
        'answer'      => 2,
        'explanation' => '"Should" exprime un conseil.',
    ],
    [
        'category'    => 'Modaux (can/must/should)',
        'question'    => 'I ___ not speak Japanese. It\'s too difficult.',
        'choices'     => ['must', 'should', 'can', 'will'],
        'answer'      => 2,
        'explanation' => '"Can\'t" (cannot) indique l\'incapacité.',
    ],
    [
        'category'    => 'Modaux (can/must/should)',
        'question'    => 'Students ___ wear a uniform at this school.',
        'choices'     => ['can', 'have to', 'should', 'could'],
        'answer'      => 1,
        'explanation' => '"Have to" exprime une obligation (règle extérieure).',
    ],

    // --- ARTICLES ---
    [
        'category'    => 'Articles (a / an / the)',
        'question'    => 'I have ___ dog.',
        'choices'     => ['a', 'an', 'the', '—'],
        'answer'      => 0,
        'explanation' => '"A" s\'utilise devant un nom singulier commençant par une consonne.',
    ],
    [
        'category'    => 'Articles (a / an / the)',
        'question'    => 'She is ___ honest person.',
        'choices'     => ['a', 'an', 'the', '—'],
        'answer'      => 1,
        'explanation' => '"An" s\'utilise devant un son voyelle. "Honest" se prononce [ɒnɪst] → son voyelle.',
    ],
    [
        'category'    => 'Articles (a / an / the)',
        'question'    => '___ sun rises in the east.',
        'choices'     => ['A', 'An', 'The', '—'],
        'answer'      => 2,
        'explanation' => '"The" s\'utilise pour quelque chose d\'unique ou déjà mentionné.',
    ],
    [
        'category'    => 'Articles (a / an / the)',
        'question'    => 'I like ___ music.',
        'choices'     => ['a', 'an', 'the', '—'],
        'answer'      => 3,
        'explanation' => 'Avec les noms de matières ou d\'activités en général, on n\'utilise pas d\'article.',
    ],

    // --- COMPARATIFS / SUPERLATIFS ---
    [
        'category'    => 'Comparatifs',
        'question'    => 'Tom is ___ than his brother.',
        'choices'     => ['tall', 'more tall', 'taller', 'tallest'],
        'answer'      => 2,
        'explanation' => 'Les adjectifs courts forment le comparatif avec -er : "taller".',
    ],
    [
        'category'    => 'Comparatifs',
        'question'    => 'This film is ___ interesting than the book.',
        'choices'     => ['more', 'most', 'very', 'much'],
        'answer'      => 0,
        'explanation' => 'Les adjectifs longs forment le comparatif avec "more" : "more interesting".',
    ],
    [
        'category'    => 'Superlatifs',
        'question'    => 'She is ___ girl in the class.',
        'choices'     => ['the tall', 'the taller', 'the tallest', 'most tall'],
        'answer'      => 2,
        'explanation' => 'Le superlatif des adjectifs courts : "the + adjectif + -est".',
    ],
    [
        'category'    => 'Superlatifs',
        'question'    => 'This is ___ interesting book I\'ve ever read.',
        'choices'     => ['the most', 'the more', 'most', 'more'],
        'answer'      => 0,
        'explanation' => 'Le superlatif des adjectifs longs : "the most + adjectif".',
    ],

    // --- FUTUR ---
    [
        'category'    => 'Futur (will / going to)',
        'question'    => 'Look at those clouds! It ___ rain.',
        'choices'     => ['will', 'is going to', 'rains', 'rained'],
        'answer'      => 1,
        'explanation' => 'On utilise "going to" pour une prévision basée sur ce qu\'on voit (les nuages).',
    ],
    [
        'category'    => 'Futur (will / going to)',
        'question'    => 'I promise I ___ help you tomorrow.',
        'choices'     => ['am going to', 'will', 'am', 'would'],
        'answer'      => 1,
        'explanation' => '"Will" s\'utilise pour une promesse ou une décision spontanée.',
    ],
    [
        'category'    => 'Futur (will / going to)',
        'question'    => 'We ___ visit our grandparents this summer. (plan décidé)',
        'choices'     => ['will', 'are going to', 'visit', 'visited'],
        'answer'      => 1,
        'explanation' => '"Going to" s\'utilise pour un plan déjà décidé.',
    ],

    // --- PRÉPOSITIONS ---
    [
        'category'    => 'Prépositions de temps',
        'question'    => 'I was born ___ July.',
        'choices'     => ['in', 'on', 'at', 'by'],
        'answer'      => 0,
        'explanation' => '"In" s\'utilise avec les mois et les années.',
    ],
    [
        'category'    => 'Prépositions de temps',
        'question'    => 'The lesson starts ___ 9 o\'clock.',
        'choices'     => ['in', 'on', 'at', 'by'],
        'answer'      => 2,
        'explanation' => '"At" s\'utilise avec les heures précises.',
    ],
    [
        'category'    => 'Prépositions de temps',
        'question'    => 'We go swimming ___ Saturdays.',
        'choices'     => ['in', 'on', 'at', 'by'],
        'answer'      => 1,
        'explanation' => '"On" s\'utilise avec les jours de la semaine.',
    ],

    // --- PRESENT PERFECT ---
    [
        'category'    => 'Present perfect',
        'question'    => 'I ___ never been to London.',
        'choices'     => ['have', 'has', 'had', 'did'],
        'answer'      => 0,
        'explanation' => 'Le present perfect avec "I" → "have" + participe passé.',
    ],
    [
        'category'    => 'Present perfect',
        'question'    => 'She ___ already finished her homework.',
        'choices'     => ['have', 'has', 'had', 'did'],
        'answer'      => 1,
        'explanation' => 'Le present perfect avec "she" → "has" + participe passé.',
    ],
    [
        'category'    => 'Present perfect',
        'question'    => '___ you ever eaten sushi?',
        'choices'     => ['Did', 'Have', 'Are', 'Do'],
        'answer'      => 1,
        'explanation' => 'Question au present perfect avec "you" → "Have you ever...".',
    ],
];
