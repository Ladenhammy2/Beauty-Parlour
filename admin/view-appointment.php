<?php
session_start();
include('includes/dbconnection.php');
    if (empty($_SESSION['bpmsaid'])) {
  header('location:logout.php');
  } else{

if(isset($_POST['submit']))
  {
    csrf_verify();
    $cid=$_GET['viewid'] ?? 0;
      $remark=$_POST['remark'];
      $status=$_POST['status'];
     
    
     
   $stmt=$con->prepare("update tblappointment set Remark=?,Status=? where ID=?");
   $stmt->bind_param("ssi",$remark,$status,$cid);
    if ($stmt->execute()) {
    $msg="All remark has been updated.";
    // notify the customer on accept/reject
    if($status=='1' || $status=='2'){
      $q=$con->prepare("select Userid,AptNumber,Name,Email,AptDate,AptTime from tblappointment where ID=?");
      $q->bind_param("i",$cid);
      $q->execute();
      $apt=$q->get_result()->fetch_assoc();
      if($apt){
        $statusText=$status=='1'?'accepted':'rejected';
        $message="Dear {$apt['Name']}, your appointment #{$apt['AptNumber']} for {$apt['AptDate']} at {$apt['AptTime']} has been {$statusText}.";
        if(!empty($apt['Userid'])){
          notify_user($con,$apt['Userid'],$apt['AptNumber'],$message,$apt['Email']);
        } elseif(defined('MAIL_ENABLED') && MAIL_ENABLED && !empty($apt['Email'])) {
          @mail($apt['Email'],'Appointment Update',$message,'From: '.MAIL_FROM);
        }
      }
    }
  }
  else
    {
      $msg="Something Went Wrong. Please try again";
    }

  
}
  

  ?>
<!DOCTYPE HTML>
<html>
<head>
<title>FANCY BEAUTY PARLOUR MANAGEMENT SYSTEM  || View Appointment</title>

<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- Bootstrap Core CSS -->
<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
<!-- Custom CSS -->
<link href="css/style.css" rel='stylesheet' type='text/css' />
<!-- font CSS -->
<!-- font-awesome icons -->
<link href="css/font-awesome.css" rel="stylesheet"> 
<!-- //font-awesome icons -->
 <!-- js-->
<script src="js/jquery-1.11.1.min.js"></script>
<script src="js/modernizr.custom.js"></script>
<!--webfonts-->
<link href='//fonts.googleapis.com/css?family=Roboto+Condensed:400,300,300italic,400italic,700,700italic' rel='stylesheet' type='text/css'>
<!--//webfonts--> 
<!--animate-->
<link href="css/animate.css" rel="stylesheet" type="text/css" media="all">
<script src="js/wow.min.js"></script>
	<script>
		 new WOW().init();
	</script>
<!--//end-animate-->
<!-- Metis Menu -->
<script src="js/metisMenu.min.js"></script>
<script src="js/custom.js"></script>
<link href="css/custom.css" rel="stylesheet">
<!--//Metis Menu -->
</head> 
<body class="cbp-spmenu-push">
	<div class="main-content">
		<!--left-fixed -navigation-->
		 <?php include_once('includes/sidebar.php');?>
		<!--left-fixed -navigation-->
		<!-- header-starts -->
		 <?php include_once('includes/header.php');?>
		<!-- //header-ends -->
		<!-- main content start-->
		<div id="page-wrapper">
			<div class="main-page">
				<div class="tables">
					<h3 class="title1">View Appointment</h3>
					
					
				
					<div class="table-responsive bs-example widget-shadow">
						<p style="font-size:16px; color:red" align="center"> <?php if(!empty($msg)){
    echo e($msg);
  }  ?> </p>
						<h4>View Appointment:</h4>
						<?php
$cid=$_GET['viewid'] ?? 0;
$stmt=$con->prepare("select * from tblappointment where ID=?");
$stmt->bind_param("i",$cid);
$stmt->execute();
$ret=$stmt->get_result();
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {

?>
						<table class="table table-bordered">
							<tr>
    <th>Appointment Number</th>
    <td><?php  echo e($row['AptNumber']);?></td>
  </tr>
  <tr>
<th>Name</th>
    <td><?php  echo e($row['Name']);?></td>
  </tr>

<tr>
    <th>Email</th>
    <td><?php  echo e($row['Email']);?></td>
  </tr>
   <tr>
    <th>Mobile Number</th>
    <td><?php  echo e($row['PhoneNumber']);?></td>
  </tr>
   <tr>
    <th>Appointment Date</th>
    <td><?php  echo e(fmt_date($row['AptDate']));?></td>
  </tr>
 
<tr>
    <th>Appointment Time</th>
    <td><?php  echo e($row['AptTime']);?></td>
  </tr>
  
  <tr>
    <th>Services</th>
    <td><?php  echo e($row['Services']);?></td>
  </tr>
  <tr>
    <th>Apply Date</th>
    <td><?php  echo e(fmt_date($row['ApplyDate']));?></td>
  </tr>
  

<tr>
    <th>Status</th>
    <td> <?php  
if($row['Status']=="1")
{
  echo "Selected";
}

if($row['Status']=="2")
{
  echo "Rejected";
}

     ;?></td>
  </tr>
						</table>
						<table class="table table-bordered">
							<?php if($row['Remark']==""){ ?>


<form name="submit" method="post" enctype="multipart/form-data"> 
<?php csrf_field(); ?>

<tr>
    <th>Remark :</th>
    <td>
    <textarea name="remark" placeholder="" rows="12" cols="14" class="form-control wd-450" required="true"></textarea></td>
   </tr>

  <tr>
    <th>Status :</th>
    <td>
   <select name="status" class="form-control wd-450" required="true" >
     <option value="1" selected="true">Selected</option>
     <option value="2">Rejected</option>
   </select></td>
  </tr>

  <tr align="center">
    <td colspan="2"><button type="submit" name="submit" class="btn btn-az-primary pd-x-20">Submit</button></td>
  </tr>
  </form>
<?php } else { ?>
						</table>
						<table class="table table-bordered">
							<tr>
    <th>Remark</th>
    <td><?php echo e($row['Remark']); ?></td>
  </tr>


<tr>
<th>Remark date</th>
<td><?php echo e(fmt_date($row['RemarkDate'])); ?>  </td></tr>

						</table>
						<?php } ?>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
		<!--footer-->
		
        <!--//footer-->
	</div>
	<!-- Classie -->
		<script src="js/classie.js"></script>
		<script>
			var menuLeft = document.getElementById( 'cbp-spmenu-s1' ),
				showLeftPush = document.getElementById( 'showLeftPush' ),
				body = document.body;
				
			showLeftPush.onclick = function() {
				classie.toggle( this, 'active' );
				classie.toggle( body, 'cbp-spmenu-push-toright' );
				classie.toggle( menuLeft, 'cbp-spmenu-open' );
				disableOther( 'showLeftPush' );
			};
			
			function disableOther( button ) {
				if( button !== 'showLeftPush' ) {
					classie.toggle( showLeftPush, 'disabled' );
				}
			}
		</script>
	<!--scrolling js-->
	<script src="js/jquery.nicescroll.js"></script>
	<script src="js/scripts.js"></script>
	<!--//scrolling js-->
	<!-- Bootstrap Core JavaScript -->
	<script src="js/bootstrap.js"> </script>
</body>
</html>
<?php }  ?>