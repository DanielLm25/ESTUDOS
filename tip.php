<?php

$value = readline("Digite um valor em reais:\n");
$virgule = $money = str_replace(',', '.', $value);

$money = str_replace('R$', '', $virgule);
$final = (float) $money;

$percent = (int) readline("Digite a porcentagem da gorjeta:\n");
$percent_v = (int) $percent;

$tip = $money * ($percent/100);

echo "R$" . $tip;