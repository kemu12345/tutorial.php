<?php
if ($_POST) {
  echo ($_POST['username']=="admin" && $_POST['password']=="1234@admin") 
       ? "<h3>Welcome Admin</h3>" 
       : "<h3>Invalid credentials</h3>";
}
?>

<form method="post">
  <input type="text" name="username" placeholder="Username" required><br><br>
  <input type="password" name="password" placeholder="Password" required><br><br>
  <button>Login</button>
</form>