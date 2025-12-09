<?php
if (!empty($_POST['word'])) {
    echo "Original: ".$_POST['word']."\n";
    echo "Reversed: ".strrev($_POST['word'])."\n";
}
?>

<form method="post">
  <input type="text" name="word" required>
  <button>Reverse</button>
</form>