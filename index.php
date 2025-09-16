<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex vh-100 align-items-center justify-content-center">
  <div class="card p-4 shadow" style="width:350px;">
    <h3 class="text-center mb-3">Register</h3>
    <?php if(isset($_SESSION['msg'])) { echo $_SESSION['msg']; unset($_SESSION['msg']); } ?>
    <form action="register.php" method="POST">
      <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
      <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
      <button type="submit" class="btn btn-primary w-100">Register</button>
    </form>
    <a href="login_form.php" class="d-block mt-2 text-center">Already have an account? Login</a>
  </div>
</body>
</html>
