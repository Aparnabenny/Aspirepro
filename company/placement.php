<?php 
session_start();
$user=$_SESSION['userid'];
include("top.php");?>
<?php 
include("../shares/db/mydatabase.inc"); 
?>
<head>
<style>
 table{
                   border: 2px solid #111;
                   border-radius: 1em;
                   width: 80%;
                   margin-left:0px;
                   
               }
               th {
    background-color:chocolate;
    color: white;
    height: 40px;
				   text-align: center;
}
tr{
    height: 30px;
    border-bottom: 1px solid #ddd;
}
	td{
		text-align: center;
	}

    </style>
 </head>
	<!--user--->
	
	<?php

date_default_timezone_set('Asia/Calcutta');
$d=date("Y-m-d");
//$dd=date_format($d,"y/m/d");
//echo $d;
$sql="select * from requisition_form where date='$d'";
					$tbl=getDatas($sql);
					if($tbl==null){
                        echo "<div style='position:relative;top:350px;color:blue;left:620px;'>INTERVIEWS NOT SCHEDULED TODAY.......</div>";
                    }
else
{
?>

	
										<h1 style="position:relative;left:620px;top:120px;">TODAY'S INTERVIEW</h1>

				<table border="1" style="position:relative;width:1000px;left:260px;top:150px;">
					<thead>
						<tr>
							<th>Name</th>
                            <th>Email</th>
                            <th>phone</th>
                            <th>Date</th>
                            <th>Time</th>
				       </tr>
					</thead>
					<?php
					
					for($i=0;$i<count($tbl);$i++)
					{
						for($j=0;$j<count($tbl[$i]);$j++)
						{
						}
					?>
					<tbody><tr >
						<td><?php echo $tbl[$i][1];?></td>
						<td><?php echo $tbl[$i][2];?></td>
						<td><?php echo $tbl[$i][3];?>			 
						</td>
                       
							<td><?php echo $tbl[$i][6];?></td>
                        <td><?php echo $tbl[$i][8];?></td>
										<?php 
					}
}
					?>
							
					</tbody>
						
				
				</table>
		
	<!--user-->

