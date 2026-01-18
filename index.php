<?php

// Lunghezza
function checkLenght($psw){
    if (strlen($psw) >= 8){
        return true;
    } 
    echo "La password deve contenere almeno 8 caratteri \n";
    return false;
}



// numeri
function checkNumber($psw){
    for ($i=0; $i < strlen($psw); $i++) { 
        if (is_numeric($psw[$i])) {
            return true;
        }        
    }
    echo "La password deve contenere un numero \n";
    return false;
}



// maiuscole
function checkUpper($psw){
    for ($i=0; $i < strlen($psw); $i++) { 
        if (ctype_upper($psw[$i])) {
            return true;
        }
    }
    echo "La password deve contenere una lettera maiuscola \n";
    return false;
}


// carattere speciale
function checkSpecialChars($psw){
    $specialChars = ['!', '@', '?', '#', '$', '&'];
    for ($i=0; $i < strlen($psw); $i++) { 
        if (in_array($psw[$i] , $specialChars)) {
            return true;
        }
    }
    echo "La password deve contenere un carattere speciale \n";
    return false;
}

// verifica delle condizioni
function result($string){
    $firstRule = checkLenght($string);
    $secondRule = checkNumber($string);
    $thirdRule = checkUpper($string);
    $fourthRule = checkSpecialChars($string);
    if ($firstRule && $secondRule && $thirdRule && $fourthRule) {
        echo "La psw è valida \n";
        return true;
    }
    return $firstRule && $secondRule && $thirdRule && $fourthRule;
}


// impostazione per 3 tentativi
$tentativi = 1;
$valida = false;

do {
    $password = readline("Inserisci la psw: ");
    $tentativi ++;
    $valida = result($password);
    if ($valida) {
        break;
    }
    
}while ($tentativi <= 3);
    if (!$valida) {
        echo "troppi tentativi \n";
    }

