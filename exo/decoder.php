<?php
$str = "Coder tous les jours, un petit pas à la fois.";


for ($i = 0; isset($str[$i + 1]); $i++) {
    if ($str[$i] === 'à') {
        echo 'à';
        $i++;
    }
    else {
    echo $str[$i];
    $i++;
    }
}
