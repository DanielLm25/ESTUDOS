<?php

$phrase = readline("Digite sua frase:\n");

$new = str_replace(" ", "...", $phrase);

echo $new . PHP_EOL;