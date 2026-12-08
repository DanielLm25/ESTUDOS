<?php

$phrase = readline("Digite sua frase ou palavra em letras maiusuclas:\n");

$tiny = mb_strtolower($phrase);

echo $tiny . PHP_EOL;