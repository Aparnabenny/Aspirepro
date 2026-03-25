<?php
session_start();
$user=$_SESSION['userid'];
include("top.php");
include("../shares/db/mydatabase.inc");
?>

<html>
<head>
    <title>
        form</title>
    <style>
        label
        {
            color:olivedrab;
            font-feature-settings: normal;
        }
                input[type=submit]:hover{
            background-color:orange;
            
        }
    
    </style>
   
</head>
<body>
    	<?php
	$sql="select companyname from ccompany_reg
	      where email='$user'";
	$tbl=getDatas($sql);
	?>
    
    <h2>
        <center>
        JOB VACANCIES</center></h2>
        
        <div style="position:relative;left:600px;top:40px;">
        <form action="" method="post">
            <table >
                <tr>
                    <div class="input-box">
                    <td><label>COMPANY NAME:</label></td>
                    <td><input type="text" name="c_name" value="<?php echo $tbl[0][0];?>"></td></div>
</tr>
<tr>
    <td><label> JOB CATEGROY:</label></td>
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
    <td><label>QUALIFICATION:</label></td>
    <td><input type="text" name="qualification"/></td>
</tr>

<tr>
    <td><label>NUMBER OF VACANCY:</label></td>
    <td><input type="text" name="num_vacancy"></td>
</tr>
<tr>
    <td><label>JOB DETAILS:</label></td>
    <td><input type="text" name="job_details"></td>
</tr>
<tr>
    <td><label>SALARY:</label></td>
    <td><input type="text" name="salary"/></td>
</tr>
                <tr>
    <td><label>JOB POSITION:</label></td>
    <td><input type="text" name="job_pos"/></td>
</tr>
                           <tr>
    <td><label>LAST DAY OF APPLICATION:</label></td>
    <td><input type="date" name="last_day"/></td>
</tr>
<tr>
    <td>
        <input type="submit" value="SUBMIT">
</td>
      
</tr>
                
</table>
</form>
</div>
</body>
</html>
<?php
      
if(isset($_POST['c_name'])){
    
    $a=$_POST['c_name'];
    $b=$_POST['category'];
    $c=$_POST['qualification'];
    $d=$_POST['num_vacancy'];
    $e=$_POST['job_details'];
    $f=$_POST['salary'];
    $g=$_POST['job_pos'];
    $h=$_POST['last_day'];
    
    $sql="select ifnull(max(job_id),0)+1 from vacancy";
$tbl=getDatas($sql);
    
    
    $sql= "insert into vacancy values('$tbl[0][0]','$a','$b','$c','$d','$e','$f','$g','$h','$user')";
setDatas($sql);
msgbox("Successfully submitted job_vacancy");

	
    
    $sql="INSERT INTO `vacancy`(`company_name`, `category`, `qualification`, `vacancy`, `jobdetails`, `salary`, `position`, `lastdate`,'company_id') VALUES('$companyname','$jobcategory','$qualification','$numberofvacancy',' $jobdetails',' $salary','$jobposition','$lastdayofapplication','$user')";
    setDatas($sql);
    msgbox("Successfully Created");
    
    
}
        
    
?>