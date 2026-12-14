<?php
// On récupère le tableau $questions (les 10 questions du quiz)
include_once "php/questions.php";
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Quiz de 10 questions pour tester ce que tu as retenu sur le conflit, avec correction et explications sourcées.">
    <link rel="icon" href="images/logov.png">
    <title>Quiz - Comprendre pour la paix</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <a href="#contenu" class="lien-evitement">Aller au contenu</a>
    <header>
        <a href="index.html"><img src="images/logov.png" alt="Comprendre pour la paix, retour à l'accueil" class="logov"></a>
        <nav aria-label="Menu principal">
            <ul>
                <li><a href="chronologie.html">Chronologie</a></li>
                <li><a href="chiffres.html">Chiffres &amp; Carte</a></li>
                <li><a href="points-de-vue.html">Points de vue</a></li>
                <li><a href="droit.html">Droit</a></li>
                <li><a href="verifier.html">Vérifier</a></li>
                <li><a href="agir.html">Agir</a></li>
                <li><a href="quiz.php" class="actif" aria-current="page">Quiz</a></li>
                <li><a
                        href="https://www.agenda-2030.fr/17-objectifs-de-developpement-durable/article/odd16-promouvoir-l-avenement-de-societes-pacifiques-et-ouvertes-aux-fins-du">ODD
                        16</a></li>
            </ul>
        </nav>
    </header>
    <main id="contenu">
        <h1>Quiz</h1>
        <p>10 questions pour tester ce que tu as retenu. Chaque réponse est expliquée et sourcée après validation.</p>

        <!-- Les réponses sont envoyées au composant correction.php -->
        <form action="./correction.php" method="post">

            <?php // Une question = un fieldset. $i est le numéro de la question (0 = première). ?>
            <?php foreach ($questions as $i => $uneQuestion): ?>
                <fieldset class="bloc question">
                    <legend>Question <?= $i + 1 ?> : <?= $uneQuestion["question"] ?></legend>

                    <!-- Un bouton radio par choix. Les radios d'une même question ont le même name (q0, q1...).
                         La value est la position du choix : 0, 1, 2 ou 3. -->
                    <?php foreach ($uneQuestion["choix"] as $j => $unChoix): ?>
                        <label>
                            <input type="radio" name="q<?= $i ?>" value="<?= $j ?>" />
                            <?= $unChoix ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>
            <?php endforeach; ?>

            <input type="submit" class="bouton" value="Valider mes réponses" />
        </form>
    </main>
    <footer>
        <p>SAÉ - ODD16 - Comprendre pour la paix.</p>
        <p><a href="sources.html">Sources</a> · <a href="a-propos.html">À propos</a></p>
    </footer>
</body>

</html>