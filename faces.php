<?php

$phrase = readline("Digite sua frase com um rosto no final:\n");

if(str_contains($phrase, ":)")){
     echo str_replace(":)", "🙂", $phrase) . PHP_EOL;
}elseif (str_contains($phrase, ":(")){
     echo str_replace(":(", "🙁", $phrase) . PHP_EOL;
}else{
     echo $phrase. PHP_EOL;
}