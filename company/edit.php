<?php 
session_start();
$user=$_SESSION['userid'];
include("../shares/db/mydatabase.inc");
include("top.php");
//echo $user;
?>

<html>
<head>
    <title>
        form</title>
  
    <style>
        label{
            color:crimson;
            font-family: serif;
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
$sql="select * from ccompany_reg  where email='$user'";
$tbl=getDatas($sql);
?>
    
 <h2><center>PROFILE</center></h2>
    <div style="position:relative;left:600px;top:40px;">
      <table>
        <form action="" method="post">
          <tr>
            <td><label>companyname</label></td>
              <td><input type="text" name="cname" value="<?php echo $tbl[0][1];?>" required></td>
          </tr>
          <tr>
            <td><label>licence</label></td>
              <td><input type="text" name="lic" value="<?php echo $tbl[0][2];?>" required></td>
          </tr>
          <tr>
            <td><label>mobile</label></td>
              <td><input type="text" name="mobile" value="<?php echo $tbl[0][6];?>" required></td>
          </tr>
          <tr>
            <td> 
                <input type="submit" value="submit">
            </td>
        </tr>
        </form>
     </table>
   </div>
 </body>
</html>
<?php
if(isset($_POST['cname']))
{
    $cname=$_POST['cname'];
    $lic=$_POST['lic'];
    $mobile=$_POST['mobile'];
    
    $sql="update ccompany_reg set companyname='$cname',license='$lic',mobile='$mobile' where email='$user'";
    setDatas($sql);
    msgbox("success");
    nextpage("profile.php");
}
?>