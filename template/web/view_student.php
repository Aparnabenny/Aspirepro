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
if(isset($_GET['id'])){
	
	$id=$_GET['id'];
	$m=$_GET['mode'];
	if($m=="app"){
		$sql="update login set status='1' where username='$id'";
		setDatas($sql);
		
	}
	else
	{
		$sql="update login set status='0' where username='$id'";
		setDatas($sql);
	}
}
?>
	
	

	
										<h1 style="position:relative;left:420px;top:120px;">STUDENT INFORMATION</h1>

				<table border="1" style="position:relative;width:900px;left:160px;top:150px;">
					<thead>
						<tr>
							<th>Name</th>
                            <th>House Name</th>
                            <th>District</th>
                            <th>City</th>
                            <th>Pincode</th>
                            <th>Gender</th>
                            <th>Dob</th>
                            <th>Email</th>
                            <th>Mobile</th>
                          <th colspan="2">Approval</th>
                         
				       </tr>
					</thead>
					<?php
					$sql="select * from student_reg";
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
						<td><?php echo $tbl[$i][4];?>
						<td><?php echo $tbl[$i][5];?>
						<td><?php echo $tbl[$i][6];?>
						<td><?php echo $tbl[$i][7];?>
						<td><?php echo $tbl[$i][8];?>
						<td><?php echo $tbl[$i][9];?>
						<td><a href="?id=<?php echo $tbl[$i][8];?>&mode=app">Approved</a></td>
						<td><a href="?id=<?php echo $tbl[$i][8];?>&mode=rej">Rejected</a></td>
						
						</tr>
						
					<?php 
					}
					?>
					</tbody>
				
				</table>
		
	<!--user-->
