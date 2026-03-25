
<?php
session_start();
$user=$_SESSION['userid'];
include("../shares/db/mydatabase.inc");
include("top.php");
?>




<html>
<head>
    <title>
        form</title>
    <style>
        label{
            color: olive;
            font-size: 20px;
            font-style:normal;
        }
        
        input[type=submit]{
            border: none;
            border-radius:5px;
            height: 25px;
            width:100px;
            background-color:orange;
            color: white;
            cursor: pointer;
        }
     input[type=text],select{
            width:200px;
            height:30px;
            border-radius: 5px;
    
    </style>
    
    
</head>
<body>
    <?php
    $sql="select student from mark where student='$user'";
    $tbl=getDatas($sql);
    if($tbl!=null){
		 echo "<div style='position:relative;top:350px;color:blue;left:620px;'>you are already submitted your marks.........</div>";
       
    }
    else
    {
    ?>
    <h2>
        <center>
        MARK</center></h2>
        
        <div style="position:relative;left:600px;top:40px;">
        <form action="" method="post">
            <table>
                <tr>
                    <h4>SSLC</h4>
                    <div class="input-box">
                    <td><label>PERCENTAGE IN 10:</label></td>
                    <td><input type="text" name="per_10" required /></td></div>
</tr>

<tr>
    <td><label>YEAR OF PASSING:</label></td>
    <td><input type="text" name="yr_pass" required></td>
</tr>
<tr>
    <td><label>INSTITUTE NAME:</label></td>
    <td><input type="text" name="ins_name" required></td>
</tr>
                <td><h4>HIGH SCHOOL</h4></td>
<tr>
    <td><label>PERCENTAGE IN 12:</label></td>
    <td><input type="text" name="per_12" required/></td>
</tr>
                
<tr>
    <td><label>YEAR OF PASSING:</label></td>
     <td><input type="text" name="yrs_pass" required></td>
</tr>
<tr>
    <td><label>INSTITUTE NAME:</label></td>
    <td><input type="text" name="inst_name" required></td>
</tr>
                <td><h4>DEGREE</h4></td>
<tr>
    <td><label>PERCENTAGE IN DEGREE:</label></td>
    <td><input type="text" name="per_deg" required/></td>
</tr>
                <tr>
    <td><label>YEAR OF PASSING:</label></td>
    <td><input type="text" name="yer_pass" required/></td>
</tr>
                     <tr>
    <td><label>INSTITIUTE NAME:</label></td>
    <td><input type="text" name="int_name" required/></td>
</tr>
                     <tr>
    <td><label>STREAM OF STUDY:</label></td>
    <td><input type="text" name="stream" required/></td>
</tr>
                     <tr>
    <td><label>SPECIALIZATION:</label></td>
    <td><input type="text" name="specialization" required/></td>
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

if(isset($_POST['per_10'])){
    $sql="select ifnull(max(mark_id),0)+1 from mark";
$tbl=getDatas($sql);
    $percentagein10=$_POST['per_10'];
    $yearof10=$_POST['yr_pass'];
    $instituteof10=$_POST['ins_name'];
    $percentagein12=$_POST['per_12'];
    $yearof12=$_POST['yrs_pass'];
    $instituteof12=$_POST['inst_name'];
    $percentageindegree=$_POST['per_deg'];
    $yearofdegree=$_POST['yer_pass'];
    $instituteofdegree=$_POST['int_name'];
    $streamofstudy=$_POST['stream'];
    $specialization=$_POST['specialization'];
    //$student=$_POST['student'];
    $sql="INSERT INTO `mark`(`ten`, `tenyear`, `name`, `twelve`, `twelveyear`, `iname`, `degree`, `degyear`, `insname`, `stream`, `special`,`student`)VALUES('$percentagein10','$yearof10',' $instituteof10','$percentagein12','$yearof12',' $instituteof12','$percentageindegree  ','$yearofdegree','$instituteofdegree','$streamofstudy','$specialization','$user')"; 
    setDatas($sql);

    msgbox("Successfully Created");    
}
    }
?>