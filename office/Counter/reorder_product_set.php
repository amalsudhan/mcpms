<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	$conn=dbconnect();
	
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	
	//$counter_indx=10;
	if($counter_indx)
	$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");
	
	
	if($counter_sel)
	{
		$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_sel");
		
	}

?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	

	<script>
	
	</script>
	
	
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
</head>
<body>
	<form id="frm" name="frm" method="post" action="">
	<div id="loading" align="center" style=" 
				width: 100%;
		   height: 100%;
		   top: 0px;
		   left: 0px;
		   position: fixed;
		   display: none;
		   opacity: 0.7;
		   background-color: #fff;
		   z-index: 100;
		   text-align: center;" > 
	  <p align="center" style="font-size: large; top:50px; left:30px;">
	
		<img align="" src="../images/processing.gif" width="5%" height="5%" style="position: absolute;
  top: 350px;
  left: 520px;
  z-index: 100; ">
		
	  </p>
</div>
	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
	
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		
   
		  <input type="submit" name="butn_show" id="butn_show" class="button1m" value="Show" onClick="return fullvalid();"> 
		
	
		<?php
		if(isset($_POST['butn_show']))
		{
				$i=0;
				$not_inserted=0;
				$insr_count=0;
				
				$counter_index='8';
				
		        $qry_sale="select * from parameter.product_m where product_index=21163";
				$sql_pro=pg_query($conn,$qry_sale);
				$numrows=pg_num_rows($sql_pro);
				
				while($Rows=pg_fetch_object($sql_pro))
				{
				  	 $i=$i+1;
					 $product_id = $Rows ->product_id;
					 $description = $Rows ->description;
					 $comp_index = $Rows ->comp_index;
					 $comp_id = $Rows ->comp_id;
					 $ptype = $Rows ->ptype;
					 if($ptype=='')
					 {
					  $ptype=='';
					 }
					  //echo $i."**".$product_id."**".$description."**".$comp_index."**".$comp_id."**".$ptype;
					  //echo "<br>";
					if($product_id && $description && $comp_index && $comp_id)
					  {
					  echo $insr="INSERT INTO parameter.reorder_level(
						product_id, description, ptype, comp_id,comp_index,counter_index,reorder_level)
						VALUES ('$product_id', '$description', '$ptype', '$comp_id','$comp_index', '$counter_index', '0')";
						$ex_insr=pg_query($conn,$insr);
							if($ex_insr)
							{
							 $insr_count++;
							}
						   else
						   {
						    print("Failed Query ->$insr\n");
						    $not_inserted++;
						   }
					 
			        }
				}
				
				echo "Inserted count=".$insr_count;
				echo "<br>";
				echo "Not Inserted count=".$not_inserted;
				
		
		}
			?>
	
		</table>
    
	  	</form>
</body>
</html>