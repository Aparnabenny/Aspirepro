<?php 
session_start();
$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");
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
    background-color: coral;
    color: white;
    height: 40px;
				   text-align: center;
}
	td{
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


$sql="select * from requisition_form where student_id='$user'";
					$tbl=getDatas($sql);
if($tbl==null)
{
   echo "<div style='position:relative;top:350px;color:blue;left:620px;'>No Interview Calls.........</div>";
}
else
{
for($i=0;$i<count($tbl);$i++)
					{
						for($j=0;$j<count($tbl[$i]);$j++)
						{
						}
                       
?>
	

	
										<h1 style="position:relative;left:520px;top:120px;">INTERVIEW INFORMATION</h1>

				<table border="1" style="position:relative;width:1100px;left:220px;top:150px;">
					<thead>
						<tr>
							<th>Company</th>
                            <th>Job Role</th>
                            <th>Interview Date</th>
                            <th>Interview Venue</th>
                           <th>Interview Time</th>
                                  <th>RESULT</th>                   
				       </tr>
					</thead>
					<?php
					
					
                        $id=$tbl[$i][9];
                        $sql="select company_name,position from vacancy where job_id='$id'";
                        $tbl1=getDatas($sql);
					?>
					<tbody><tr >
						<td><?php echo $tbl1[0][0];?></td>
                        <td><?php echo $tbl1[0][1];?></td>
						<td><?php echo $tbl[$i][6];?></td>
						<td><?php echo $tbl[$i][7];?></td>
						<td><?php echo $tbl[$i][8];?>			 
						</td>
                      
                        <td><a href="job_result.php?id=<?php echo $tbl[$i][0];?>">Result</a>			 
						</td>
                        					<?php 
					}
                        
}
					?>
					</tbody>
				
				</table>
		
	<!--user-->
