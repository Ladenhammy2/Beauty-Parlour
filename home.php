<?php 
include('includes/dbconnection.php');
session_start();
if(isset($_POST['submit']))
  {
csrf_verify();
    $name=$_POST['name'];
    $email=$_POST['email'];
    $services=$_POST['services'];
    $adate=$_POST['adate'];
    $atime=$_POST['atime'];
    $phone=$_POST['phone'];
    $uid=$_SESSION['userid'] ?? null;

    $dt=DateTime::createFromFormat('n/j/Y',$adate);
    if(!$dt || $dt->format('n/j/Y')!==$adate){
      $msg="Please select a valid date.";
    } elseif($dt->format('Y-m-d') < date('Y-m-d')) {
      $msg="You cannot book an appointment for a past date.";
    } else {
      // a pending or accepted booking already owns this slot
      $chk=$con->prepare("select ID from tblappointment where AptDate=? and AptTime=? and (Status is null or Status<>'2')");
      $chk->bind_param("ss",$adate,$atime);
      $chk->execute();
      if($chk->get_result()->num_rows>0){
        $msg="Sorry, that date and time is already booked. Please choose another slot.";
      } else {
        $stmt=$con->prepare("insert into tblappointment(AptNumber,Name,Email,PhoneNumber,AptDate,AptTime,Services,Userid,Status) values(?,?,?,?,?,?,?,?,'')");
        $stmt->bind_param("issssssi",$aptnumber,$name,$email,$phone,$adate,$atime,$services,$uid);
        $ok=false;
        for($i=0;$i<5 && !$ok;$i++){
          $aptnumber = mt_rand(100000000, 999999999);
          try { $ok=$stmt->execute(); }
          catch (mysqli_sql_exception $e) {
            if ($e->getCode()!=1062) throw $e; // only retry on duplicate AptNumber
          }
        }
        if ($ok) {
          $_SESSION['aptno']=$aptnumber;
          echo "<script>window.location.href='thank-you.php'</script>";
        } else {
          $msg="Something Went Wrong. Please try again";
        }
      }
    }

  
}

$prefill=[];
if(!empty($_SESSION['userid'])){
  $s=$con->prepare("select FullName,Email,PhoneNumber from tbluser where ID=?");
  $s->bind_param("i",$_SESSION['userid']);
  $s->execute();
  $prefill=$s->get_result()->fetch_assoc() ?: [];
}

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <title>BEAUTY PARLOUR | Home Page</title>
        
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

    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.timepicker.css">

    
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/feedback.css">
  </head>
  <body>
	  <?php include_once('includes/header.php');?>
    <!-- END nav -->

    <section id="home-section" class="hero" style="background-image: url(images/bg.jpg);" data-stellar-background-ratio="0.5">
		  <div class="home-slider owl-carousel">
	      <div class="slider-item js-fullheight">
	      	<div class="overlay"></div>
	        <div class="container-fluid p-0">
	          <div class="row d-md-flex no-gutters slider-text align-items-end justify-content-end" data-scrollax-parent="true">
	          	<img class="one-third align-self-end order-md-last img-fluid" src="images/bg_1.png" alt="">
		          <div class="one-forth d-flex align-items-center ftco-animate" data-scrollax=" properties: { translateY: '70%' }">
		          	<div class="text mt-5">
		          		<span class="subheading">Beauty Parlour</span>
			            <h1 class="mb-4">Get Pretty Look</h1>
			            <p class="mb-4">We pride ourselves on our high quality work and attention to detail. The products we use are of top quality branded products.</p>
			            
			           
		            </div>
		          </div>
	        	</div>
	        </div>
	      </div>

	      <div class="slider-item js-fullheight">
	      	<div class="overlay"></div>
	        <div class="container-fluid p-0">
	          <div class="row d-flex no-gutters slider-text align-items-center justify-content-end" data-scrollax-parent="true">
	          	<img class="one-third align-self-end order-md-last img-fluid" src="images/bg_2.png" alt="">
		          <div class="one-forth d-flex align-items-center ftco-animate" data-scrollax=" properties: { translateY: '70%' }">
		          	<div class="text mt-5">
		          		<span class="subheading">Natural Beauty</span>
			            <h1 class="mb-4">Beauty Salon</h1>
			            <p class="mb-4">This parlour provides huge facilities with advanced technology equipments 
							and best quality service. Here we offer best treatment that you might have never experienced before.</p>  
		            </div>
		          </div>
	        	</div>
	        </div>
	      </div>
	    </div>
    </section>


