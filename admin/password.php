<?php
include("top.php");

?>



<html>
<head>
    <title>
        form</title>
        
</head>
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
    
    input[type=submit],select{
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
    <h2>
        <center>
        CHANGE PASSWORD</center></h2>
        
        <div style="position:relative;left:600px;top:40px;">
        <form action="" method="post">
            <table>
                <tr>
                    <td><label><b>Old password :</b></label></td>
    <td><input type="password" name="o_password"  placeholder="old password" required></td>
                   
</tr>
<tr>
    <td><label><b>New password:</b></label></td>
    <td><input type="password" name="n_password"  placeholder=" new password" required></td>
</tr>
                
    <tr>
        <td><label><b> Confirm new password:</b></label></td>
    <td><input type="password" name="cn_password" placeholder="confrim new password" required></td>

     
                    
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
if(isset($_POST['o_password'])){
    
    $o_password=$_POST['o_password'];
    $n_password=$_POST['n_password'];
    $cn_password=$_POST['cn_password'];
    
    msgbox("Successfully Created");
    
    
}


?>