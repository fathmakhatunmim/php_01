<?Php

$a = intval(fgets(STDIN));
$b = intval(fgets(STDIN));
$c = intval(fgets(STDIN));
if ( $a> $b && $a > $c){
    echo "$a  is a largest number";
}

 else if ( $b> $a && $b > $c){
    echo "$b  is a largest number";
}

else {
    echo "$c  is a largest number";
}
?>