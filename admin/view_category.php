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
    <center>
    <h3>VIEW CATEGORY</h3>
  <div style="position:relative;left:10;top:40px;">
      
	<?php

$sql="select * from tbl_category";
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
							<th>Category id</th>
							<th>Category name</th>
                            
                              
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
                      
                        <td><?php echo $tbl[$i][0];?></td>
                        <td><?php echo $tbl[$i][1];?></td>
                           
                        
                        </tr>
						
					<?php 
					}
}
					?>
                    
					</tbody>
				
				</table>
      
		
	<!--user-->
    </div>
    </center>
</body>
</html>