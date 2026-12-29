<?php
session_start();
include('includes/dbconnection.php');
if (empty($_SESSION['userid'])) {
    header('Location: index.php');
    exit;
}

$uid = $_SESSION['userid'];
$stmt = $con->prepare("SELECT AptNumber,AptDate,AptTime,Services,Status,Remark,ApplyDate FROM tblappointment WHERE Userid=? ORDER BY ApplyDate DESC");
$stmt->bind_param("i", $uid);
$stmt->execute();
$ret = $stmt->get_result();
  ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <title>BEAUTY PARLOUR-My Appointments</title>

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
            <h2 class="mb-0 bread">My Appointments</h2>
            <p class="breadcrumbs"><span class="mr-2"><a href="home.php">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>My Appointments <i class="ion-ios-arrow-forward"></i></span></p>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section">
			<div class="container">
<?php
$ns=$con->prepare("SELECT AptNumber,Message,IsRead,CreatedAt FROM tblnotifications WHERE Userid=? ORDER BY ID DESC LIMIT 10");
$ns->bind_param("i",$uid);
$ns->execute();
$notifs=$ns->get_result()->fetch_all(MYSQLI_ASSOC);
if($notifs){
?>
            <h4>Notifications</h4>
            <table class="table table-bordered">
              <thead> <tr> <th>#</th> <th>Appointment</th> <th>Message</th> <th>Date</th> </tr> </thead>
              <tbody>
<?php
$ncnt=1;
foreach($notifs as $n){
?>
             <tr<?php if(!$n['IsRead']) echo ' style="font-weight:bold"';?>> <td><?php echo e($ncnt);?></td> <td><?php echo e($n['AptNumber']);?></td> <td><?php echo e($n['Message']);?></td> <td><?php echo e(fmt_date($n['CreatedAt']));?></td> </tr>
<?php $ncnt++; } ?>
             </tbody>
            </table>
<?php
$mark=$con->prepare("UPDATE tblnotifications SET IsRead=1 WHERE Userid=? AND IsRead=0");
$mark->bind_param("i",$uid);
$mark->execute();
}
?>
            <h4>Appointments</h4>
            <table class="table table-bordered">
              <thead> <tr> <th>#</th> <th>Appointment Number</th> <th>Date</th> <th>Time</th> <th>Services</th> <th>Status</th> <th>Remark</th> </tr> </thead>
              <tbody>
<?php
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {
    $status=$row['Status'];
    if($status=='1') $status='Accepted';
    elseif($status=='2') $status='Rejected';
    else $status='Pending';
?>
             <tr> <th scope="row"><?php echo e($cnt);?></th> <td><?php echo e($row['AptNumber']);?></td> <td><?php echo e(fmt_date($row['AptDate']));?></td> <td><?php echo e($row['AptTime']);?></td> <td><?php echo e($row['Services']);?></td> <td><?php echo e($status);?></td> <td><?php echo e($row['Remark']);?></td> </tr>
<?php
$cnt=$cnt+1;
}
if($cnt==1){
?>
             <tr><td colspan="7" align="center">You have no appointments yet.</td></tr>
<?php } ?>
             </tbody>
            </table>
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
