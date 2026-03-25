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
        }  
        input[type=text]{
            width:200px;
            height:30px;
            border-radius: 10px;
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
    </style>
    </head>
<body>
    <h2>
        <center>
        FEED BACK</center></h2>
        
        <div style="position:relative;left:600px;top:40px;">
        <form action="" method="post">
            <table>
                <tr>
                    <div class="input-box">
                        <td><label><b>NAME:</b></label></td>
                    <td><input type="text" name="name"  /></td></div>
</tr>
                <tr>
                    <td><label><b>FEED BACK:</b></label></td>
    <td><input type="text" name="feedback" /></td>
</tr>
                <tr>
    <td>
        <input type="submit" value="SUBMIT">
</td>
            </table>
</form>
    </div>
</body>
</html>
<?php

if(isset($_POST['name'])){
    
    $f_name=$_POST['name'];
    $feedback=$_POST['feedback'];
    
    $sql="INSERT INTO `feedback_student`(`name`, `feedback`) VALUES (' $f_name','$feedback')"; 
     
    setDatas($sql);

    msgbox("Successfully Created");    
}

?>