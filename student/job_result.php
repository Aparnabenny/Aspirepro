<?php 
session_start();
$user=$_SESSION['userid'];
include("top.php");?>
<?php 
include("../shares/db/mydatabase.inc"); 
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
	<!--user--->
	
	<?php

//date_default_timezone_set('Asia/Calcutta');
//$d=date("Y-m-d");
//$dd=date_format($d,"y/m/d");
//echo $d;
if(isset($_GET['id'])){
    $id=$_GET['id'];

$sql="select j_date,description from requisition_form where requisition_id='$id'";
					$tbl=getDatas($sql);
    
					if($tbl==null)
                    {
                      echo "<div style='position:relative;top:350px;color:blue;left:620px;'>Sorry..Better Luck Next Time.........</div>";
                    }
else
{
   $des=$tbl[0][1];
    $date=$tbl[0][0];
    $sql="select company from requisition_form where requisition_id='$id'";
					$tbl=getDatas($sql);
   $d=$tbl[0][0];
    $sql="select company_id from vacancy where job_id='$d'";
    $tbl1=getDatas($sql);
    $c=$tbl1[0][0];
    //echo $c;
    $sql="select photo from company_reg where email='$c'";
                  $tbl=getDatas($sql); 
    $img=$tbl[0][0];
    //echo $img;
?>

	<br><br>
									
					<div class="card">
    <br><br>
 <img src="<?php echo $img;?>" style="position:relative;left:300px;top:20px" >
    
 <table style="position:relative;left:200px;top:50px">
                <tr>
                    <td>
                        <label> Letter:</label>
                    </td>
                    <td>
                       <b> <?php echo $des;?></b>
                      </td>
                </tr>
          
                 
               
                 <tr>
                    <td>
                        <label>Joining Date :</label>
                    </td>
                    <td>
                         <b> <?php echo $date;?></b>
                      </td>
     </tr>
				
			 <tr><td></td></tr>
                
            </table>
            
            
    
        <div class="clearfix"></div>
		
</div>


		<?php
}
}
?>
	<!--user-->

