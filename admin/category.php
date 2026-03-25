<?php 
include("top.php");
include("../shares/db/mydatabase.inc");
?>

<html>
<head>
    <title>
        form</title>

    
    <style>
        {
            margin:0;
            padding: 0; 
            box-sizing: border-box;
            list-style:none;
            font-family: 'montserrat',sans-serif;
        }
        text{
            color: pink;
            font-size: 20;
        }
        
        
            input[type=text],select
        {
            border-radius: 10px;
            padding: 20px;
            height: 10px;
            width: 300px;
        
        }
        input[type=submit],select
        {
            border:none;
            background-color:orangered;
            border-radius: 20px;
            font-family: sans-serif;
            font-size: 20px;

        }
        input[type=submit]:hover{
            background-color:white;
            
        
    </style>
</head>
<body>
<h2><center>CATEGORY</center></h2>   
        <div style="position:relative;left:600px;top:40px;">
        <form action="" method="post">
<table>  
    <tr>
    <td><label><b>CATEGORY ID:</b></label></td>
    <td><input type="text" name="category_id" required></td>
</tr>   
<tr>
    <td><label><b>CATEGORY NAME:</b></label></td>
    <td><input type="text" name="category_name" required></td>
</tr>              
<tr>
    <td><input type="submit" value="button"></td>
</tr> 
</table>
</form>
</div>
</body>
</html>
<?php
if(isset($_POST['category_name'])){
    
   
    $cat_name=$_POST['category_name'];
    $sql="INSERT INTO `tbl_category`(`cat_name`) VALUES('$cat_name')";
    setDatas($sql);
    msgbox("Successfully Created");
       
}
?>