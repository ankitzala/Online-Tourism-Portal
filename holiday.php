<?php
include("setting.php");
session_start();
if(!isset($_SESSION['aid']))
{
	header("location:admin.php");
}
$aid=$_SESSION['aid'];
$a=mysqli_query($al, "SELECT * FROM admin WHERE aid='$aid'");
$b=mysqli_fetch_array($a);
$name=$b['name'];
$n=$_POST['name'];
$am=$_POST['amount'];
$detail=$_POST['detail'];
if($n!=NULL && $am!=NULL)
{
	$sql=mysqli_query($al, "INSERT INTO holiday(name,amount,detail) VALUES('$n','$am','$detail')");
	if($sql)
	{
		$info="Successfully Added";
	}
	else
	{
		echo "<script>alert('Package Name Already Exists');</script>";
	}
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Online Tourism Portal</title>
<link href="style.css" rel="stylesheet" type="text/css" />
<style type="text/css">
.Ankit
{
	border:1px solid #333;
	border-collapse:collapse;
		color:#FFF;
}

</style>
</head>

<body>
<div id="header">
  <div align="center"> <span class="headingMain">Online Tourism Portal</span> </div>
</div>
<br />
<br />
<div align="center"> <span class="subHead">Manage Holiday Packages<br />
<br /> 
<form method="post" action="">
<table border="0" cellpadding="2" cellspacing="2" class="design">
<tr><td align="center" class="info"><?php echo $info;?></td></tr>
<tr><td><input type="text" name="name" placeholder="Enter Holiday Package Name" size="40" class="fields" required="required"  autocomplete="off" /></td></tr>
<tr><td><input type="text" name="amount" placeholder="Enter Amount Per Member" size="40" class="fields" required="required"  autocomplete="off" /></td></tr>
<tr><td>
                      <label>About Location:</label>
                      <div>
                        <textarea class="fields" rows="5" cols="50" name="detail" id="packagedetails" placeholder="About Location" required></textarea> 
                     </div>
</td></tr>
<tr><td align="center"><input type="submit" value="ADD" class="fields" /></td></tr>
</table>
</form>
<br />

  <a href="ahome.php" class="link">HOME</a>
<br />


 <span class="subHead">Current Holiday Packages<br /></span><br />

<table border="0" cellpadding="5" cellspacing="5" class="design Ankit">
<tr class="labels Ankit"><th class="Ankit">Sr.No.</th><th class="Ankit">Package Name</th><th class="Ankit">Amount Per Member</th><th class="Ankit">Delete</th></tr>
<?php
$u=1;
$x=mysqli_query($al, "SELECT * FROM holiday");
while($y=mysqli_fetch_array($x))
{
	?>
<tr class="labels">
<td class="Ankit"><?php echo $u;$u++;?></td>
<td class="Ankit"><?php echo $y['name'];?></td>
<td class="Ankit"><?php echo "INR ".$y['amount'];?></td>
<td class="Ankit"><a href="deleteH.php?del=<?php echo $y['id'];?>" class="link">Delete</a></td>
</tr>
<?php } ?>
</table>

</div>
</body>

</html>