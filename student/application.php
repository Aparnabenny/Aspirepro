<?php
session_start();
$user=$_SESSION['userid'];
include("../shares/db/mydatabase.inc"); 
include("top.php");
?>
<html>
<head>
<title>job form</title>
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
	cell spacing:300px;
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
    <?php
    if(isset($_GET['id'])){
        $id=$_GET['id'];
    }
    
    ?>

<form action="" method="post" enctype="multipart/form-data">
<table>
<h1>JOB FORM</h1><br><br>
<tr>
<td>
<label>NAME:</label></td>
<td><input type="text" name="name">
    <input type="text" name="id" hidden="" value="<?php echo $id;?>">
    </td>
    </tr>
    <tr>
<td>
<label>mail:</label></td>
<td>
    
<input type="text" name="email" value="<?php echo $user;?>" readonly></td></tr>
<tr>
<td>
<label>phone:</label></td>
<td>
<input type="text" name="phone"></td></tr>
<tr>
<td><label>upload cv:</label></td>
<td><input type="file" name="file"></td>
</tr>
<tr>

<td>
    <input type="submit" value="submit">&nbsp;&nbsp;&nbsp;&nbsp;</td>
    <td><input type="reset"  value="Reset"></td>
    </tr></table></form></center>
</body></html>

<?php

	$fldr = "../uploads";
	$allowedExts = array("jpg", "gif", "jpeg","pdf");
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
	|| ($_FILES["file"]["type"] == "application/pdf"))
	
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
			
			
$a=$_POST['name'];
$b=$_POST['email'];
$c=$_POST['phone'];
$d=$_POST['file'];
            $aa=$_POST['id'];
		

$sql="select ifnull(max(requisition_id),0)+1 from requisition_form";
$tbl=getDatas($sql);
$sql= "insert into requisition_form values('$tbl[0][0]','$a','$b','$c','$fname','$user',' ',' ',' ','$aa','','')";
setDatas($sql);
msgbox("Successfully submitted application form");
}
        }
	}


?>




