<?php 
session_start();
$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");
include_once("top.php");
  ?>
 <head>
<style>
    
    
    <style>
.card {
  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
  max-width: 300px;
  margin: auto;
  text-align: center;
  font-family: arial;
}

.price {
  color: grey;
  font-size: 22px;
}

.card button {
  border: none;
  outline: 0;
  padding: 12px;
  color: white;
  background-color: #000;
  text-align: center;
  cursor: pointer;
  width: 100%;
  font-size: 18px;
}

.card button:hover {
  opacity: 0.7;
}
</style>
 
 </head>
	<!--user--->

	
<h1 style="position:relative;left:620px;top:120px;">JOB INFORMATION</h1>

   <table border="1" style="position:relative;width:900px;left:300px;top:150px;">
       <thead>
            
  <?php
					$sql="select * from vacancy";
					$tbl=getDatas($sql);
					for($i=0;$i<count($tbl);$i++)
					{
						for($j=0;$j<count($tbl[$i]);$j++)
						{
						}
					?>
		
				


         <?php 
					}
					?>        
           <center>
           
           <table border="1" style="position:relative;width:900px;left:350px;top:150px;">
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
					?>>
					</tbody>
               
				
				</table>
           </center>
				
			
		
	<!--user-->
