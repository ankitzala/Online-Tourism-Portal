
<?php
include("setting.php");
session_start();
if(!isset($_SESSION['email']))
{
	header("location:index.php");
}
$email=$_SESSION['email'];
$a=mysqli_query($al, "SELECT * FROM customers WHERE email='$email'");
$b=mysqli_fetch_array($a);
$name=$b['name'];
?>

<!DOCTYPE HTML>
<html lang="en">

<head>
    <meta charset="UTF-8"/>
    <title>Package details</title>
    
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  
<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ex2.css">
    <script src="ex2.js"></script>
 <style type="text/css">
.Ankit
{
	border:1px solid #333;
	border-collapse:collapse;
	color:#FFF;
}

</style>
</head>

</header>
<!-- End Header -->

<div class="responsivegrid aem-GridColumn aem-GridColumn--default--12">


<div class="aem-Grid aem-Grid--12 aem-Grid--default--12 ">
    
    <div class="pagebanner image aem-GridColumn aem-GridColumn--default--12"><!-- Start Banner-->
<div data-cmp-is="image" data-cmp-src="./images/bagan.jpg" data-asset-id="0e56c070-257f-4bb5-a518-ec9345892bd1" class="cmp-image innerBannerPage cf banner-margin-bottom" itemscope itemtype="http://schema.org/ImageObject">
      <img src="./images/bagan.jpg" class="cmp-image__image imgW100p" itemprop="contentUrl" data-cmp-hook-image="image" alt="E Payment Details Banner"/>
  <div class="innerBannerPageInfo">
    <div class="container">
      <h1 class="animated fadeInRightShort go">Package details</h1>
    </div>
  </div>
  
  
</div>

    

<!-- End Banner-->
    <div class="skipBanner">&nbsp;</div></div>

	<!-- <p>Dear Business Associate, TCGL is in proposes to make all the payments using NEFT and RTGS, this will result into faster and smoother payment process. All the vendors (who have not yet submitted the vendor details) are requested to provide the details in the attached format on their company letter head which can be scanned and mailed to this email. The original should also be sent by post. The vendors who have already submitted their details are attached herewith for reference only. These details will be updated every Tuesday.</p> -->
<!-- ***************************************** -->
<?php
    $al= mysqli_connect("localhost","root","","tourism_db");
    $d=$_GET['id'];
    $sql = "SELECT detail FROM holiday";
    $result =  $al ->query($sql);

    while($row=$result->fetch_assoc()){
        echo $row[detail];
    }
?>
</div></div>

    </body>

<!-- Mirrored from www.gujarattourism.com/e-payment-details.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 16 Jul 2022 12:25:24 GMT -->
</html>