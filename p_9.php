<?php

$string = "Fathma khatun mim";


$length = strlen($string);
echo $length . "\n";

$reverse = "";//store
for ($i = $length - 1; $i >= 0; $i--) {
    $reverse .= $string[$i];//character by character dekhte pari
}
echo "Reverse of the string: " . $reverse . "\n";


$vowels = 0;
$lowercase = strtolower($string);  
for ($i = 0; $i < $length; $i++) {
    if (in_array($lowercase[$i], ['a','e','i','o','u'])) {
        $vowels++;
    }
}
echo "Number of vowels: " . $vowels . "\n";
?>