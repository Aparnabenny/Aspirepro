<?php
session_start();
include("../shares/db/mydatabase.inc");
include("top.php");
?>
<html>
<head>
<style>
    
    input[type=submit]{
            border: none;
            border-radius:5px;
            height: 25px;
            width:100px;
            background-color:orangered;
            color: white;
            cursor: pointer;
        }
         input[type=submit]:hover{
            background-color:orange;
    }
        </style>

</head>
<body>
    <div style="position:relative;left:600px;top:40px;">
        <form action="" method="post">
         
<table>
    <h1 style="color: orange;">LOGIN</h1>
<tr>
    <td style="color: orange;">
        <b>Username:</b>
    </td>
    <td>
        <input type="text" name="username" required>
    </td>
</tr>
<tr>
    <td style="color: orange;">
        <b>Password:</b>
    </td>
    <td>
        <input type="password" name="password" required>
    </td>
</tr>
<tr>
<td>
    <input type="submit">
</td>

</tr>

</table>
</form>
</div>
</body>
</html>



<?php
		if(isset($_POST['username']))
		{
		   $a=$_POST['username'];
		   $b=$_POST['password'];
		   
		 
             $sql="select type,status from login where username='$a' and password='$b'";
		   $tbl=getDatas($sql);
		   $msg=mysql_error();
		   if($tbl<0)
		   {
			   $msg="inavlid login";
			   echo "<font color='white'>".$msg."</font>";	
		   }
		   if($msg=="")
		   {
			   if(count($tbl)>0)
			   {
				   if($tbl[0][0]==student)
				   {
				   $_SESSION['userid']=$a;
				  nextPage( '../'.$tbl[0][0].'/index.php');
			   
				   }
				   
				  else if($tbl[0][1]==company)
				   {
				   $_SESSION['userid']=$a;
				  nextPage( '../'.$tbl[0][0].'/index.php');
			 
				   }
				   else{
					 $_SESSION['userid']=$a;
				  nextPage( '../'.$tbl[0][0].'/index.php');
			   }
			   
			   }
			   else{
				   
				   $msg="invalid";
				   echo"<script>alert('Invalid login !!!');</script>";
				echo "<script> parent.location.href='../common/login.php'; </script>";
			   }
				
		   
		}
		}
		
		?>
