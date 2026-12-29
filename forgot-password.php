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
    <title>BEAUTY PARLOUR-Forgot Password</title>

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
            <h2 class="mb-0 bread">Forgot Password</h2>
            <p class="breadcrumbs"><span class="mr-2"><a href="home.php">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Forgot Password <i class="ion-ios-arrow-forward"></i></span></p>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-5 ftco-animate">
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
              <?php csrf_field(); ?>
              <h3 class="mb-4 text-center">Forgot Password</h3>
              <p class="text-center">Enter your account email and phone number to reset your password.</p>
              <?php if (isset($error)) echo "<div class='alert alert-danger text-center'>".e($error)."</div>"; ?>
              <div class="form-group">
                <input type="email" id="email" name="email" class="form-control" placeholder="Email" required>
              </div>
              <div class="form-group">
                <input type="text" id="phone" name="phone" class="form-control" placeholder="Phone Number" required>
              </div>
              <div class="form-group">
                <input type="submit" value="Reset Password" class="btn btn-primary py-3 px-5">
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

  </body>
</html>
