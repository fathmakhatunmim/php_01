<?php
function toTitleCase($string) {
    
    return ucwords(strtolower($string));
}

// Example usage
$text = "hello world, this is php.";
echo toTitleCase($text);
?>
