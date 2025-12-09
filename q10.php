<?php
if (!empty($_POST['num1']) && !empty($_POST['num2']) && !empty($_POST['op'])) {
    $n1 = $_POST['num1'];
    $n2 = $_POST['num2'];
    $op = $_POST['op'];

    $ops = [
        'add'      => $n1 + $n2,
        'subtract' => $n1 - $n2,
        'multiply' => $n1 * $n2,
        'divide'   => $n2 != 0 ? $n1 / $n2 : "Cannot divide by zero!"
    ];

    echo "Result: " . ($ops[$op] ?? "Invalid operation") . "\n";
}
?>

<form method="post">
  <input type="number" name="num1" step="any" required><br><br>
  <input type="number" name="num2" step="any" required><br><br>
  <select name="op" required>
    <option value="add">Add</option>
    <option value="subtract">Subtract</option>
    <option value="multiply">Multiply</option>
    <option value="divide">Divide</option>
  </select><br><br>
  <button>Calculate</button>
</form>