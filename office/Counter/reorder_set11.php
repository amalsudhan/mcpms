<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	//echo $CurUsId;
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_cntrsale'];
	$_SESSION['pster_cntrsale']=$encripted_menuidies;
	
	 $flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	 $savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	 $updatefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,3);//update 
	
	
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	else
	{
		$counter_indx='8';
	}
	
	
	if($counter_indx)
	$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");
	
	
	
	$rprt_typ=isset($_POST['rad_from']) && trim($_POST['rad_from'] )? $_POST['rad_from'] :1;
	$search_by=isset($_POST['sel_by']) && trim($_POST['sel_by'] )? $_POST['sel_by'] :1;
	$search_type=isset($_POST['sel_typ']) && trim($_POST['sel_typ'] )? $_POST['sel_typ'] :1;
	$search_value=isset($_POST['txt_value']) && trim($_POST['txt_value'] )? $_POST['txt_value'] :'';
	$counter_sel=isset($_POST['sel_counter']) && trim($_POST['sel_counter'] )? $_POST['sel_counter'] :'';
	$counter_to=isset($_POST['to_counter']) && trim($_POST['to_counter'] )? $_POST['to_counter'] :0;
	$title="Current Stock Report ";
	if($counter_sel)
	{
		$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_sel");
		
	}
	
	
	//echo $title_cnd_d;
	
