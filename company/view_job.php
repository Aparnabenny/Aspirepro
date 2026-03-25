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
    background-color: brown;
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
	 <?php 
					$sql="select * from vacancy where company_id='$user'";
					$tbl=getDatas($sql);
					if($tbl==null){
	  echo "<div style='position:relative;top:350px;color:blue;left:620px;'>No vacancy Added.......</div>";
					}
	 else{
					?>
 </head>
	<!--user--->
	
	

	
										<h1 style="position:relative;left:620px;top:120px;">JOB INFORMATION</h1>

				<table border="1" style="position:relative;width:1400px;left:60px;top:150px;">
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
                           <th>REMOVE</th> 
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
                            <a href="?id=<?php echo $tbl[$i][0];?>">Remove</a>
                        </td>
					<?php 
					}
	 }
					?>
					</tbody>
				
				</table>
		
	<!--user-->
<?php

if(isset($_GET['id'])){
    
    $ab=$_GET['id'];
    if($ab!=null){
        $sql="delete from vacancy where job_id='$ab' ";
            setDatas($sql);
    }
}

?>