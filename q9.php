<?php
if (!empty($_POST['password'])) {
    $p = $_POST['password'];
    if (strlen($p) >= 8 && preg_match('/\d/', $p) && preg_match('/[^a-zA-Z0-9]/', $p)) {
        echo "<span style='color:green;'>Password is strong!</span>";
    } else {
        echo "<span style='color:red;'>Password must be ≥8 chars, include a number & special char.</span>";
    }
}
?>

<form method="post">
  <input type="password" name="password" placeholder="Enter Password" required>
  <button>Check</button>
</form>