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
			window.parent.location.href='product_schedule.php';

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
		function go_pdf()
		{
		
		
		var search_value= document.getElementById("txt_value").value;
		//alert("haiiiiiii"+search_value);
			window.open ('reorder_set_all_counter_pdf.php?search_value='+search_value);
		}
		function go_excel(search_value)
		{
			
			window.open ('reorder_set_all_counter_excel.php?search_value='+search_value);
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
			<td colspan="3" align="center"><b>Schedule Adding</b></td>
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
		
		
		
		<td></td>
				<table>
				 <tr>
					 <th class="txtboxavrg" >SL No</th>
					 <th class="txtboxavrg" >Product Name</th>
					 <th class="txtboxavrg" >Chemical Name</th>
					 <th class="txtboxavrg" >Type</th>
					 <th class="txtboxavrg" >Schedule</th>
				 </tr>
		<?php
					 
					 $qry_sale="select product_index, product_id, description, comp_index, comp_id,ptype, chemical_name,schedule FROM parameter.product_m where product_id is not null and comp_id='$search_value'  order by description";
					 //echo "<br>".$qry_sale;
					 $i=0;
					 $sql_pro=pg_query($conn,$qry_sale);
					 $numrows=pg_num_rows($sql_pro);
					 ?>
					 	<td><input type="hidden" name="hidden_value" id="hidden_value" value="<?php if($numrows) echo $numrows; ?>" class="txtboxlarge1" readonly="true"></td>
					 <?php
					 	while($Rows=pg_fetch_object($sql_pro))
							{
							    $i=$i+1;
								if($i%2==0)
								{
								 $bgc="#66FFCC";
								}
								else
								{
								 $bgc="#3399FF";
								}
								$product_index = $Rows ->product_index;
								$product_id = $Rows ->product_id;
								$description = $Rows ->description;
								$chemical_name = $Rows ->chemical_name;
								$comp_index = $Rows ->comp_index;
								$comp_id = $Rows ->comp_id;
								$ptype = $Rows ->ptype;
								$schedule = $Rows ->schedule;
									if($ptype=='')
									{
									 $ptype='';
									}
									else if($ptype=='0')
									{
									 $ptype='';
									}
									else
									{
									 $ptype=$ptype;
									}
									
									?>
									<tr bgcolor="<?php echo $bgc; ?>">
									    <td class="tdtr1"><?php echo $i;?> </td>
										<td class="tdtr1">
										<input type="hidden" name="product_index<?php echo $i; ?>" id="product_index<?php echo $i; ?>" value='<?php echo $product_index; ?>'   class="" readonly="true">
										<input type="hidden" name="product_id<?php echo $i; ?>" id="product_id<?php echo $i; ?>" value='<?php echo $product_id; ?>'   class="" readonly="true">
										<?php echo $description;?> </td>
										<td class="tdtr1"><?php echo $chemical_name;?> </td>
										<td class="tdtr1"><?php echo $ptype;?> </td>
										<td><select name="schedule<?php echo $i; ?>" id="schedule<?php echo $i; ?>" >
												<option value="0">-Select-</option>
												<option value="1" <?php if($schedule==1) echo "selected";?>>H</option>
												<option value="2" <?php if($schedule==2) echo "selected";?>>H1</option>
											</select>
										</td>									
									</tr>
							<?php
				             }
							 ?>
					</table>
				 <input type="submit" name="butnupdate" id="butnupdate"  <?php if($updatefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?> value="Update" onClick="return fullvalid();"/> 
			 <?php

		}
		
		
if(isset($_POST['butnupdate']))
{
		$update_time=date("Y-m-d H:i:s");
		//echo "haiiiii11111111111111111111111111111111";
		$hidden_value=isset($_POST['hidden_value']) && trim($_POST['hidden_value'] )? $_POST['hidden_value'] :'';
		for($r=1;$r<=$hidden_value;$r++)
		{
			$schedule=isset($_POST['schedule'.$r]) && trim($_POST['schedule'.$r] )? $_POST['schedule'.$r] :'0';	
			$product_index=isset($_POST['product_index'.$r]) && trim($_POST['product_index'.$r] )? $_POST['product_index'.$r] :'';
				 if($product_index)
				 {
				  //echo "<br>product_index".$product_index;
				 $update_qry=UpdateQry($conn,"parameter.product_m","schedule='$schedule' ","where product_index='$product_index'  ");
				 }
			
			 
			
		}
		
		if($update_qry)
		{
		echo "<script> alert('Updated Successfully!!');</script>"; 
		print("<script> window.parent.location.href='product_schedule.php';</script>");
		}
		else
		{
		echo "<script> alert('updated Failed!!');</script>"; 
		print("<script> window.parent.location.href='product_schedule.php';</script>");
		}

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