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
                   border-radius: 4px;
                   width: 80%;
                   margin-left:0px;
                   
               }
               th {
    background-color:cadetblue;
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

$sql="select * from requisition_form where ";
					$tbl=getDatas($sql);
					if($tbl==null){
                         echo "<div style='position:relative;top:350px;color:blue;left:620px;'>No Applications.......</div>";
                    }
else
{
?>

	
										<h1 style="position:relative;left:620px;top:120px;">JOB APPLICATIONS</h1>

				<table border="1" style="position:relative;width:900px;left:300px;top:150px;">
					<thead>
						<tr>
							<th>Name</th>
                            <th>Email</th>
                             <th>phone</th>
                            <th>Resume</th>
                            
                            <th>Show</th>
                           
                            <th>Call Interview</th>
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
						<td><?php echo $tbl[$i][3];?></td>
                       <td><a href="download.php?f=<?php echo $tbl[$i][4];?>">Download Resume</a></td>
                            <td><a href="view_mark.php?id=<?php echo $tbl[$i][0];?>">SHOW </a></td>
							<td><a href="interview_call.php?id=<?php echo $tbl[$i][0];?>">CALL INTERVIEW</a></td>
										<?php 
					}
}
					?>
							
					</tbody>
						
				
				</table>
		
	<!--user-->
