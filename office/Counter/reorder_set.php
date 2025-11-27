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
	$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
	$result=pg_query($conn,$select_user);
	while($Rows=pg_fetch_object($result))
	{
		$employ_name=$Rows->employeename;
	}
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
	$comp_index=getAfield($conn,"comp_index","parameter.company_m","where comp_id='$search_value'");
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
<link rel="stylesheet" type="text/css" href="../css/model.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<script type="text/javascript" charset="utf8" src="../js/model.js"></script>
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
		
		function dashboard(id)	
		{   
			//alert(id)
		
			var p_index=$('#pp'+id).val();
			var p_type=$('#tt'+id).val();
			var comp_id=$('#txt_value').val();
			//alert(comp_id);
			//alert(p_type)
			//alert(p_index);
			$.ajax ({
			type: "POST",
			url: "reorder_model_counter_stock.php",
			data: {p_index:p_index,p_type:p_type,comp_id:comp_id},
			success: function(result)
			{
			$("#myModal").modal('show');
			$(".modal-body").html(result);
			}	// end success
			});	// end ajax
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
				 <th>&nbsp;</th>
				 <th>Type</th>
				 <th>Re-Order Level</th>
				 </tr>
				<?php
				
				while($Rows=pg_fetch_object($sql_pro))
				{
				  $i=$i+1;
					 $desc = $Rows ->description;
					 $product_id = $Rows ->product_id;
					 $ptype = $Rows ->ptype;
					 $comp_id = $Rows ->comp_id;
					 $reorder_level = $Rows ->reorder_level; 
					 ?>
					 
					 <tr>
					 	<td><input type="text" name="pp<?php echo $i; ?>" id="pp<?php echo $i; ?>" value='<?php echo $desc; ?>' class="txtboxlargereordr" readonly="true" onClick="return dashboard(<?php echo $i; ?>);"></td>
					 	<td><input type="hidden" name="p_id<?php echo $i; ?>" id="p_id<?php echo $i; ?>" value='<?php echo $product_id; ?>' class="txtboxlargereordr" readonly="true"></td>
						<td><input type="text" name="tt<?php echo $i; ?>" id="tt<?php echo $i; ?>" value="<?php echo $ptype; ?>" class="txtboxlarge1" readonly="true"></td>
						<td><input type="text" name="nn<?php echo $i; ?>" id="nn<?php echo $i; ?>" value="<?php echo $reorder_level; ?>" class="txtboxlarge1"></td>
					 </tr>
					 
					 <?php
					
				}
				?>
				</table>
				 <input type="submit" name="butn_update" id="butn_update"  <?php if($updatefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>  value="Update" onClick="return fullvalid();" > 
			 <?php
			}
			?>
			
			<?php
			if(isset($_POST['butn_update']))
			{
			$begtrans="BEGIN ";
			$error=0;
			$exctrans=pg_query($conn,$begtrans);

			 $hidden_value=isset($_POST['hidden_value']) && trim($_POST['hidden_value'] )? $_POST['hidden_value'] :'';
			 $mesgmain=InsertQry($conn,"security.reorder_changed_details_m","userid,employeename,counter_index","'$CurUsId','$employ_name','$counter_indx'");
			 $id=getAfield($conn,"id","security.reorder_changed_details_m","where userid=$CurUsId order by id desc limit 1");
			 if($mesgmain==true)
			 {
				 for($r=1;$r<=$hidden_value;$r++)
				 {
					$desc=isset($_POST['pp'.$r]) && trim($_POST['pp'.$r] )? $_POST['pp'.$r] :'';	
					$product_id=isset($_POST['p_id'.$r]) && trim($_POST['p_id'.$r] )? $_POST['p_id'.$r] :'';	
					$ptype=isset($_POST['tt'.$r]) && trim($_POST['tt'.$r] )? $_POST['tt'.$r] :'';
					$reorder_level=isset($_POST['nn'.$r]) && trim($_POST['nn'.$r] )? $_POST['nn'.$r] :0;
					if($ptype=='')
					{
					$product_id=getAfield($conn,"product_id","parameter.product_m","where product_id='$product_id' ");	
					$update_qry="UPDATE parameter.reorder_level SET reorder_level=$reorder_level WHERE product_id='$product_id'  and counter_index='$counter_indx'" ;
					} 
					else
					{			 
					$product_id=getAfield($conn,"product_id","parameter.product_m","where product_id='$product_id' and ptype='$ptype'");
					$update_qry="UPDATE parameter.reorder_level SET reorder_level=$reorder_level WHERE product_id='$product_id' and ptype='$ptype' and counter_index='$counter_indx'" ;
					}
					$result_reorder=pg_query($conn,$update_qry);
					if($result_reorder==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
						break;
					}
					else
					{
						$reorder_user_det=InsertQry($conn,"security.reorder_changed_details_d","id,product_id,description,ptype,comp_id,comp_index,counter_index,reorder_level,created_user","'$id','$product_id','$desc','$ptype','$search_value','$comp_index','$counter_indx','$reorder_level','$CurUsId' ");
						
						if($reorder_user_det==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
							break;
						}
						else
						{
						 $error=0;
						}
					}
					 
				 }//for loop closing
			 
			}
			else
			{	
				pg_query($conn,"ROLLBACK");
				$error=1;
				break;
			}
			 
			if($error==1)
			{
			    pg_query($conn,"ROLLBACK");
				$error=1;
				break;
				echo "<script> alert('updated Failed!!');</script>"; 
				print("<script> window.parent.location.href='reorder_set.php';</script>");
			}
			else
			{   
			    pg_query($conn,"COMMIT");
				echo "<script> alert('Updated Successfully!!');</script>"; 
				print("<script> window.parent.location.href='reorder_set.php';</script>");
			}
			 
		}
			?>
	
		
    
    <td colspan="2"></td>
  	</tr>
		
	  </table>
	  
	  <!--*---------------------------------------MODEL POP-UP-----------------------------------------------------*-->
<!--*--------------------------------------------------------------------------------------------------------*-->
    <div id="myModal" class="modal fade">
    	<div class="modal-dialog" style="width:70%;">
    		<div class="modal-content">
    			<div class="modal-header"   >
    				
    					<h3 class="modal-title" align="center"><font color="#9966ff"><i><b><center>Counter Stocks</center></b></i></font></h3>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
    			</div><!--div class="modal-header"-->
    			<div class="modal-body" style="width:100%;">
    				<!--MODEL BODY-->
    				<div class="box-body">
    
    				</div><!--<div class="box-body">--->
    			</div><!--<div class="modal-body" style="width:100%;">-->
    		</div><!--<div class="modal-content">-->
    	</div><!--<div class="modal-dialog" style="width:90%;">-->
    </div><!-- <div id="myModal" class="modal fade">-->
	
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