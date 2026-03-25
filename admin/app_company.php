<div><?php include_once("../shares/db/mydatabase.inc");
include_once("top.php");
?>
</div>
	 
 <head>
<style>
     table, th, td {
         border: 2px solid;
         border-color:mediumblue;
         padding: 8px;
         text-align:left;
         
}
    th{
        color:lightskyblue;
    }
    td{
        color: black;
    }
    h2{
        color: skyblue;
        text-align: center;
        margin-bottom: 30px;
    }
    
     </style>
 </head>
<body>
  <div style="position:relative;top:40px;"/>
	<?php

$sql="select ccompany_reg.*,login.* from ccompany_reg join login on ccompany_reg.email=login.username where login.status='1'";
					$tbl=getDatas($sql);   
if($tbl==null){
	echo "<div style='position:relative;top:250px;color:blue;left:560px;'>No New Registrations.........</div>";
}
else
{
?>

										
     <h2>APPROVED COMPANY</h2>
				<table style="position:relative;width:500px;left:300px;">
					<thead>
						<tr>
							
							<th>photo</th>
							<th>company name</th>
                            <th>license</th>
                            <th>district</th>
                            <th>city</th>
                            <th>pincode</th>
                            <th>moblie</th>
                            <th>email</th> 
							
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
						
						<td><img src="<?php echo $tbl[$i][8];?>"height="50" width="50"></td> 
				        <td><?php echo $tbl[$i][1];?></td>							
                        <td><?php echo $tbl[$i][2];?></td>
                        <td><?php echo $tbl[$i][3];?></td>
                        <td><?php echo $tbl[$i][4];?></td>
                        <td><?php echo $tbl[$i][5];?></td>
                        <td><?php echo $tbl[$i][6];?></td>
                        <td><?php echo $tbl[$i][7];?></td>
                         
                        
						</tr>
						
					<?php 
					}
}
					?>
					</tbody>
				
				</table>
		
	<!--user-->
</body>