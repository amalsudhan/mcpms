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
	$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
	$result=pg_query($conn,$select_user);
	while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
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
			window.parent.location.href='reorder_set_all_counter.php';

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
		
		function dashboard(id)	
		{   
			//alert(id)
		
			var p_index=$('#pp'+id).val();
			var p_type=$('#tt'+id).val();
			var comp_id=$('#txt_value').val();
			alert(comp_id);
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
	
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
	 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css">
	 <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
	 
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
		
		<tr>
			<td width="71%"></td>
			<td width="19%"></td>
			<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
			onClick="go_pdf();">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel('<?php echo $search_value ?>');">&nbsp;&nbsp;</td>
		</tr>
		
		<td><input type="hidden" name="hidden_value" id="hidden_value" value="<?php if($numrows) echo $numrows; ?>" class="txtboxlarge1" readonly="true"></td>
				<table>
				 <tr>
				 <th class="txtboxavrg" >Product Name</th>
				 <th>&nbsp;</th>
				 <th class="txtboxavrg" >Type</th>
				 <th class="txtboxavrg" >C1</th>
				 <th class="txtboxavrg" >C2</th>
				 <th class="txtboxavrg" >SSB</th>
				 <th class="txtboxavrg" >C4</th>
				 <th class="txtboxavrg" >Emrgncy</th>
				 <th class="txtboxavrg" >Extnsn</th>
				 <th class="txtboxavrg" >Staff</th>
				 </tr>
		<?php
					 
					 $qry_sale="select distinct(product_id),description,ptype,comp_id from parameter.reorder_level where product_id is not null and comp_id='$search_value'  order by description ";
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
								$desc = $Rows ->description;
								$product_id = $Rows ->product_id;
								$ptype = $Rows ->ptype;
								$comp_id = $Rows ->comp_id;
								

								   if($ptype=='')
									{
									 $product_id=getAfield($conn,"product_id","parameter.product_m","where product_id='$product_id' ");	
									} 
									else
									{			 
									 $product_id=getAfield($conn,"product_id","parameter.product_m","where product_id='$product_id' and ptype='$ptype'");
									}
									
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
									<tr>
												<td><input type="text" name="pp<?php echo $i; ?>" id="pp<?php echo $i; ?>" value='<?php echo $desc; ?>'   class="txtboxlargereordr" readonly="true" onClick="return dashboard(<?php echo $i; ?>);"></td>
												<td><input type="hidden" name="p_id<?php echo $i; ?>" id="p_id<?php echo $i; ?>" value="<?php echo $product_id; ?>" class="txtboxlargereordr" readonly="true"></td>
												<td><input type="text" name="tt<?php echo $i; ?>" id="tt<?php echo $i; ?>" value="<?php echo $ptype; ?>" class="txtboxavrg" readonly="true"></td>
									<?php
									
									 //echo "<br>".$product_id;
								 
								 $qry_counter="select counter_index from parameter.counter_m where counter_index!=1 and counter_index!=15 order by counter_id asc";
								 $res_counter=pg_query($conn,$qry_counter);
								 $numrows=pg_num_rows($res_counter);
								 while($Rows_counter=pg_fetch_object($res_counter))
										{
											 $counter_index = $Rows_counter ->counter_index;
											 if($counter_index==8)
											 {
											  $name="c_one";
											 }
											  if($counter_index==9)
											 {
											  $name="c_staff";
											 }
											  if($counter_index==10)
											 {
											  $name="c_two";
											 }
											  if($counter_index==11)
											 {
											  $name="c_ssb";
											 }
											  if($counter_index==12)
											 {
											  $name="c_four";
											 }
											  if($counter_index==13)
											 {
											  $name="c_emrg";
											 }
											  if($counter_index==14)
											 {
											  $name="c_ext";
											 }
	                                         $reorder_level=getAfield($conn,"reorder_level","parameter.reorder_level","where counter_index='$counter_index' and product_id='$product_id'");
														
											 if($reorder_level >0)
												$reorder_level =$reorder_level ;
											else
												$reorder_level =0;
												
						                    //$update_qty=getAfield($conn,"update_qty","parameter.reorder_level","where product_id='$product_id' and comp_id='$comp_id' and counter_index='$counter_index'");
											 
											 ?>
												<td><input type="text" name="<?php echo $name.$i; ?>" id="<?php echo $name.$i; ?>" value="<?php echo $reorder_level; ?>" class="txtboxavrg" autocomplete ="off">
												<input type="hidden" name="<?php echo $name."dummy".$i; ?>" id="<?php echo $name."dummy".$i; ?>" value="<?php echo $reorder_level; ?>" class="txtboxavrg" autocomplete ="off"></td>
											 <?php
					                  // echo "haiiiiqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqq";	
									    }
										?>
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
		$begtrans="BEGIN ";
		$error=0;
		$exctrans=pg_query($conn,$begtrans);
		
		$update_time=date("Y-m-d H:i:s");
		$hidden_value=isset($_POST['hidden_value']) && trim($_POST['hidden_value'] )? $_POST['hidden_value'] :'';
		$mesgmain=InsertQry($conn,"security.reorder_changed_details_m","userid,employeename,counter_index","'$CurUsId','$employ_name','8'");
		$id=getAfield($conn,"id","security.reorder_changed_details_m","where id is not null order by id desc limit 1");
		 if($mesgmain==true)
		 { 
			 for($r=1;$r<=$hidden_value;$r++)
			  {
				$desc=isset($_POST['pp'.$r]) && trim($_POST['pp'.$r] )? $_POST['pp'.$r] :'';	
				$ptype=isset($_POST['tt'.$r]) && trim($_POST['tt'.$r] )? $_POST['tt'.$r] :'';
				$product_id=isset($_POST['p_id'.$r]) && trim($_POST['p_id'.$r] )? $_POST['p_id'.$r] :'';
				
				$c_one=isset($_POST['c_one'.$r]) && trim($_POST['c_one'.$r] )? $_POST['c_one'.$r] :0;	
				$c_two=isset($_POST['c_two'.$r]) && trim($_POST['c_two'.$r] )? $_POST['c_two'.$r] :0;
				$c_ssb=isset($_POST['c_ssb'.$r]) && trim($_POST['c_ssb'.$r] )? $_POST['c_ssb'.$r] :0;
				$c_four=isset($_POST['c_four'.$r]) && trim($_POST['c_four'.$r] )? $_POST['c_four'.$r] :0;	
				$c_emrg=isset($_POST['c_emrg'.$r]) && trim($_POST['c_emrg'.$r] )? $_POST['c_emrg'.$r] :0;
				$c_ext=isset($_POST['c_ext'.$r]) && trim($_POST['c_ext'.$r] )? $_POST['c_ext'.$r] :0;
				$c_staff=isset($_POST['c_staff'.$r]) && trim($_POST['c_staff'.$r] )? $_POST['c_staff'.$r] :0;
				
				$c_onedummy=isset($_POST['c_onedummy'.$r]) && trim($_POST['c_onedummy'.$r] )? $_POST['c_onedummy'.$r] :0;	
				$c_twodummy=isset($_POST['c_twodummy'.$r]) && trim($_POST['c_twodummy'.$r] )? $_POST['c_twodummy'.$r] :0;
				$c_ssbdummy=isset($_POST['c_ssbdummy'.$r]) && trim($_POST['c_ssbdummy'.$r] )? $_POST['c_ssbdummy'.$r] :0;
				$c_fourdummy=isset($_POST['c_fourdummy'.$r]) && trim($_POST['c_fourdummy'.$r] )? $_POST['c_fourdummy'.$r] :0;	
				$c_emrgdummy=isset($_POST['c_emrgdummy'.$r]) && trim($_POST['c_emrgdummy'.$r] )? $_POST['c_emrgdummy'.$r] :0;
				$c_extdummy=isset($_POST['c_extdummy'.$r]) && trim($_POST['c_extdummy'.$r] )? $_POST['c_extdummy'.$r] :0;
				$c_staffdummy=isset($_POST['c_staffdummy'.$r]) && trim($_POST['c_staffdummy'.$r] )? $_POST['c_staffdummy'.$r] :0;
			
			
				if($ptype=='')
				{
				$product_id=getAfield($conn,"product_id","parameter.product_m","where product_id='$product_id' ");	
				
				$update_qry1=UpdateQry($conn,"parameter.reorder_level","reorder_level=$c_one,update_qty=$c_onedummy,update_time='$update_time' ","where product_id='$product_id'  and counter_index='8' ");
				$update_qry2=UpdateQry($conn,"parameter.reorder_level","reorder_level=$c_two,update_qty=$c_twodummy,update_time='$update_time' ","where product_id='$product_id'  and counter_index='10' ");
				$update_qry3=UpdateQry($conn,"parameter.reorder_level","reorder_level=$c_ssb,update_qty=$c_ssbdummy,update_time='$update_time' ","where product_id='$product_id'  and counter_index='11' ");
				$update_qry4=UpdateQry($conn,"parameter.reorder_level","reorder_level=$c_four,update_qty=$c_fourdummy,update_time='$update_time' ","where product_id='$product_id'  and counter_index='12' ");
				$update_qry5=UpdateQry($conn,"parameter.reorder_level","reorder_level=$c_emrg,update_qty=$c_emrgdummy,update_time='$update_time' ","where product_id='$product_id'  and counter_index='13' ");
				$update_qry6=UpdateQry($conn,"parameter.reorder_level","reorder_level=$c_ext,update_qty=$c_extdummy,update_time='$update_time' ","where product_id='$product_id'  and counter_index='14' ");
				$update_qry7=UpdateQry($conn,"parameter.reorder_level","reorder_level=$c_staff,update_qty=$c_staffdummy,update_time='$update_time' ","where product_id='$product_id'  and counter_index='9' ");
				} 
				else
				{			 
				$product_id=getAfield($conn,"product_id","parameter.product_m","where product_id='$product_id' and ptype='$ptype'");
				
				$update_qry1=UpdateQry($conn,"parameter.reorder_level","reorder_level=$c_one,update_qty=$c_onedummy,update_time='$update_time' ","where product_id='$product_id'  and ptype='$ptype' and counter_index='8' ");
				$update_qry2=UpdateQry($conn,"parameter.reorder_level","reorder_level=$c_two,update_qty=$c_twodummy,update_time='$update_time' ","where product_id='$product_id'  and ptype='$ptype' and counter_index='10' ");
				$update_qry3=UpdateQry($conn,"parameter.reorder_level","reorder_level=$c_ssb,update_qty=$c_ssbdummy,update_time='$update_time' ","where product_id='$product_id'  and ptype='$ptype' and counter_index='11' ");
				$update_qry4=UpdateQry($conn,"parameter.reorder_level","reorder_level=$c_four,update_qty=$c_fourdummy,update_time='$update_time' ","where product_id='$product_id'  and ptype='$ptype' and counter_index='12' ");
				$update_qry5=UpdateQry($conn,"parameter.reorder_level","reorder_level=$c_emrg,update_qty=$c_emrgdummy,update_time='$update_time' ","where product_id='$product_id'  and ptype='$ptype' and counter_index='13' ");
				$update_qry6=UpdateQry($conn,"parameter.reorder_level","reorder_level=$c_ext,update_qty=$c_extdummy,update_time='$update_time' ","where product_id='$product_id'  and ptype='$ptype' and counter_index='14' ");
				$update_qry7=UpdateQry($conn,"parameter.reorder_level","reorder_level=$c_staff,update_qty=$c_staffdummy,update_time='$update_time' ","where product_id='$product_id'  and ptype='$ptype' and counter_index='9' ");
				}
				
				if($update_qry1==false || $update_qry2==false || $update_qry3==false || $update_qry4==false || $update_qry5==false || $update_qry6==false || $update_qry7==false)
				{
					pg_query($conn,"ROLLBACK");
					$error=1;
					break;
				}
				else
				{
					$reorder_user_det1=InsertQry($conn,"security.reorder_changed_details_d","id,product_id,description,ptype,comp_id,comp_index,counter_index,reorder_level,created_user","'$id','$product_id','$desc','$ptype','$search_value','$comp_index','8','$c_one','$CurUsId' ");
					$reorder_user_det2=InsertQry($conn,"security.reorder_changed_details_d","id,product_id,description,ptype,comp_id,comp_index,counter_index,reorder_level,created_user","'$id','$product_id','$desc','$ptype','$search_value','$comp_index','10','$c_two','$CurUsId' ");
					$reorder_user_det3=InsertQry($conn,"security.reorder_changed_details_d","id,product_id,description,ptype,comp_id,comp_index,counter_index,reorder_level,created_user","'$id','$product_id','$desc','$ptype','$search_value','$comp_index','11','$c_ssb','$CurUsId' ");
					$reorder_user_det4=InsertQry($conn,"security.reorder_changed_details_d","id,product_id,description,ptype,comp_id,comp_index,counter_index,reorder_level,created_user","'$id','$product_id','$desc','$ptype','$search_value','$comp_index','12','$c_four','$CurUsId' ");
					$reorder_user_det5=InsertQry($conn,"security.reorder_changed_details_d","id,product_id,description,ptype,comp_id,comp_index,counter_index,reorder_level,created_user","'$id','$product_id','$desc','$ptype','$search_value','$comp_index','13','$c_emrg','$CurUsId' ");
					$reorder_user_det6=InsertQry($conn,"security.reorder_changed_details_d","id,product_id,description,ptype,comp_id,comp_index,counter_index,reorder_level,created_user","'$id','$product_id','$desc','$ptype','$search_value','$comp_index','14','$c_ext','$CurUsId' ");
					$reorder_user_det7=InsertQry($conn,"security.reorder_changed_details_d","id,product_id,description,ptype,comp_id,comp_index,counter_index,reorder_level,created_user","'$id','$product_id','$desc','$ptype','$search_value','$comp_index','9','$c_staff','$CurUsId' ");
						
					if($reorder_user_det1==false || $reorder_user_det2==false || $reorder_user_det3==false || $reorder_user_det4==false || $reorder_user_det5==false || $reorder_user_det6==false || $reorder_user_det7==false)  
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
				
			  }  //for loop close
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
				print("<script> window.parent.location.href='reorder_set_all_counter.php';</script>");
			}
			else
			{   
				pg_query($conn,"COMMIT");
				echo "<script> alert('Updated Successfully!!');</script>"; 
				print("<script> window.parent.location.href='reorder_set_all_counter.php';</script>");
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