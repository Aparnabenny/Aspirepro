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
            color:darkblue;
            font-size: 20px;
        }
        input[type=text],input[type=password],select{
            width:200px;
            height:40px;
            border-radius: 5px;
            padding:10px;
            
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
        }
    </style>
    </head>
<body>
    <h2><center>STUDENT</center></h2>
        <div style="position:relative;left:600px;top:40px;">
        <form action="" method="post" enctype="multipart/form-data">
            <table>
                <tr>
                    <div class="input-box">
                    <td><label><b>FULL NAME:</b></label></td>
                    <td><input type="text" name="full_name" placeholder="Enter full name"
                    required /></td></div>
</tr>
<tr>
    <td><label><b>HOUSE NAME:</b></label></td>
    <td><input type=text name="house" required  ></td>
</tr>
<tr>
    <td><label><b>DISTRICT:</b></label></td>
    <td><select name="district">
        <option value="KASARAGOD">KASARAGOD</option>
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
    <td><label><b>CITY:</b></label></td>
    <td><input type=text name="city" required ></td>
</tr>  
 <tr>
    <td><label><b>PINCODE:</b></label></td>
    <td><input type=text name="pincode" required ></td>
</tr>       
<tr>
    <td><label><b>GENDER:</b></label></td>
    <td><input type="radio" name="gender" value="male">Male
    <input type="radio" name="gender" value="female">Female
    <input type="radio" name="gender" value="other">Other</td>
</tr>
<tr>
    <td><label><b>DATE OF BIRTH:</b></label></td>
    <td><input type="text"  name="date" required/></td>
</tr>

<tr>
    <td><label><b>EMAIL:</b></label></td>
    <td><input type="email" name="email" placeholder="Enter email address" required></td>
</tr>
 <tr>
    <td><label><b>PHONE:</b></label></td>
    <td><input type="text" name="phone" required/></td>
</tr>
<tr>
    <td><label><b>PHOTO:</b></label></td>
    <td><input type="file" name="file" required></td>
</tr>
<tr>
    <td><label><b>PASSWORD:</b></label></td>
    <td><input type="password" name="password" required/></td>
</tr>
<tr>
   <td><input type="submit" value="SIGN UP"></td>
   <td><input type="reset" value="RESET"></td>           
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



if(isset($_POST['full_name'])){
    
    $fullname=$_POST['full_name'];
    $housename=$_POST['house'];
    $district=$_POST['district'];
    $city=$_POST['city'];
    $pincode=$_POST['pincode'];
    $gender=$_POST['gender'];
    $dob=$_POST['date'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $photo=$_POST['photo'];
    $password=$_POST['password'];
    $sql="INSERT INTO `student_reg`(`studentname`, `housename`, `district`, `city`, `pincode`, `gender`, `dob`, `email`, `mobile`, `photo`) VALUES('$fullname','$housename','$district','$city','$pincode','$gender','$dob','$email','$phone','$fname')";
    setDatas($sql);
    
    $sql="INSERT INTO `login`(`username`, `password`, `type`, `status`) VALUES ('$email','$password','student','0')";
    setDatas($sql);
    msgbox("Successfully Created");
    
    
}
        }
        }
    }
?>