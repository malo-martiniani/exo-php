<?php

$jour = [1,2,3,4,5,6,7,8,9,10,11,12,13,14];
for ($i = 0; isset($jour[$i]); $i++) {
    if ($jour[$i % 2] == 1) {
        echo "Jour " . $jour[$i] . " : Exercices de boucles<br>";
    } 
    else {
        echo "Jour " . $jour[$i] . " : Révisions et quizz<br>";
    }
}
echo "Total d’itérations : 14<br>";