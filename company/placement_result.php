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
    background-color: #17c3a2;
    color: white;
    height: 40px;
}
tr{
    height: 30px;
    border-bottom: 1px solid #ddd;
}

    </style>
 </head>
	<!--user--->
	
	<?php

//date_default_timezone_set('Asia/Calcutta');
//$d=date("Y-m-d");
//$dd=date_format($d,"y/m/d");
//echo $d;
$sql="select * from requisition_form where j_date='' and description=''";
					$tbl=getDatas($sql);
					if($tbl==null){
                        echo "<div style='position:relative;top:350px;color:blue;left:620px;'>No Result Updation.......</div>";
                    }
else
{
    for($i=0;$i<count($tbl);$i++)
					{
						for($j=0;$j<count($tbl[$i]);$j++)
						{
						}
                        
                        
?>

	
										<h1 style="position:relative;left:420px;top:120px;">RESULT UPDATION</h1>

				<table border="1" style="position:relative;width:900px;left:160px;top:150px;">
					<thead>
						<tr>
							<th>Name</th>
                            <th>Email</th>
                            <th>phone</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>TResult</th>
				       </tr>
					</thead>
					<?php
					
					
					?>
					<tbody><tr >
						<td><?php echo $tbl[$i][1];?></td>
						<td><?php echo $tbl[$i][2];?></td>
						<td><?php echo $tbl[$i][3];?>			 
						</td>
                       
							<td><?php echo $tbl[$i][6];?></td>
                        <td><?php echo $tbl[$i][8];?></td>
                        <td><a href="result.php?id=<?php echo $tbl[$i][0];?>">result</a></td>
										<?php 
					}
                        
                    }

					?>
							
					</tbody>
						
				
				</table>
		
	<!--user-->

