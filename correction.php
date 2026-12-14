<?php
// On récupère le tableau $questions (les 10 questions du quiz)
include_once "php/questions.php";
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Correction du quiz Comprendre pour la paix : ton score et l'explication sourcée de chaque réponse.">
    <link rel="icon" href="images/logov.png">
    <title>Correction du quiz - Comprendre pour la paix</title>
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
        <h1>Correction du quiz</h1>
        <?php
        $nbQuestions = count($questions);

        // 1. On récupère les réponses de l'internaute et on calcule le score
        $score = 0;
        for ($i = 0; $i < $nbQuestions; $i++) {
            // Pas de réponse, ou un numéro de choix qui n'existe pas : on note -1
            if (isset($_REQUEST["q" . $i]) && isset($questions[$i]["choix"][$_REQUEST["q" . $i]])) {
                $lesReponses[$i] = $_REQUEST["q" . $i];
            } else {
                $lesReponses[$i] = -1;
            }

            if ($lesReponses[$i] == $questions[$i]["bonne_reponse"]) {
                $score = $score + 1;
            }
        }

        echo "<p class=\"score\">Ton score : " . $score . " / " . $nbQuestions . "</p>";

        // 2. On affiche la correction de chaque question
        for ($i = 0; $i < $nbQuestions; $i++) {
            $uneQuestion = $questions[$i];
            $laBonneReponse = $uneQuestion["bonne_reponse"];

            if ($lesReponses[$i] == $laBonneReponse) {
                echo "<article class=\"bloc question juste\">";
                echo "<h2>Question " . ($i + 1) . " : bonne réponse</h2>";
                echo "<p>" . $uneQuestion["question"] . "</p>";
            } else {
                echo "<article class=\"bloc question faux\">";
                echo "<h2>Question " . ($i + 1) . " : mauvaise réponse</h2>";
                echo "<p>" . $uneQuestion["question"] . "</p>";
                if ($lesReponses[$i] == -1) {
                    echo "<p>Tu n'as pas répondu.</p>";
                } else {
                    echo "<p>Ta réponse : " . $uneQuestion["choix"][$lesReponses[$i]] . "</p>";
                }
            }

            echo "<p><strong>Bonne réponse : " . $uneQuestion["choix"][$laBonneReponse] . "</strong></p>";
            echo "<p>" . $uneQuestion["explication"] . "</p>";
            echo "<p class=\"source\">Source : <a href=\"" . $uneQuestion["source"] . "\">" . $uneQuestion["source"] . "</a></p>";
            echo "</article>";
        }
        ?>
        <a href="quiz.php" class="bouton">Recommencer le quiz</a>
    </main>
    <footer>
        <p>SAÉ - ODD16 - Comprendre pour la paix.</p>
        <p><a href="sources.html">Sources</a> · <a href="a-propos.html">À propos</a></p>
    </footer>
</body>

</html>
