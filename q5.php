<?php
if (!empty($_POST['sentence'])) {
    $s = strtolower($_POST['sentence']);
    $count = preg_match_all('/[aeiou]/', $s);
    echo "Your sentence: ".$_POST['sentence']."\n";
    echo "Number of vowels: $count\n";
}
?>

<form method="post">
  <textarea name="sentence" rows="4" cols="50" required></textarea><br>
  <button>Count Vowels</button>
</form>