<br>
    <section class="ftco-section ftco-no-pt ftco-booking">
    	<div class="container-fluid px-0">
    		<div class="row no-gutters d-md-flex justify-content-end">
    			<div class="one-forth d-flex align-items-end">
    				<div class="text">
    					<div class="overlay"></div>
    					<div class="appointment-wrap">
    						<span class="subheading">Reservation</span>
								<h3 class="mb-2">Make an Appointment</h3>
		    				<?php if(!empty($msg)){ echo "<p style='color:red'>".e($msg)."</p>"; } ?>
		    				<form action="#" method="post" class="appointment-form">
		    					<?php csrf_field(); ?>
			            <div class="row">
			              <div class="col-sm-12">
			                <div class="form-group">
					              <input type="text" class="form-control" id="name" placeholder="Name" name="name" required="true" value="<?php echo e($prefill['FullName'] ?? '');?>">
					            </div>
			              </div>
			              <div class="col-sm-12">
			                <div class="form-group">
					              <input type="email" class="form-control" id="appointment_email" placeholder="Email" name="email" required="true" value="<?php echo e($prefill['Email'] ?? '');?>">
					            </div>
			              </div>
				            <div class="col-sm-12">
			                <div class="form-group">
					              <div class="select-wrap">
		                      <div class="icon"><span class="ion-ios-arrow-down"></span></div>
		                      <select name="services" id="services" required="true" class="form-control">
		                      	<option value="">Select Services</option>
		                      	<?php $query=mysqli_query($con,"select * from tblservices");
              while($row=mysqli_fetch_array($query))
              {
              ?>
		                       <option value="<?php echo e($row['ServiceName']);?>"><?php echo e($row['ServiceName']);?></option>
		                       <?php } ?> 
		                      </select>
		                    </div>
					            </div>
			              </div>
			              <div class="col-sm-12">
			                <div class="form-group">
			                  <input type="text" class="form-control appointment_date" placeholder="Date" name="adate" id='adate' required="true">
			                </div>    
			              </div>
			              <div class="col-sm-12">
			                <div class="form-group">
			                  <input type="text" class="form-control appointment_time" placeholder="Time" name="atime" id='atime' required="true">
			                </div>
			              </div>
			              <div class="col-sm-12">
			                <div class="form-group">
			                  <input type="text" class="form-control" id="phone" name="phone" placeholder="Phone" required="true" maxlength="10" pattern="[0-9]+" value="<?php echo e($prefill['PhoneNumber'] ?? '');?>">
			                </div>
			              </div>
				          </div>
				          <div class="form-group">
			              <input type="submit" name="submit" value="Make an Appointment" class="btn btn-primary">
			            </div>
			          </form>
		          </div>
						</div>
    			</div>
					<div class="one-third">
						<div class="img" style="background-image: url(images/bg-1.jpg);">
						</div>
					</div>
    		</div>
    	</div>
    </section>
	
	<section>
	<div class="cont">
        <h1>Provide Your Feedback Here</h1>
        <form action="includes/feedback.php" method="post">
        	<?php csrf_field(); ?>

            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="fullname" name="fullname" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="text" id="phone" name="phone" required>
            </div>

			<div class="form-group">
                <label for="email">Email:</label>
                <input type="text" id="email" name="email" required>
            </div>

			<div class="form-group">
                <label for="rating">Rating:</label>
                <select name="rating" id="rating" style="max-width=100%">
					<option value="One Star">One Star</option>
					<option value="Two Stars">Two Stars</option>
					<option value="Three Stars">Three Stars</option>
					<option value="Four Stars">Four Stars</option>
					<option value="Five Stars">Five Stars</option>
				</select>
            </div>

            <div class="form-group">
                <label for="comment">Comment:</label>
                <textarea id="comment" name="comment" required></textarea>
            </div>

            <input type="submit" value="Submit" class="btn btn-primary">
        </form>
    </div>
	</section>
		<br>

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
  <script src="js/bootstrap-datepicker.js"></script>
  <script src="js/jquery.timepicker.min.js"></script>
  <script src="js/scrollax.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="js/google-map.js"></script>
  <script src="js/main.js"></script>
    
  </body>
</html>