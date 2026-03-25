<?php include_once("../shares/db/mydatabase.inc");
include_once("top.php");
  ?>

	<html>
 <head>
     <style>
     
     table, th, td {
  border: 1px solid;
         border-radius: 15px;

 text-align: center;
}
     </style>
     
 </head>
<body>
    <div style="position:relative;top:50px;left:200px;">
    
    <button><a href="app_company.php">APPROVED COMPANY</a></button>
    </div>
    <div style="position:relative;left:600px;top:40px;">
    <h3><centre>VIEW COMPANY</centre></h3>
 </div>
        


	<?php
$sql="select ccompany_reg.*,login.* from ccompany_reg join login on ccompany_reg.email=login.username where login.status='0'";
        $tbl=getDatas($sql);
if($tbl==null){
	echo "<div style='position:relative;top:250px;color:blue;left:620px;'>No New Registrations.........</div>";
}
else
{ 
?>
       
     
				<table style="position:relative;left:300px;top:40px;" >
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
                            <th colspan="2">approval</th>
                            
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
                        <td><img src="<?php echo $tbl[$i][8];?>"height="50" width="50"></td> 
				        <td><?php echo $tbl[$i][1];?></td>							
                        <td><?php echo $tbl[$i][2];?></td>
                        <td><?php echo $tbl[$i][3];?></td>
                        <td><?php echo $tbl[$i][4];?></td>
                        <td><?php echo $tbl[$i][5];?></td>
                        <td><?php echo $tbl[$i][6];?></td>
                        <td><?php echo $tbl[$i][7];?></td>
                         <td>
                        <button>
                            <a href="?email=<?php echo $tbl[$i][7];?>&mode=approve">APPROVE</a>
                            </button>
                             <button>
                             <a href="?email=<?php echo $tbl[$i][7];?>&mode=reject">REJECT</a>
                            </button>
                        </td>
                        </tr>
						
					<?php 
					}
}
					?>
					</tbody>
				
				</table>
		
	<!--user-->
    
</body>
</html>
<?php
if(isset($_GET['email'])){
    $mail=$_GET['email'];
    $mode=$_GET['mode'];
    if($mode=="approve"){
        $sql="update login set status='1' where username='$mail'";
        setDatas($sql);
                msgbox("Success");
        nextpage("app_company.php");
    }
    else
    {
        $sql="update login set status='0' where username='$mail'";
        setDatas($sql);
        msgbox("Success");
        nextpage("view_company.php");
             
    }
    
}

?>