<?php
if (!empty($_POST['number'])) {
    $n = $_POST['number'];
    echo "Multiplication Table of $n\n\n";
    for ($i = 1; $i <= 10; $i++) echo "$n x $i = " . $n*$i . "\n";
}
?>

<form method="post">
    Enter a number: <input type="number" name="number" required>
    <button>Generate Table</button>
</form>