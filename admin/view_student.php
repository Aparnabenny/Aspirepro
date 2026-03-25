<?php 
include_once("../shares/db/mydatabase.inc");
include_once("top.php");
  ?>
	<html>
 <head>
     <style>
     
     table, th, td {
         border: 1px solid;
         border-width: 1px;
         text-align: center;
}
     </style>
     
 </head>
<body>
    <h3><center>VIEW STUDENT</center></h3>
  <div style="position:relative;left:300px;top:40px;">
      
	<?php

$sql="select * from student_reg";
$tbl=getDatas($sql);
if($tbl==null){
	echo "<div style='position:relative;top:250px;color:blue;left:620px;'>No New Registrations.........</div>";
}
else
{
?>
				<table >
					<thead>
						<tr>
							<th>profile</th>
							<th>studentname</th>
                            <th>housename</th>
                            <th>district</th>
                            <th>city</th>
                            <th>pincode</th>
                            <th>gender</th>
                            <th>dob</th>
                            <th>email</th>
                            <th>mobile</th>
                            
                              
				       </tr>
					</thead>
					<?php
					
					for($i=0;$i<count($tbl);$i++)
					{
						for($j=0;$j<count($tbl[$i]);$j++)
						{
						}
					?>
					<tbody>
                        <tr>
                        <td><img src="<?php echo $tbl[$i][10];?>" height="50" width="50"></td> 
				        <td><?php echo $tbl[$i][1];?></td>							
                        <td><?php echo $tbl[$i][2];?></td>
                        <td><?php echo $tbl[$i][3];?></td>
                        <td><?php echo $tbl[$i][4];?></td>
                        <td><?php echo $tbl[$i][5];?></td>
                        <td><?php echo $tbl[$i][6];?></td>
                        <td><?php echo $tbl[$i][7];?></td>
                        <td><?php echo $tbl[$i][8];?></td>
                        <td><?php echo $tbl[$i][9];?></td>
                           
                        
                        </tr>
						
					<?php 
					}
}
					?>
					</tbody>
				
				</table>
		
	<!--user-->
    </div>
</body>
</html>