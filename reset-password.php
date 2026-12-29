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
    <title>BEAUTY PARLOUR-Reset Password</title>

    <link href="https://fonts.googleapis.com/css?family=Work+Sans:100,200,300,400,500,600,700,800,900" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Pacifico" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Playfair+Display:400,400i,700,700i,900,900i" rel="stylesheet">

    <link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">

    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/ionicons.min.css">

    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
	  <?php include_once('includes/header.php');?>

    <section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg-2.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
          <div class="col-md-9 ftco-animate pb-5">
            <h2 class="mb-0 bread">Reset Password</h2>
            <p class="breadcrumbs"><span class="mr-2"><a href="home.php">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Reset Password <i class="ion-ios-arrow-forward"></i></span></p>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-5 ftco-animate">
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" name="resetform" onsubmit="return checkpass();">
              <?php csrf_field(); ?>
              <h3 class="mb-4 text-center">Reset Password</h3>
              <?php if (isset($error)) echo "<div class='alert alert-danger text-center'>".e($error)."</div>"; ?>
              <div class="form-group">
                <input type="password" id="newpassword" name="newpassword" class="form-control" placeholder="New Password" required>
              </div>
              <div class="form-group">
                <input type="password" id="confirmpassword" name="confirmpassword" class="form-control" placeholder="Confirm Password" required>
              </div>
              <div class="form-group">
                <input type="submit" value="Update Password" class="btn btn-primary py-3 px-5">
              </div>
              <div class="text-center">
                <a href="index.php">Back to Login</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>

    <?php include_once('includes/footer.php');?>

  <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>

  <script src="js/jquery.min.js"></script>
  <script src="js/jquery-migrate-3.0.1.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/jquery.easing.1.3.js"></script>
  <script src="js/jquery.waypoints.min.js"></script>
  <script src="js/jquery.stellar.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/jquery.magnific-popup.min.js"></script>
  <script src="js/aos.js"></script>
  <script src="js/jquery.animateNumber.min.js"></script>
  <script src="js/scrollax.min.js"></script>
  <script src="js/main.js"></script>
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
