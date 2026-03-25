<?php
include("top.php");
?>

<html>
<head>
    <title>
        form</title>
    <style>
        label{
            color:indigo;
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
    
    
    </style>
    
    
</head>
<body>
    
    <h2>
        <center>
        INTERVIEW CALL</center></h2>
        
        <div style="position:relative;left:600px;top:40px;">
        <form action="" method="post">
            <table>
                <tr>
                    <div class="input-box">
                        <td><label><b>VENUE:</b></label></td>
                    <td><input type="text" name="venue" required /></td></div>
</tr>
<tr>
    <td><label><b>TIME:</b></label></td>
    <td><input type="time" name="time" required></td>
</tr>
                <tr>
    <td><label><b>DATE:</b></label></td>
    <td><input type="date" name="date" required></td>
</tr>


    <td>
        <input type="button" value="OK">
</td>
                     
</table>
</form>
    </div>
</body>
</html>
<?php
if(isset($_POST['venue'])){
    
   
    $venue=$_POST['venue'];
    $time=$_POST['time'];
    $date=$_POST['date'];

    $sql="INSERT INTO `requisition_from`(`name`, `email`, `phone`, `cv`, `student_id`, `date`, `venue`, `time`, `company`, `j_date`, `descripition`) VALUES";
    setDatas($sql);
    msgbox("Successfully Created");
       
}
?>