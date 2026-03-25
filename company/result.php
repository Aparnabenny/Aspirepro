<?php include("top.php");?>
<?php 
include("../shares/db/mydatabase.inc"); 
?>
<html>
<head>
<title>result form</title>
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
    <?php
    if(isset($_GET['id'])){
        $a=$_GET['id'];
    }
    
    ?>
<body>
<center>

<form action="" method="post">
<table>
<h1>RESULT FORM</h1><br><br>
<tr>
<td>
<label>Descripiton:</label></td>
    <td><textarea  name="des"></textarea>
    <input type="text" hidden name="id" value="<?php echo $a;?>">
    </td>
</tr>

<tr>
<td>
<label>DATE OF JOINING:</label></td>
<td>
<input type="date" name="doj"></td></tr>
   

     <br><br>
<tr>
    <td>
        <center><input type="submit" name="submit1" value="Save">&nbsp;&nbsp;&nbsp;&nbsp;</center></td>
    <td><center><input type="reset" name="reset" value="Reset"></center></td>
    </tr>
    </table> </form></center>
</body></html>

<?php

if(isset($_POST['des']))
{
//$sql="select ifnull(max(placement_id),0)+1 from result";
//$tbl=getDatas($sql);
    $aa=$_POST['id'];
$a=$_POST['des'];

$c=$_POST['doj'];
    date_default_timezone_set('Asia/Calcutta');
//$d=date("Y-m-d");
$dd=date_format($c,"d-m-Y");
    $sql="update requisition_form set j_date='$dd',description='$a' where requisition_id='$aa'";
setDatas($sql);
		msgbox('Successfully submitted result form');
}
?>
