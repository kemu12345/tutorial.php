<?php
echo "My name is Kemu\n";
echo "Today's Date: " . date("Y-m-d") . "\n";

$hour = date("H");
echo $hour < 12 ? "It is Morning\n" : ($hour < 17 ? "It is Afternoon\n" : "It is Evening\n");
?>