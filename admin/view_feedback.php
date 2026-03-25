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
    <h3>FEED BACK</h3>
  <div style="position:relative;left:10;top:40px;">
      
	<?php

$sql="select * from feedback_student";
$tbl=getDatas($sql);
if($tbl==null){
	echo "<div style='position:relative;top:250px;color:blue;left:620px;'>No feedback.........</div>";
}
else
{
?>
				<table >
					<thead>
						<tr>
							<th>Name</th>
                            <th>Feedback</th> 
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
                      
                        <td><?php echo $tbl[$i][1];?></td>
                        <td><?php echo $tbl[$i][2];?></td>
                        
                        </tr>
						
					<?php 
					}
}
					?>
                    </tbody>
				</table>

    </div>
    </center>
</body>
</html>