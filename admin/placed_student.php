<?php include_once("../shares/db/mydatabase.inc");
include_once("top.php");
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
    background-color: brown;
    color: white;
    height: 40px;
				   text-align: center;
}
tr{
    height: 30px;
    border-bottom: 1px solid #ddd;
}

    </style>
 </head>
	<!--user--->

	<?php

$sql="select requisition_form.*,vacancy.* from requisition_form join vacancy on requisition_form.company=vacancy.job_id";
					$tbl=getDatas($sql);
if($tbl==null){
	echo "<div style='position:relative;top:350px;color:blue;left:620px;'>No Placement .........</div>";
}
else
{
?>
										<h1 style="position:relative;left:520px;top:120px;">PLACEMENT INFORMATION</h1>

				<table border="1" style="position:relative;width:1200px;left:160px;top:150px;">
					<thead>
						<tr>
							<th>Student Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Company Name</th>
                            <th>Job Position</th>
                           
                         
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
						<td><?php echo $tbl[$i][13];?>
						<td><?php echo $tbl[$i][17];?>
						
						</tr>
						
					<?php 
					}
}
					?>
					</tbody>
				
				</table>
		
	<!--user-->
