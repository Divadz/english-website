</main>

<footer>
    <p>English Practice &mdash; Exercices pour la 4<sup>ème</sup> &mdash; <?= date('Y') ?></p>
</footer>

<script src="<?= $base_path ?>js/exercises.js"></script>
<?php if (isset($inline_js)) echo "<script>\n$inline_js\n</script>"; ?>

</body>
</html>
