<?php 
session_start();
$user=$_SESSION['userid'];
include("../shares/db/mydatabase.inc");
include("top.php");
?>

<?php
$sql="select * from ccompany_reg where email='$user'";
$tbl=getDatas($sql);
 ?>
<html>
<head>
    <title>
        form</title></head>

<body>
    <style>
        label{
            color:crimson;
            font-family: serif;
            font-size: 20;
            padding: 10px;
        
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

    <h2>
      <center>PROFILE</center></h2>
       <div style="position:relative;left:600px;top:40px;">
<table>
    <tr>
        <td><label>companyname</label></td>
          <td><?php echo $tbl[0][1];?></td>
    </tr>
    <tr>
        <td><label>licence</label></td>
          <td><?php echo $tbl[0][2];?></td>
    </tr>
     <tr>
        <td><label>district</label></td>
          <td><?php echo $tbl[0][3];?></td>
    </tr>
     <tr>
        <td><label>city</label></td>
          <td><?php echo $tbl[0][4];?></td>
    </tr>
     <tr>
        <td><label>pincode</label></td>
          <td><?php echo $tbl[0][5];?></td>
    </tr>
    <tr>
        <td><label>mobile</label></td>
          <td><?php echo $tbl[0][6];?></td>
    </tr>
    <tr>
        <td><label>email</label></td>
        <td><?php echo $tbl[0][7];?></td>
    </tr>
    <tr>
        <td><label>photo</label></td>
          <td><?php echo $tbl[0][8];?></td>
    </tr>
    
        <tr>
            <button><a href="edit.php">EDIT PROFILE
                </a></button>
        </tr>
</table>
    </div>
    </body>
</html>

        
    

    