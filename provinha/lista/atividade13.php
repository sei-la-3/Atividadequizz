<?php
    echo'o ano é 2014'
    $ano = 2014; 
    
    if (($ano % 4 == 0 && $ano % 100 != 0) || ($ano % 400 == 0)) {
        echo 'O ano $ano é bissexto';
    } else {
        echo 'O ano $ano não é bissexto';
    }
    

?>