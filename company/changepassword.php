<div>
<?php session_start();
$username=$_SESSION['userid']; 
include("../shares/db/mydatabase.inc");
include("top.php");

?>
</div>
<html>
<head>
    <title>
        form</title>
    <style>
        label{
            color:darkred;
            font-size: 20px;
        }
        input[type=button]{
            border: none;
            border-radius:5px;
            height: 25px;
            width:100px;
            background-color:orangered;
            color: white;
            cursor: pointer;
        }
                input[type=button]:hover{
            background-color:orange;
            
        }
    </style>
        
</head>
<body>
    
    <h2>
        <center>
        CHANGE PASSWORD</center></h2>
        
        <div style="position:relative;left:600px;top:40px;">
        <form action="" method="post">
            <table>
                <tr>
                     <td><label> Old password :</label></td>
    <td><input type="password" name="pw"  placeholder="old password"></td>
                   
</tr>
<tr>
    <td><label>New password:</label></td>
    <td><input type="password" name="npwd"  placeholder=" new password"></td>
</tr>
                
    <tr>
    <td><label> Confirm new password:</label></td>
    <td><input type="password" name="cnpwd" placeholder="confrim new password"></td>

     
                    
    <tr>
    <td>
        <input type="submit" value="submit">
</td>
            </tr>
          
</table>
</form>
    </div>
</body>
</html>
<?php
if(isset($_POST["pw"])){
    $oldpwd=$_POST["pw"];
    $newpwd=$_POST["npwd"];
    $cpwd=$_POST["cnpwd"];
    $sql="select password from login where password='$oldpwd' and username='$username'";
    $tbl=getDatas($sql);
    echo $dt[0][0];
    if($tbl!=null)
    {
        if($newpwd==$cpwd)
        {
            $sql2="update login set password='$newpwd' where username='$username' and type='company'";
            setDatas($sql2);
            echo"<script>alert('success');</script>";
            }
        else{
            msgbox('password mismatch');
            
        }
    }
}
?>