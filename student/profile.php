<?php
session_start();
$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");
?>

<head>
<style>

    .card{
 box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 10);  width: 800px;
  margin: auto;
        height: 590px;
 background-color:aliceblue;
  font-family: arial;
    }
    img{
        width:200px;
        height: 200px;
        border-radius: 50%;
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0,14);
    }
    label{
        color: green;
        text-transform: uppercase;
    }
    td{
       font-style: italic;
    
        text-transform: uppercase;
    }
    table{
        
        width: 600px;
        height: 300px;
        border: none ;
    }
</style>
 </head>

<?php
$sql="select * from student_reg where email='$user'";
$tbl=getDatas($sql);
$studentname=$tbl[0][1];
$housename=$tbl[0][2];
$district=$tbl[0][3];
	$city=$tbl[0][4];
$pincode=$tbl[0][5];
$dob=$tbl[0][7];
$email=$tbl[0][8];
$mobile=$tbl[0][9];
$photo=$tbl[0][10];
?>

<div class="w3_login">
   
			
       <br><br>
									
					<div class="card">
    
                        
 <img src="<?php echo $photo;?>" style="position:relative;left:300px;top:20px" >
    
 <table style="position:relative;left:200px;top:50px">
                <tr>
                    <td>
                        <label> Name:</label>
                    </td>
                    <td>
                       <b> <?php echo $studentname;?></b>
                      </td>
                </tr>
           <tr>
                    <td>
                        <label>Dob :</label>
                    </td>
                    <td>
                         <b> <?php echo $dob;?></b>
                      </td>
     </tr>
                  <tr>
                    <td>
                        <label>Mobile:</label>
                    </td>
                    <td>
                         <b> <?php echo $mobile;?></b>
                      </td>
     </tr>
      <tr>
                    <td>
                        <label> Email:</label>
                    </td>
                    <td>
                         <b> <?php echo $email;?></b>
                      </td>
     </tr>
      <tr>
                    <td>
                        <label>House Name :</label>
                    </td>
                    <td>
                         <b> <?php echo $housename;?></b>
                      </td>
     </tr>
      <tr>
                    <td>
                        <label>District:</label>
                    </td>
                    <td>
                         <b> <?php echo $district;?></b>
                      </td>
     </tr>
      <tr>
                    <td>
                        <label>City :</label>
                    </td>
                    <td>
                         <b> <?php echo $city;?></b>
                      </td>
     </tr>
      <tr>
                    <td>
                        <label>Pincode :</label>
                    </td>
                    <td>
                         <b> <?php echo $pincode;?></b>
                      </td>
     </tr>
               
                
				
			 <tr><td></td></tr>
                
            </table>
            
            <br><br><br>
            <br><br><br>
    <a class="aa" href="edit.php"><b>EDIT</b></a>
        <div class="clearfix"></div>
		
</div>

