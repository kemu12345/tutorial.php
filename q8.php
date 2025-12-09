<?php
if (!empty($_POST['email'])) {
    echo filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) 
         ? "Email format looks okay!\n" 
         : "Email format incorrect!\n";
}
?>

<form method="post">
  <input type="email" name="email" placeholder="Enter email" required>
  <button>Check</button>
</form>