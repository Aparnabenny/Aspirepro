

<?php 
include("../shares/db/mydatabase.inc"); 
include("top.php");
?>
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
	<br>
	<br>
	<br>
	<br>
	<br>
	<br>
	<br>
	<br>
<table>
	<tr>
	<td>
		<img src="School-Bag-PNG-Transparent-Image.png" width="300" height="300">
		</td>
		<td>
		<img src="Register-Cleaning-Company-in-Singapore.jpg" width="300" height="300">
		</td>
	</tr>
	<tr>
		<td><a href="student.php"><h1>STUDENT</h1></a>
		</td>
		<td><a href="company.php"><h1>COMPANY</h1></a>
		</td></tr>
</table></form></center>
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

