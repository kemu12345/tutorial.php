<?php
$message = "";
$color = "";

if (!empty($_POST['fullname']) && !empty($_POST['email'])) {
    $message = "All good!";
    $color = "green";
} elseif ($_POST) {
    $message = "Error: Both fields are required!";
    $color = "red";
}
?>

<form method="post">
  Full Name: <input type="text" name="fullname" required><br><br>
  Email: <input type="email" name="email" required><br><br>
  <button>Submit</button>