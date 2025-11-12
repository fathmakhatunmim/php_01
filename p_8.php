<?php

$marks = [85, 92, 78, 90, 66, 88, 75];
$highest = max($marks);
$lowest = min($marks);
$average = array_sum($marks) / count($marks);

echo "Highest mark: " . $highest . "\n";
echo "Lowest mark: " . $lowest . "\n";
echo "Average mark: " . $average . "\n";
?>