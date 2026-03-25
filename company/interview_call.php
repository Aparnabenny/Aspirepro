<?php

include("../shares/db/mydatabase.inc"); 
include("top.php");
?>
<html>
<head>
<title>placement form</title>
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
<?php 
	if(isset($_GET['id'])){
		$id=$_GET['id'];
	}
	
	
	?>
	<div style="position:relative;border:groove;width:600px;height:500px;top:50px;">
<form action="" method="post">
<table>
	<br>
<h1>PLACEMENT FORM</h1><br><br>

<tr>
<td>
<label>VENUE:</label></td>
<td><input type="text" name="venue"></td>
</tr>
<tr>
<td>
<label>TIME:</label></td>
<td><input type="text" name="time"></td>
</tr>
<tr>
<td>
<label> DATE:</label></td>
<td>
<input type="date" name="date"></td></tr>


<tr><td></td>
	<td><input type="submit" name="submit1" value="Save">
		&emsp;
		<input type="reset" name="reset" value="Reset"></td></tr>
	</table>
		</form></div></center>
</body></html>
<?php
if(isset($_POST['venue'])){
	$a=$_POST['venue'];
	$b=$_POST['time'];
	$c=$_POST['date'];
	date_default_timezone_set('Asia/Calcutta');
//$d=date("Y-m-d");
$dd=date_format($c,"d-m-Y");
	$sql="update requisition_form set date='$dd',venue='$a',time='$b' where requisition_id='$id'";
	setDatas($sql);
	msgbox('success....');
}

?>