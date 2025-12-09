<?php
if (!empty($_POST['name']) && !empty($_POST['age']) && !empty($_POST['lang'])) {
    $name = $_POST['name'];
    $age  = $_POST['age'];
    $lang = $_POST['lang'];

    if (!is_numeric($age) || $age < 1 || $age > 120) {
        echo "Error: Age must be between 1 and 120\n";
    } else {
        echo "=== User Info Preview ===\n";
        echo "Name: $name\nAge: $age years\nFavorite Language: $lang\n";
        echo "========================\n";
    }
}
?>

<form method="post">
  <b>Mini User Info Form</b><br><br>
  Name: <input type="text" name="name" required><br><br>
  Age: <input type="number" name="age" min="1" max="120" required><br><br>
  Favorite Language: <input type="text" name="lang" required><br><br>
  <button>Show Preview</button>
</form>