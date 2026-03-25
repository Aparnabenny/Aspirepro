

<?php 
include("../shares/db/mydatabase.inc"); 
include("top.php");
?>







<!--
	Author: W3layouts
	Author URL: http://w3layouts.com
	License: Creative Commons Attribution 3.0 Unported
	License URL: http://creativecommons.org/licenses/by/3.0/
-->
<!DOCTYPE html>
<html lang="en">
<head>
	<!-- Meta tags -->
	<title>General Application Form a Flat Responsive Widget Template :: w3layouts</title>
	<meta name="keywords" content="General Application Form Responsive widget, Flat Web Templates, Android Compatible web template, 
	Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<!-- stylesheets -->
	<link rel="stylesheet" href="css/style.css" type="text/css" media="all">
	
	<!-- google fonts  -->
	<link href="//fonts.googleapis.com/css?family=Alegreya+Sans:100,100i,300,300i,400,400i,500,500i,700,700i,800,800i,900,900i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese" rel="stylesheet">

</head>
<body>
	<div class="w3ls-banner">
	<div class="heading">
		<h1>General Application Form</h1>
	</div>
		<div class="container">
			<div class="heading">
				<h2>Please Enter Your Details</h2>
				<p>Fill the application form below and submit.</p>
			</div>
			<div class="agile-form">
				<form action="#" method="post">
					<ul class="field-list">
						<li class="name">
							<label class="form-label"> Company Name <span class="form-required"> * </span></label>
							<div class="form-input add">
								<span class="form-sub-label">
									<input type="text" name="companyname" placeholder="Company Name" required>
								</span>
							</div>
						</li>
						<li class="name">
							<label class="form-label"> License Number <span class="form-required"> * </span></label>
							<div class="form-input add">
								<span class="form-sub-label">
									<input type="text" name="license" placeholder="License Number" required>
								</span>
							</div>
						</li>
						<li class="name">
							<label class="form-label"> Company Name <span class="form-required"> * </span></label>
							<div class="form-input add">
								<span class="form-sub-label">
									<input type="text" name="companyname" placeholder="Company Name" required>
								</span>
							</div>
						</li>
						<li class="name">
							<label class="form-label"> Company Name <span class="form-required"> * </span></label>
							<div class="form-input add">
								<span class="form-sub-label">
									<input type="text" name="companyname" placeholder="Company Name" required>
								</span>
							</div>
						</li>
						<li class="name">
							<label class="form-label"> Company Name <span class="form-required"> * </span></label>
							<div class="form-input add">
								<span class="form-sub-label">
									<input type="text" name="companyname" placeholder="Company Name" required>
								</span>
							</div>
						</li>
						<li> 
							<label class="form-label"> E-Mail Address <span class="form-required"> * </span></label>
							<div class="form-input">
								<input type="email" name="email" placeholder="Mail@example.com" required>
							
							</div>
						</li>
						
					</ul>
					<div class="submit_btn">
						<input type="submit" value="Submit">
					</div>
				</form>	
			</div>
		</div>
		<div class="copyright">
			<p>© 2018 General Application Form. All rights reserved | Design by <a href="www.w3layouts.com">W3layouts</a></p> 
		</div>
	</div>
</body>
</html>











<html>
<head>
<title>company details</title>
<style>

input[type=text],input[type=email],input[type=date],input[type=time],input[type=password],select
{
	border-radius:3px;
	height:50px;
	width:300px;
}

input[type=submit],input[type=reset]
{
	background-color:tomato;
	color:white;
	border:none;
	width:70px;
	height:30px;
}
input[type=submit]:hover,input[type=reset]:hover
{
	background-color:red
}
table
{
	border-radius:3px;
	height:300px;
	cellspacing:300px;
	cellpadding:200px;
}
textarea
{
	border-radius:4px;
	height:50px;
	width:300px;
}


</style>
</head>
<body>
<center>

<form action="" method="post" enctype="multipart/form-data">
<table>
<h1>COMPANY DETAILS</h1><br><br>
<tr>
<td>
<label>COMPANY NAME:</label></td>
<td><input type="text" name="companyname"></td>
    </tr>
<tr>
<td>
<label>COMPANY LICENSE NUMBER:</label></td>
<td><input type="text" name="license"></td>
</tr>
    <tr>
<td>
<label>DISTRICT:</label></td>
<td>
<input type="text" name="district"></td></tr>
<tr>
<td>
<label>CITY:</label></td>
<td>
<input type="text" name="city"></td></tr>
<tr>
<td>
<label>PINCODE:</label></td>
<td>
<input type="text" name="pincode"></td></tr>
    <tr>
<td><label>MOBILE NUMBER:</label></td>
<td><input type="text" name="mobile"></td>
</tr>
<tr>
<td><label>E-MAIL:</label></td>
<td><input type="email" name="email"></td>
</tr>
<tr>
<td><label>PASSWORD:</label></td>
<td><input type="password" name="password"></td>
</tr>
<tr>
<td><label>CONFIRM PASSWORD:</label></td>
<td><input type="password" name="password1"></td></tr>
	<tr>
<td><label>UPLOAD PHOTO:</label></td>
<td><input type="file" name="file"></td></tr>
<tr>
    <td><input type="submit" name="submit" value="Save">&nbsp;&nbsp;&nbsp;&nbsp;</td>
    <td><input type="reset" name="reset" value="Reset"></td>
    </tr></table></form></center>
</body></html>






<?php

	$fldr = "../uploads";
	$allowedExts = array("jpg", "gif", "jpeg","mp4");
	$extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
	$f=$_FILES["file"]["name"];	
	$size = $_FILES["file"]["size"];
	if($_FILES["file"]["size"] > 5000000)
	{
		die("File Size is ".($size/1000000)."MB, Maximum allowed size is 5MB");
	}
	if ((($_FILES["file"]["type"] == "image/jpg")
	|| ($_FILES["file"]["type"] == "image/jpeg")
	|| ($_FILES["file"]["type"] == "image/gif")
	|| ($_FILES["file"]["type"] == "video/mp4"))
	
	&& ($_FILES["file"]["size"] <= 50000000)
	&& in_array($extension, $allowedExts)){
		if ($_FILES["file"]["error"] > 0)
		{
			echo "Return Code: " .$_FILES["file"]["error"]. "<br />";
		}
		else
		{
		if (file_exists("$fldr/" .$_FILES["file"]["name"]))
		{
			echo $_FILES["file"]["name"] . " already exists. ";
		}
		else
		{
			move_uploaded_file($_FILES["file"]["tmp_name"],"$fldr/" . $_FILES["file"]["name"]);
			

			$mv_name = $_FILES["file"]["name"];		
			$mv_type = $_FILES["file"]["type"];
				$fname=$fldr."/".$mv_name;
			$mv_size = $_FILES["file"]["size"];
			





$b=$_POST['companyname'];
$c=$_POST['license'];
$d=$_POST['district'];
$e=$_POST['city'];
$f=$_POST['pincode'];
$g=$_POST['mobile'];
$h=$_POST['email'];
$i=$_POST['password'];
$j=$_POST['password1'];
$k=$_POST['file'];
$sql="select ifnull(max(company_id),0)+1 from company_reg";
$tbl=getDatas($sql);
if($i==$j)
{
    $sql="insert into company_reg values('$tbl[0][0]','$b','$c','$d','$e','$f','$g','$h','$fname')";
setDatas($sql);
$sql="insert into login values('$h','$i','company','0')";
		setDatas($sql);
		msgbox('Successfully registered');
}
else
{
	msgbox('password mismatch');
}
	}
		}
	}

?>

