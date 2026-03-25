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
	height:600px;
	cellspacing:300px;
	cellpadding:200px;
}
textarea
{
	border-radius:4px;
	height:50px;
	width:300px;
}
    label{
        color: crimson;
    }

</style>
</head>
	<?php
	$sql="select companyname from company_reg
	      where email='$user'";
	$tbl=getDatas($sql);
	?>
<body>
<center>
<div style="position:relative;border:groove;width:800px;height:700px;top:50px;">
<form action="" method="post" >
<table>
<h1>JOB FORM</h1><br><br>
<tr>
<td>
<label>COMPANY NAME:</label></td>
<td><input type="text" name="companyname" value="<?php echo $tbl[0][0];?>"></td>
    </tr>
<tr>
<td>
<label>JOB CATEGORY:</label></td>
<td>
	<select name="category">
                            <option value="">--SELECT---</option>

<?php 
                            $sql="select * from tbl_category";
                            $tbl=getDatas($sql);
                            foreach($tbl as $dt){
                            ?>
                            <option value="<?php echo $dt[1];?>"><?php echo $dt[1];?></option>
                            <?php
                            }
                            ?>
                                     </select>
    </td>
</tr>
    <tr>
<td>
<label>QUALIFICATION:</label></td>
<td>
    
<input type="text" name="qualification"></td></tr>
<tr>
<td>
<label>NUMBER OF VACANCIES:</label></td>
<td>
<input type="text" name="vacancy"></td></tr>
<tr>
<td>
<label>JOB DETAILS:</label></td>
<td>
<input type="text" name="jobdetails"></td></tr>
<tr>
<td><label>SALARY:</label></td>
<td><input type="text" name="salary"></td>
</tr>
<tr>
<td><label>JOB POSITION:</label></td>
<td><input type="text" name="position"></td>
</tr>
<tr>
<td><label>LAST DAY OF APPLICATION:</label></td>
<td><input type="date" name="lastdate"></td>
</tr>

<tr>

<td>
    <input type="submit" value="submit">&nbsp;&nbsp;&nbsp;&nbsp;</td>
    <td><input type="reset"  value="Reset"></td>
    </tr></table></form>
    </div></center>
</body></html>

<?php

	
			if(isset($_POST['companyname'])){
$a=$_POST['companyname'];

$b=$_POST['category'];
$c=$_POST['qualification'];
$d=$_POST['vacancy'];
$e=$_POST['jobdetails'];
$f=$_POST['salary'];
$g=$_POST['position'];
$h=$_POST['lastdate'];
$i=$_POST['file'];
		

$sql="select ifnull(max(job_id),0)+1 from vacancy";
$tbl=getDatas($sql);
$sql= "insert into vacancy values('$tbl[0][0]','$a','$b','$c','$d','$e','$f','$g','$h','$user')";
setDatas($sql);
msgbox("Successfully submitted job_vacancy");

	}

?>
