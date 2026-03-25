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
	
	

	
										<h1 style="position:relative;left:420px;top:120px;">JOB INFORMATION</h1>

				<table border="1" style="position:relative;width:900px;left:160px;top:150px;">
					<thead>
						<tr>
							<th>Company Name</th>
                            <th>Job Category</th>
                            <th>Qualification</th>
                            <th>Number of Vacancies</th>
                           <th>Job Details</th>
                           <th>Salary</th>
                           <th>Job Position</th>
                          <th>Last day of application</th>
                            <th>Apply for</th>
				       </tr>
					</thead>
					<?php
					$sql="select * from vacancy";
					$tbl=getDatas($sql);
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
                        <td><?php echo $tbl[$i][4];?>
							 
						</td>
						<td><?php echo $tbl[$i][5];?>
							 
						</td>
                        <td><?php echo $tbl[$i][6];?>
							 
						</td>
                        <td><?php echo $tbl[$i][7];?>
							 
						</td>
                        <td><?php echo $tbl[$i][8];?>
							 
						</td>
                        <td>
							<a href="application.php?id=<?php echo $tbl[$i][0];?>">APPLY JOB</a>
							</td>
                        
					<?php 
					}
					?>
					</tbody>
				
				</table>
		
	<!--user-->
