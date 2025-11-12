<?php
$age = intval(fgets(STDIN));
if($age <= 18){
    echo "You are a minor";
}
else if ($age > 18 && $age <=45){
    echo "You are an adult";
}
 else {
    echo "You are a senior citizen";
 }





?>