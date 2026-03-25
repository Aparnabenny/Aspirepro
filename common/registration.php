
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
            color: tomato;
            font-size: 20px;
        }
        input[type=text],input[type=password],select{
            width:200px;
            height:30px;
            border-radius: 5px;
        }
        textarea{
              width:200px;
            height:60px;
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
        input[type=email],select{
            width:200px;
            height:30px;
            border-radius: 5px;
        }
        input[type=number],select{
            width:200px;
            height:30px;
            border-radius: 5px;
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
    
    <h2>
        <center>
        REGISTRATION FORM</center></h2>
        
        <div style="position:relative;left:600px;top:40px;">
        <form action="" method="post">
            <table>
                <tr>
                    <div class="input-box">
                    <td><label>FULL NAME:</label></td>
                    <td><input type="text" name="f_name" placeholder="Enter fullname"
                               required /></td></div>
</tr>
<tr>
    <td><label>ADDRESS:</label></td>
    <td><textarea rows="5" cols="10" name="address"  required></textarea></td>
</tr>
<tr>
    <td><label>GENDER:</label></td>
    <td><input type="radio" name="gender" value="male" required>Male
    <input type="radio" name="gender" value="female" required>Female
    <input type="radio" name="gender" value="other" required>Other</td>
</tr>
<tr>
    <td><label>COURSE:</label></td>
    <td><input type="text" name="course" required/></td>
</tr>
<tr>
    <td><label>DISTRICT:</label></td>
    <td><select name="district" required>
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
    <td><label>EMAIL:</label></td>
    <td><input type="email" name="email" placeholder="Enter email address" required></td>
</tr>
<tr>
    <td><label>PASSWORD:</label></td>
    <td><input type="password" name="password" required/></td>
</tr>
                <tr>
    <td><label>PHONE NUMBER:</label></td>
    <td><input type="text" name="phn_number" required/></td>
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