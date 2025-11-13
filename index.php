<?php
include("setting.php");
session_start();
if(isset($_SESSION['email']))
{
	header("location:home.php");
}
$e=mysqli_real_escape_string($al, $_POST['email']);
$p=mysqli_real_escape_string($al, $_POST['pass']);
if($_POST['email']!=NULL && $_POST['pass']!=NULL)
{
	$pp=sha1($p);
	$sql=mysqli_query($al, "SELECT * FROM customers WHERE email='$e' AND password='$pp'");
	if(mysqli_num_rows($sql)==1)
	{
		$_SESSION['email']=$e;
		header("location:home.php");
	}
	else
	{
        echo "<script>alert('Invalid Details');</script>";
	}
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" style="ackground-image: url(images/a.jpg);">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Online Tourism Portal</title>
<link href="style.css" rel="stylesheet" type="text/css" />
</head>

<body>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ex2.css">
    <script src="ex2.js"></script>
    <title>Document</title>
</head>

</body>

</html>
    <div class="root responsivegrid">


        <div class="aem-Grid aem-Grid--12 aem-Grid--default--12">

            <div class="header aem-GridColumn aem-GridColumn--default--12">
                <!-- Start Header -->
                <header class="header cf yapiskan sabit">
                    <div class="container cf">
                        <div class="topHead cf">
                            <div class="float-left">
                                <a onclick="location.href='javascript:void(0);'" class="skipContent">Skip to Main Content
              <span>»</span></a>
                            </div>

                            <div class="float-right">
                                
                                <span class="hline">&nbsp;</span>
                                <button type="button" class="btnAless">A-</button>
                                <button type="button" class="btnA">A</button>
                                <button type="button" class="btnAplus">A+</button>
                                <span class="hline">&nbsp;</span>
                                <button type="button" class="whiteTheme"> </button>
                                <button type="button" class="blackTheme"> </button>
                            </div>
                        </div>
                    </div>
                </header>
                <div class="responsivegrid aem-GridColumn aem-GridColumn--default--12">
                    <div class="aem-Grid aem-Grid--12 aem-Grid--default--12 ">

                        <div class="zone-district-banner aem-GridColumn aem-GridColumn--default--12">
                            <!-- Start Banner-->
                            <div class="minHeight topSlider centralZone">
                                <div class="owl-carousel owl-theme">


                                    <div class="item innerB1" style="background:url('.\2f content2\2f dam\2fgujrattourism\2fimages\2fhome_page\2fopti\2f SOU-Banner.jpg') no-repeat center center">
                                        <div class="bannerInfo animatedParent">
                                            <div class="container animated fadeInUpShort go">
                                                <!--<img src="/content/dam/gujrattourism/images/home_page/opti/SOU-Banner.jpg" />-->
                                                <h2></h2>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="item innerB1" style="background:url('.\2f content2\2f dam\2fgujrattourism\2fimages\2fgandhi-circuit\2fsabarmati-ashram-(gandhi-smarak-sangrahalaya)\2fSabarmati-Ashram-Banner.jpg') no-repeat center center">
                                        <div class="bannerInfo animatedParent">
                                            <div class="container animated fadeInUpShort go">
                                                <!--<img src="/content/dam/gujrattourism/images/gandhi-circuit/sabarmati-ashram-(gandhi-smarak-sangrahalaya)/Sabarmati-Ashram-Banner.jpg" />-->
                                                <h2></h2>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="item innerB1" style="background:url('.\2f content2\2f dam\2fgujrattourism\2fimages\2fheritage-sites\2fsun-temple\2fSun-Temple-Banner.jpg') no-repeat center center">
                                        <div class="bannerInfo animatedParent">
                                            <div class="container animated fadeInUpShort go">
                                                <!--<img src="/content/dam/gujrattourism/images/heritage-sites/sun-temple/Sun-Temple-Banner.jpg" />-->
                                                <h2></h2>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="item innerB1" style="background:url('.\2f content2\2f dam\2fgujrattourism\2fimages\2freligious-sites\2fsomnath-temple\2fsomnath-temple-banner.jpg') no-repeat center center">
                                        <div class="bannerInfo animatedParent">
                                            <div class="container animated fadeInUpShort go">
                                                <!--<img src="/content/dam/gujrattourism/images/religious-sites/somnath-temple/somnath-temple-banner.jpg" />-->
                                                <h2></h2>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="item innerB1" style="background:url('.\2f content2\2f dam\2fgujrattourism\2fimages\2fjune\2f Dandi-Kutir-Museum-banner.jpg') no-repeat center center">
                                        <div class="bannerInfo animatedParent">
                                            <div class="container animated fadeInUpShort go">
                                                <!--<img src="/content/dam/gujrattourism/images/june/Dandi-Kutir-Museum-banner.jpg" />-->
                                                <h2></h2>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="item innerB1" style="background:url('.\2f content2\2f dam\2fgujrattourism\2fimages\2freligious-sites\2f pavagadh-hill---kalika-mata-temple\2f pavagadhtemplefrontview.jpg') no-repeat center center">
                                        <div class="bannerInfo animatedParent">
                                            <div class="container animated fadeInUpShort go">
                                                <!--<img src="/content/dam/gujrattourism/images/heritage-sites/laxmi-vilas-palace/Laxmi-Vilas-Palace-Banner1.jpg" />-->
                                                <h2></h2>
                                            </div>
                                        </div>
                                    </div>


                                </div>
                                <div class="innerPageInfo animated fadeInDownShort go">
                                    <h1>Experiences Of Gujarat</h1>

                                </div>
                            </div>
                            <!-- End Banner-->
                            <div class="skipBanner">&nbsp;</div>
                        </div>
                        <div class="experience aem-GridColumn aem-GridColumn--default--12">
                            <style>
                                .banner-margin-bottom {
                                    margin-bottom: 0px
                                }
                                
                                @media (max-width: 767px) {
                                    .banner-margin-bottom {
                                        margin-bottom: 0px
                                    }
                                }
                            </style>
                            <!-- Start experiencesInner-->


                            <script src="sld.js"></script>
<!-- <div id="header">
<div align="center">
<span class="headingMain">Online Tourism Portal</span>
</div>
</div> -->
<div  class="row"style="bg-color:#f28130" >
<div align="center" style="margin: auto;display: inline-grid; " > 
<p style="line-height: 22px; font-size: xx-large; padding: 22px;">User Login</p> <br />
<br />

<form  method="post" action="">
<table border="0" align="center" cellpadding="5" cellspacing="5" class="design">
<tr><td colspan="2" class="info" align="center"><?php echo $info;?></td></tr>
<tr><td>Email ID : </td><td><input type="email" size="25" name="email" class="fields" placeholder="Enter Email ID" required="required" autocomplete="off" /></td></tr>
<tr><td>Password : </td><td><input type="password" size="25" name="pass" class="fields" placeholder="Enter Password" required="required" /></td></tr>
<tr><td colspan="2" align="center"><input type="submit" value="Login" class="fields" /></td></tr>
</table>
</form>
<br />
<br />
<a href="newReg.php" >New User Click Here</a>
<br />
<a href="admin.php" >Admin Login</a>

</div>
</div>
</body>

<br />
<br />
<br />

<div align="center">
<div class="row"style="bg-color:#f28130">
        <div class="col-sm-12 text-center adeInDown animated animated" data-wow-delay=".5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInDown;">
          Copyright &copy;<script>document.write(new Date().getFullYear());</script> -  Tourism Management System
        </div>
</div>


</html>