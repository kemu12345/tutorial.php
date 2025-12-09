<?php
if ($_POST) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = $_POST['pass'];
    $confirm = $_POST['confirm'];

    if (!$name || !$email || !$pass || !$confirm) {
        echo "All fields are required!\n";
    } elseif ($pass !== $confirm) {
        echo "Passwords do not match!\n";
    } else {
        $strength = (strlen($pass) >= 8 && preg_match('/\d/', $pass) && preg_match('/[^a-zA-Z0-9]/', $pass)) ? "Strong" : "Weak";
        echo "=== Registration Preview ===\nName: $name\nEmail: $email\nPassword Strength: $strength\n============================\n";
    }
}
?>

<form method="post">
  <input type="text" name="name" placeholder="Name" required><br><br>
  <input type="email" name="email" placeholder="Email" required><br><br>
  <input type="password" name="pass" placeholder="Password" required><br><br>
  <input type="password" name="confirm" placeholder="Confirm Password" required><br><br>
  <button>Preview Registration</button>
</form>