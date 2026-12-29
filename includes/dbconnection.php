<?php
require_once __DIR__.'/config.php';
$con=mysqli_connect("localhost", "root", "", "bpmsdb");
if(mysqli_connect_errno()){
echo "Connection Fail".mysqli_connect_error();
}
require_once __DIR__.'/csrf.php';
require_once __DIR__.'/helpers.php';
  ?>
