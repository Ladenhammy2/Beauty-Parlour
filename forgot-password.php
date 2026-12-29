<?php
session_start();
require_once('includes/dbconnection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    csrf_verify();
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $stmt = $con->prepare("SELECT ID FROM tbluser WHERE Email=? AND PhoneNumber=?");
    $stmt->bind_param("ss", $email, $phone);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_array();

    if ($row) {
        $_SESSION['reset_uid'] = $row['ID'];
        $_SESSION['reset_exp'] = time() + 600; // 10 minutes
        header("Location: reset-password.php");
        exit;
    }
    $error = "No account found with that email and phone number.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BEAUTY PARLOUR MANAGEMENT SYSTEM | FORGOT PASSWORD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXhW+ALEwIH" crossorigin="anonymous">
    <style>
      body {
        font-family: Arial, sans-serif;
        background-color: #f0f0f0;
        padding: 0;
      }
    </style>
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh;">
    <div class="login-container shadow p-4 bg-white rounded" style="width:350px;">
      <?php if (isset($error)) echo "<div class='alert alert-danger text-center py-2'>".e($error)."</div>"; ?>
      <form class="login-form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <?php csrf_field(); ?>
        <h2 class="text-center mb-4">Forgot Password</h2>
        <div class="mb-3">
          <label for="email" class="form-label">Email:</label>
          <input type="email" id="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="phone" class="form-label">Phone Number:</label>
          <input type="text" id="phone" name="phone" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Reset Password</button>
        <div class="forgot-password mt-3 text-center">
          <a href="index.php">Back to Login</a>
        </div>
      </form>
    </div>
</body>
</html>
