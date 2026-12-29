<?php
session_start();
require_once('includes/dbconnection.php');

if (empty($_SESSION['reset_uid']) || ($_SESSION['reset_exp'] ?? 0) < time()) {
    header("Location: forgot-password.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    csrf_verify();
    $newpassword = $_POST['newpassword'];
    $confirmpassword = $_POST['confirmpassword'];

    if ($newpassword !== $confirmpassword) {
        $error = "Passwords do not match.";
    } else {
        $hash = password_hash($newpassword, PASSWORD_DEFAULT);
        $stmt = $con->prepare("UPDATE tbluser SET Password=? WHERE ID=?");
        $stmt->bind_param("si", $hash, $_SESSION['reset_uid']);
        if ($stmt->execute()) {
            unset($_SESSION['reset_uid'], $_SESSION['reset_exp']);
            $_SESSION['reset_done'] = true;
            header("Location: index.php");
            exit;
        }
        $error = "Something went wrong. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BEAUTY PARLOUR MANAGEMENT SYSTEM | RESET PASSWORD</title>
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
      <form class="login-form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" name="resetform" onsubmit="return checkpass();">
        <?php csrf_field(); ?>
        <h2 class="text-center mb-4">Reset Password</h2>
        <div class="mb-3">
          <label for="newpassword" class="form-label">New Password:</label>
          <input type="password" id="newpassword" name="newpassword" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="confirmpassword" class="form-label">Confirm Password:</label>
          <input type="password" id="confirmpassword" name="confirmpassword" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Update Password</button>
        <div class="forgot-password mt-3 text-center">
          <a href="index.php">Back to Login</a>
        </div>
      </form>
    </div>
<script>
function checkpass()
{
if(document.resetform.newpassword.value!=document.resetform.confirmpassword.value)
{
alert('New Password and Confirm Password field does not match');
document.resetform.confirmpassword.focus();
return false;
}
return true;
}
</script>
</body>
</html>
