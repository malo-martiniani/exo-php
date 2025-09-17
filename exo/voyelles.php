<?php
$str = "Apprendre PHP demande de la pratique";
for ($i = 0; isset($str[$i]); $i++) {
    if ($str[$i] === 'a' || $str[$i] === 'e' || $str[$i] === 'i' || $str[$i] === 'o' || $str[$i] === 'u' || $str[$i] === 'y') {
        echo $str[$i];
   }
}