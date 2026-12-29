<?php
require_once __DIR__.'/../../includes/config.php';
$con=mysqli_connect("localhost", "root", "", "bpmsdb");
if(mysqli_connect_errno()){
echo "Connection Fail".mysqli_connect_error();
}
require_once __DIR__.'/../../includes/csrf.php';
require_once __DIR__.'/../../includes/helpers.php';
  ?>
