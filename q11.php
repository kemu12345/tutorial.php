<?php
$users = [
    ["email" => "ram@gmail.com"],
    ["email" => "sita@gmail.com"],
    ["email" => "hari@gmail.com"]
];

if (!empty($_POST['newemail'])) {
    $newEmail = trim($_POST['newemail']);
    $emails = array_column($users, 'email');
    $msg = in_array($newEmail, $emails) ? "Email already exists" : "Email available";
    echo "<h3>$msg</h3>";
}
?>

<form method="post">
  <input type="text" name="newemail" placeholder="Enter email" required>
  <button>Check Availability</button>
</form>