////////////////////for pagination////////////////////////////////////////////////////////////////////////////////////////
	$FromSelVal=isset($_REQUEST['hidFromSel']) && $_REQUEST['hidFromSel'] ? $_REQUEST['hidFromSel'] : 0; 
	$GgloSel=isset($_REQUEST['gloSel']) && $_REQUEST['gloSel'] ? $_REQUEST['gloSel'] : ""; 
	$FirstReg=isset($_REQUEST['txtEntVal']) && $_REQUEST['txtEntVal'] ? $_REQUEST['txtEntVal'] : 0;
	
	
	$ActType=isset($_REQUEST['radioacttype']) && $_REQUEST['radioacttype'] ? $_REQUEST['radioacttype'] : "";
	
	if(isset($_REQUEST['cmbmaxrowdisplay']))
	{
		$_SESSION['maxrowdisplay']=$_REQUEST['cmbmaxrowdisplay'];
	}
	else
	{
	  $_SESSION['maxrowdisplay']=10;
	}
	
	$Lmt=$_SESSION['maxrowdisplay'];
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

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
	$(function() {

		$( ".txtboxlarge1" ).autocomplete({
		source: 'searchmeterial.php',
		minLength: 1
		});
		
		$( ".txtboxavrg12" ).autocomplete({
		source: 'searchmunit.php',
		minLength: 1
		});
		
	});
	</script>
	<script>
		function fullvalid()
		{
			if(!document.getElementById('txt_value').value.trim())
							{
									alert("Select Manufacture!!!!!");
									document.getElementById('txt_value').focus();
									return false;
							}
		}
		function resetall()
		{
			window.parent.location.href='reorder_set.php';
		}
		
		
		
		 function type_autocomplete()
	     {
				  
				  $(function()
				   {
					 $( "#txt_value" ).autocomplete({
					 source: function(request, response) {
					 $.getJSON
					 (
						"Select_type_current_exp.php",
						{ term:request.term, type:$('#sel_by').val() }, 
						 response
						);
					},
					minLength: 0
				});
			});
		  }
		function split_product(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_value").value=split_value[0];
		}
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
    if($flagfunc)
	{
	?>
	<br><br><br><br>
	
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>Reorder Level  </b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Search</legend></td>
		 		 <td></td>
		  	</tr>
			
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">&nbsp;</td>
			<td width="1%">&nbsp;</td>
			<td width="27%">&nbsp;</td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Search By</td>
			<td>:</td>
			<td><select name="sel_by" id="sel_by" onChange="">
			<?php
			
			if($search_by==1)
			{
			?>
			
			
			<option value="4">Manufacturer</option>
			<?php
			}
			else
			if($search_by==2)
			{
			?>
			
			
			<option value="4">Manufacturer</option>
			<?php
			}
			else
			if($search_by==3)
			{
			?>
			
			
			<option value="4">Manufacturer</option>
			<?php
			}
			else
			if($search_by==4)
			{
			?>
			
			
			<option value="4" selected>Manufacturer</option>
			<?php
			}
			
			?>
			</select>
            </td>
			
			
		</tr>
		
		</tr>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Search Value</td>
			<td>:</td>
			<td><input type="text" name="txt_value" id="txt_value" value="<?php if($search_value) echo $search_value; ?>" class="txtboxlarge1" onKeyPress="type_autocomplete();" onChange="split_product(this.value);">
            </td>
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr>
	    </table>
    </fieldset></td>
   </tr>
  <tr>
		<td align="center">
		  <input type="submit" name="butn_show" id="butn_show" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?> value="Show" onClick="return fullvalid();"> 
		   <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
		<td width="1%">&nbsp;</td>
		<td width="1%"></td>
			
	</tr>
	 <td class="labels"><fieldset class="fieldsetnew">
	<table width="100%">
		<tr>
			
			
			 <td width="10%"></td>
		</tr>
	
			
			
		<?php
		if(isset($_POST['butn_show']))
		{
		?>
		<!--<div id="disp" style="overflow-y:scroll; height:300; width:100%; background-color:#ffffff">-->
			

			<?php
				$qry_sale="select * from parameter.reorder_level where product_id is not null and comp_id='$search_value' and counter_index='$counter_indx' order by description ";
					
				//echo $qry_sale;
				$i=0;
				$sql_pro=pg_query($conn,$qry_sale);
				 $numrows=pg_num_rows($sql_pro);
				?>
				<td><input type="hidden" name="hidden_value" id="hidden_value" value="<?php if($numrows) echo $numrows; ?>" class="txtboxlarge1" readonly="true"></td>
				<table>
				 <tr>
				 <th>Product Name</th>
				 <th>Type</th>
				 <th>C1</th>
				 <th>C2</th>
				  <th>SSB</th>
				 <th>C4</th>
				 <th>EMERGENCY</th>
				  <th>EXTENSION</th>
				  <th>STAFF</th>
				 </tr>
				<?php
				
				while($Rows=pg_fetch_object($sql_pro))
				{
				  $i=$i+1;
					 $desc = $Rows ->description;
					 $ptype = $Rows ->ptype;
					 $comp_id = $Rows ->comp_id;
					 $reorder_level = $Rows ->reorder_level; 
					 ?>
					 
					 <tr>
					 	<td><input type="text" name="pp<?php echo $i; ?>" id="pp<?php echo $i; ?>" value="<?php echo $desc; ?>" class="txtboxlarge1" readonly="true"></td>
						<td><input type="text" name="tt<?php echo $i; ?>" id="tt<?php echo $i; ?>" value="<?php echo $ptype; ?>" class="txtboxlarge1" readonly="true"></td>
						<td><input type="text" name="c1<?php echo $i; ?>" id="c1<?php echo $i; ?>" value="<?php  if($counter_index<>8){ echo $reorder_level;} ?>" class="txtboxlarge1"></td>
						<td><input type="text" name="c2<?php echo $i; ?>" id="c2<?php echo $i; ?>" value="<?php  if($counter_index<>10) {echo $reorder_level;}?>" class="txtboxlarge1"></td>
						<td><input type="text" name="c3<?php echo $i; ?>" id="c3<?php echo $i; ?>" value="<?php  if($counter_index<>11) echo $reorder_level; ?>" class="txtboxlarge1"></td>
						<td><input type="text" name="c4<?php echo $i; ?>" id="c4<?php echo $i; ?>" value="<?php  if($counter_index<>12) echo $reorder_level; ?>" class="txtboxlarge1"></td>
						<td><input type="text" name="em<?php echo $i; ?>" id="em<?php echo $i; ?>" value="<?php  if($counter_index<>13) echo $reorder_level; ?>" class="txtboxlarge1"></td>
						<td><input type="text" name="ex<?php echo $i; ?>" id="ex<?php echo $i; ?>" value="<?php  if($counter_index<>14) echo $reorder_level; ?>" class="txtboxlarge1"></td>
						<td><input type="text" name="st<?php echo $i; ?>" id="st<?php echo $i; ?>" value="<?php  if($counter_index<>9) echo $reorder_level; ?>" class="txtboxlarge1"></td>
					 </tr>
					 
					 <?php
					
				}
				?>
				</table>
				 <input type="submit" name="butn_update" id="butn_update"  <?php if($updatefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>  value="Update" onClick="return fullvalid();"> 
			 <?php
			}
			?>
			
			<?php
			if(isset($_POST['butn_update']))
			{
			 $hidden_value=isset($_POST['hidden_value']) && trim($_POST['hidden_value'] )? $_POST['hidden_value'] :'';
			 for($r=1;$r<=$hidden_value;$r++)
			 {
			 echo "haii";
				$desc=isset($_POST['pp'.$r]) && trim($_POST['pp'.$r] )? $_POST['pp'.$r] :'';	
				$ptype=isset($_POST['tt'.$r]) && trim($_POST['tt'.$r] )? $_POST['tt'.$r] :'';
				//$reorder_level=isset($_POST['nn'.$r]) && trim($_POST['nn'.$r] )? $_POST['nn'.$r] :0;
				$c1=isset($_POST['c1'.$r]) && trim($_POST['c1'.$r] )? $_POST['c1'.$r] :0;
				$c2=isset($_POST['c2'.$r]) && trim($_POST['c2'.$r] )? $_POST['c2'.$r] :0;
				$c3=isset($_POST['c3'.$r]) && trim($_POST['c3'.$r] )? $_POST['c3'.$r] :0;
				$c4=isset($_POST['c4'.$r]) && trim($_POST['c4'.$r] )? $_POST['c4'.$r] :0;
				$em=isset($_POST['em'.$r]) && trim($_POST['em'.$r] )? $_POST['em'.$r] :0;
				$ex=isset($_POST['ex'.$r]) && trim($_POST['ex'.$r] )? $_POST['ex'.$r] :0;
				$ex=isset($_POST['st'.$r]) && trim($_POST['st'.$r] )? $_POST['st'.$r] :0;
				if($ptype=='')
				{
				
				 $product_id=getAfield($conn,"product_id","parameter.product_m","where description='$desc' ");	
				 $update_qry="UPDATE parameter.reorder_level SET reorder_level=$reorder_level WHERE product_id='$product_id'  and counter_index='$counter_indx'" ;
		   	
				} 
				else
				{			 
				 $product_id=getAfield($conn,"product_id","parameter.product_m","where description='$desc' and ptype='$ptype'");
				 $update_qry="UPDATE parameter.reorder_level SET reorder_level=$reorder_level WHERE product_id='$product_id' and ptype='$ptype' and counter_index='$counter_indx'" ;
		  
				}
				 $result_reorder=pg_query($conn,$update_qry);
				 if($result_reorder)
				 {
				 	echo "<script> alert('Updated Successfully!!');</script>"; 
					print("<script> window.parent.location.href='reorder_set.php';</script>");
				 }
				 else
				 {
				echo "<script> alert('updated Failed!!');</script>"; 
				 print("<script> window.parent.location.href='reorder_set.php';</script>");
					
				 }
				 
					
				
			 //echo "<br>".$desc."*******".$ptype."*******".$product_id."*******".$reorder_level;
			
		  ///$numrows=pg_num_rows($sql_pro);
			 }
			 
			 //$search_value=isset($_POST['txt_value']) && trim($_POST['txt_value'] )? $_POST['txt_value'] :'';
			 //$search_value=isset($_POST['txt_value']) && trim($_POST['txt_value'] )? $_POST['txt_value'] :'';
			}
			?>
	
		
    
    <td colspan="2"></td>
  	</tr>
		
	  </table>
	  	</form>
		<?php 
			}
			else
			{
			print("<script>alert('Not Sufficient Previlege!!');</script>");
			}
			?>
</body>
</html>