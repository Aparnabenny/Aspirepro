<?php 
session_start();
$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");
include_once("top.php");
  ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
<head>
    
      <style>
               table{
                   border: 1px solid black;
                   
                   width: 80%;
                   margin-left:150px;
                   border-collapse: collapse;
               }
               th {
   color:blue;
    
    height: 40px;
}
td{
  text-align:center;
}
tr{
    height: 30px;
    border-bottom: 1px solid black;
}
.verticaltext{
    
transform: rotate(270deg);



}
           </style>
    <?php 
	$sql="select studentname from student_reg where email='$user'";
		$tbl=getDatas($sql);
	$name=$tbl[0][0];
	?>
	<?php
	$sql="select * from mark where student='$user'";
	 $tbl=getDatas($sql);
    if($tbl==null){
		 echo "<div style='position:relative;top:350px;color:blue;left:620px;'>MARK LIST NOT UPDATED</div>";
       
    }
    else
    {
	?>
	
<meta ttp-equiv="Content-Type" content="text/html; charset=utf-8" />
<title></title>
<link rel="stylesheet" href="file:///F|/css/print.css" type="text/css">
<script>
    function fun()
    { 
       var a=document.getElementById('a');
       a.style.visibility='hidden';
       window.print();
      
           }
    </script>
</head>

<body>
<form action="" method="post" enctype="multipart/form-data">
<div class="inner-container">
            
      <!--<table cellspacing="0" align="center"  border="1" style="text-align:justify;">            	
<tr  align="center">
                             <td>-->
                        
                            

<br><br><br><br>
                                                                         
                
                                                                         <br>
                                                                             
                                                                         <br>

            
            <tr  align="center">
                <td height="30" align="center" valign="top">

                    
                
                
                <div style="position: relative;left:150px">
                    
                    Name Of Student &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;  &emsp;&emsp;&emsp;    :           <b><?php echo $name;?></b>
                    <br>
                       
                      
                </div>   
                        <BR><BR> 
                          <form action="" method="post">
    <table border>
        <tr>
		<th>10th Mark</th>
			<th>Year Of passing</th>
			<th>Institute name</th>
		</tr>
		<tr>
		<td>
			<?php echo $tbl[0][1]; ?>
			</td>
			<td><?php echo $tbl[0][2]; ?></td>
			<td><?php echo $tbl[0][3]; ?></td>
		</tr>

    </table>
		<br><br>					  
	  <table border>
        <tr>
		<th>12th Mark</th>
			<th>Year Of passing</th>
			<th>Institute name</th>
		</tr>
		<tr>
		<td>
			<?php echo $tbl[0][4]; ?>
			</td>
			<td><?php echo $tbl[0][5]; ?></td>
			<td><?php echo $tbl[0][6]; ?></td>
		</tr>

    </table>
		<br><br>					  
	  <table border>
        <tr>
		<th>degree percentage</th>
			<th>Year Of passing</th>
			<th>Institute name</th>
			<th>Stream of study</th>
			<th>Specialization</th>
		</tr>
		<tr>
		<td>
			<?php echo $tbl[0][7]; ?>
			</td>
			<td><?php echo $tbl[0][8]; ?></td>
			<td><?php echo $tbl[0][9]; ?></td>
			<td><?php echo $tbl[0][10]; ?></td>
			<td><?php echo $tbl[0][11]; ?></td>
		</tr>

    </table>			  
</form>  
                           
 
<?php
    }
                            ?>
</body>
</html>