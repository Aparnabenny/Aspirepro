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
            padding: 0;box-sizing: border-box;
            list-style:none;
            font-family: 'montserrat',sans-serif;
        }
    
        label{
            color: blueviolet;
            font-size: 20px;
        }
         input[type=text],input[type=password],select{
             border-radius: 5px;
            width:200px;
            height:30px;
            border-radius: 5px;
        }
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
            input[type=reset]{
             border:none;
            border-radius:5px;
            height:25px;
            width:100px;
             color: white;
            background-color:orangered;
        }
        input[type=reset]:hover{
            background-color: orange;
    </style>
    </head>
<body>
    <h2>
        <center>
        COMPANY</center></h2>
        
        <div style="position:relative;left:600px;top:40px;">
        <form action="" method="post" enctype="multipart/form-data">
            <table>
                <tr>
                    <div class="input-box">
                    <td><label>COMPANY NAME:</label></td>
                    <td><input type="text" name="com_name" /></td></div>
</tr>
<tr>
    <td><label>LICENCE NUMBER:</label></td>
    <td><input type="text" name="lic_number"></td>
</tr>
     <tr>
    <td><label>DISTRICT:</label></td>
    <td><select name="district">
        <option value="KASARAGOD" selected>KASARAGOD</option>
        <option value="KANNUR">KANNUR</option>
        <option value="KOZHIKODE">KOZHIKODE</option>
        <option value="WAYANAD" >WAYANAD</option>
        <option value="MALAPURAM" >MALAPURAM</option>
        <option value="PALAKKAD">PALAKKAD</option>
        <option value="THRISSUR">THRISSUR</option>
        <option value="ERNAKULAM">ERNAKULAM</option>
        <option value="IDUKKI">IDUKKI</option>
        <option value="KOTTAYAM">KOTTAYAM</option>
        <option value="ALAPPUZHA">ALAPPUZHA</option>
        <option value="PATHANAMTHITTA">PATHANAMTHITTA</option>
        <option value="KOLLAM">KOLLAM</option>
        <option value="THIRUVANANTHAPURAM">THIRUVANANTHAPURAM</option>
</select>
</td>
</tr>
<tr>
    <td><label>CITY:</label></td>
    <td><input type=text name="city" required ></td>
</tr>             
    <tr>
    <td><label>PINCODE:</label></td>
    <td><input type="text" name="pincode" required ></td>
</tr>          
 <tr>
    <td><label>PHONE:</label></td>
    <td><input type="text" name="phone" required/></td>
</tr>              
<tr>
    <td><label>EMAIL:</label></td>
    <td><input type="email" name="email" placeholder="Enter email address" required></td>
</tr>         
 <tr>
    <td><label>PHOTO:</label></td>
    <td><input type="file" name="file"  required></td>
</tr>
 <tr>
    <td><label>PASSWORD:</label></td>
    <td><input type="password" name="password" required/></td>
</tr>
<tr>
    <td>
        <input type="submit" value="SIGN UP">
</td>
<td>
    <input type="reset" value="RESET">
</td>           
</tr>               
</table>
</form>
</div>
</body>
</html>
<?php
$fldr = "../upload";
	$allowedExts = array("jpg", "gif", "jpeg","mp4");
	$extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
	$f=$_FILES["file"]["name"];
	
	$size = $_FILES["file"]["size"];
	if($_FILES["file"]["size"] > 5000000)
	{
		die("File Size is ".($size/1000000)."MB, Maximum allowed size is 5MB");
	}
	if ((($_FILES["file"]["type"] == "image/jpg")
	|| ($_FILES["file"]["type"] == "image/jpeg")
	|| ($_FILES["file"]["type"] == "image/gif")
	|| ($_FILES["file"]["type"] == "video/mp4"))
	
	&& ($_FILES["file"]["size"] <= 50000000)
	&& in_array($extension, $allowedExts)){
		if ($_FILES["file"]["error"] > 0)
		{
			echo "Return Code: " .$_FILES["file"]["error"]. "<br />";
		}
		else
		{
		if (file_exists("$fldr/" .$_FILES["file"]["name"]))
		{
			echo $_FILES["file"]["name"] . " already exists. ";
		}
		else
		{
			move_uploaded_file($_FILES["file"]["tmp_name"],"$fldr/" . $_FILES["file"]["name"]);
			

			$mv_name = $_FILES["file"]["name"];		
			$mv_type = $_FILES["file"]["type"];
				$fname=$fldr."/".$mv_name;
			$mv_size = $_FILES["file"]["size"];



if(isset($_POST['com_name'])){
    
    $companyname=$_POST['com_name'];
    $licencenumber=$_POST['lic_number'];
    $district=$_POST['district'];
    $city=$_POST['city'];
    $pincode=$_POST['pincode'];
    $phone=$_POST['phone'];
    $email=$_POST['email'];
    $photo=$_POST['photo'];
    $password=$_POST['password'];
    $sql="INSERT INTO `ccompany_reg`( `companyname`, `license`, `district`, `city`, `pincode`, `mobile`, `email`, `photo`)
    VALUES('$companyname','$licencenumber','$district','$city','$pincode','$phone','$email','$fname')";
    setDatas($sql);
    
    $sql="INSERT INTO `login`(`username`, `password`, `type`, `status`) VALUES ('$email','$password','company','0')";
    setDatas($sql);
    msgbox("Successfully Created");    
}
        }
        }
    }
?>
