<?php
$str = "La répétition fait le maître";
$compteur = 0;
for ($i = 0; isset($str[$i]); $i++) {
    $compteur++;
}
echo $compteur;
echo strlen($str);