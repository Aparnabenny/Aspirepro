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
            color:olive;
            font-family: sans-serif;
            font-size: 20;
            padding: 5px;
        
        }
        input[type=password],select{
            width:200px;
            height:30px;
            border-radius: 5px;
        }
    
    input[type=edit],select{
            border: none;
            border-radius:5px;
            height: 25px;
            width:100px;
            background-color:orangered;
            color: white;
            cursor: pointer;
        }
        input[type=]:hover{
            background-color:orange;
            
        }
    </style>
    </head>
<body>
    
<?php
$sql="select * from student_reg  where email='$user'";
$tbl=getDatas($sql);
 ?>
    
    <h2>
        <center>
    PROFILE</center></h2>
     <div style="position:relative;left:600px;top:40px;">
     


    <table>
   <tr>
        <td><label><b>Studentname</b></label></td>
        <td><?php echo $tbl[0][1];?></td>
       </tr>
    <tr>
        <td><label><b>Housename</b></label></td>
        <td><?php echo $tbl[0][2];?></td></tr>
        <tr>
            <td><label><b>District</b></label></td>
            <td><?php echo $tbl[0][3];?></td>
        </tr><tr>
            <td><label><b>City</b></label></td>
            <td><?php echo $tbl[0][4];?></td>
        </tr>
        <tr>
            <td><label><b>Pincode</b></label></td>
            <td><?php echo $tbl[0][5];?></td>
        </tr>
        <tr>
            <td><label><b>Gender</b></label></td>
            <td><?php echo $tbl[0][6];?></td>
        </tr>
        <tr>
            <td><label><b>Dob</b></label></td>
            <td><?php echo $tbl[0][7];?></td>
        </tr>
        <tr>
            <td><label><b>Email</b></label></td>
            <td><?php echo $tbl[0][8];?></td>
        </tr>
        <tr>
            <td><label><b>Mobile</b></label></td>
            <td><?php echo $tbl[0][9];?></td>
        </tr>
        
        <tr>
            <button><a href="edit.php">EDIT PROFILE
                </a></button>
        </tr>
    </table>
    
    </div>
    
</body>
</html>