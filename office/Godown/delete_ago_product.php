<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Godown/delete_ago_product_ajax.js");
	include("../Parameter/automcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	include("../Counter/edit_color_change.js");

	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId(); 
	$delete_time=date("Y-m-d h:i:s");
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if(!$counter_index) $counter_index =8;
	///////////////////////////////////////////////////////for privilage/////////////////////////
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_autopo'];
	$_SESSION['pster_autopo']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$flagfunc=0;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//echo $approvfunc;
	$intend_code=getnextdeleteAGO($conn);

		$intend_num=isset($_POST['intend_num']) && trim($_POST['intend_num'] )? $_POST['intend_num'] :'';
		$date=isset($_POST['dated']) && trim($_POST['dated'] )? $_POST['dated'] :'';
		$delete_date=getdbdate($date);
		$order_index=isset($_POST['cmb_order']) && trim($_POST['cmb_order'] )? $_POST['cmb_order'] :'';
		if($order_index)
		{
		 $order_id=getAfield($conn,"order_id","godown.godown_order_m","where order_index=$order_index " );
		}
		$remarks=isset($_POST['remarks']) && trim($_POST['remarks'] )? $_POST['remarks'] :'';
		
		//LOCK TABLE films IN SHARE MODE; for lock
		if($_POST['butn_save']=="Delete")
		{
			$beg_wrk="BEGIN WORK";
			$ret_wrk="ROLLBACK WORK";
			$com_wrk="COMMIT WORK";
			
			pg_query($conn,$beg_wrk);
			if($intend_num && $delete_date && $remarks && $order_index && $order_id)
				{
					$fields="delete_id,delete_date,order_index,order_id,userid,remarks";
					$values="'$intend_num','$delete_date','$order_index','$order_id','$CurUsId','$remarks'";
					$main_insr= InsertQry($conn,"godown.delete_ago",$fields,$values);
						if($main_insr)
						{
						 $delete_index=getAfield($conn,"delete_index","godown.delete_ago","where delete_id='$intend_num'" );
							 if($delete_index)
							 {
							    $update1=UpdateQry($conn,"godown.godown_order_m","delete_flag=1, delete_index=$delete_index","where order_index=$order_index");
								if($update1)
								{
								  $update2=UpdateQry($conn,"godown.godown_order_d","delete_flag=1, delete_index=$delete_index","where order_index=$order_index and product_index not in 
								  (SELECT product_index FROM godown.purchase_invoice_d where order_index=$order_index)");
								  if($update2)
								  {
										$chkQRY=pg_query($conn,"SELECT product_index FROM godown.godown_order_d where order_index=$order_index and product_index not in
										(SELECT product_index FROM godown.purchase_invoice_d where order_index=$order_index)");
										$order_date=getAfield($conn,"ord_date","godown.godown_order_m","where order_index=$order_index " );
											if($order_date)
											{
											 $order_date=$order_date;
											}
											else
											{
											 $order_date=getAfield($conn,"date(created)","godown.godown_order_m","where order_index=$order_index " );
											}

										while($row_s=pg_fetch_object($chkQRY))
										{
										 $product_index=$row_s->product_index;
										 
										 $counter_sel=pg_query($conn,"SELECT counter_index from parameter.counter_m where status='C' ");
											 while($row_cntr=pg_fetch_object($counter_sel))
											  {
											    $counter_index=$row_cntr->counter_index;
												$corder_index=trim(getAfield($conn,"corder_index","counter.counter_order_m","where  counter_index=$counter_index and autopostatus='1'  and corder_date<'$order_date' and corder_id in
												(select corder_id from counter.counter_order_d where product_index='$product_index' )order by corder_date desc limit 1"));
												if($corder_index)
												{
													$qry_pro1="select creceipt_index from counter.counter_receipt_d where product_index='$product_index' and creceipt_index in
													(select creceipt_index from counter.counter_receipt_m  where counter_index=$counter_index and corder_index in 
													( select issue_index from godown.counter_issue_m where counter_index=$counter_index and app_status=3 and status='C' and corder_index=$corder_index 
													and issue_index in(select issue_index from godown.counter_issue_d where product_index='$product_index')
													)and  receiptid is not null )";
													$sql_pro1=pg_query($conn,$qry_pro1);
						 							$numRow=pg_num_rows($sql_pro1);
													if(!$numRow)
													{
								  						$update3=UpdateQry($conn,"counter.counter_order_m","delete_flag=1,delete_index_godown=1","where corder_index=$corder_index");
														if($update3)
														{
														  $update4=UpdateQry($conn,"counter.counter_order_d","autopostatus=0,delete_flag=1, delete_date='$delete_time', 
														  delete_userid=$CurUsId, delete_remarks='$remarks',delete_index='$delete_index',delete_index_godown=1 ","where product_index=$product_index and corder_index=$corder_index");
														  if($update4)  
														  {
														   $error=0;
														  }
														  else
														  {
														   $error = 1;
														   break;
														  }
														}
														else
														{
														  $error = 1;
														  break;
														}
														
														if($corder_index)
														{
															//echo "<br>deletecountqry=".$deletecountqry="select count(*) as deletecount from counter.counter_order_d where delete_flag=1  and corder_index=$corder_index";
															//echo "<br>rowscountqry=".$rowscountqry="select count(*) as rowscount from counter.counter_order_d where corder_index=$corder_index";
															$deletecount=getAfield($conn,"count(*)","counter.counter_order_d","where delete_flag=1  and corder_index=$corder_index " );
															$rowscount=getAfield($conn,"count(*)","counter.counter_order_d","where corder_index=$corder_index " );
														 
														   if($deletecount==$rowscount)
														   {
															$update5=UpdateQry($conn,"counter.counter_order_m","delete_flag=1,delete_index_godown=1","where corder_index=$corder_index");
																if($update5)
																{
																$error=0;
																}
																else
																{
																$error = 1;
																break;
																}
														   }
														   else
														   {
															$update6=UpdateQry($conn,"counter.counter_order_m","delete_flag=NULL,delete_index_godown=NULL","where corder_index=$corder_index");
																if($update6)
																{
																$error=0;
																}
																else
																{
																$error = 1;
																break;
																}
		
														   }
														}
													}
													
												}
												
											  }
										}
								  }
								  else
								  {
								    $error = 1;
									break;
								  }
								}
								else
								{
									$error = 1;
									break;
								}
							 }
						}
						else
						 {
							pg_query($conn,$ret_wrk);
							$error = 1;
						 }
						 
					if($error == 1)
					{
						pg_query($conn,$ret_wrk);
						$dis_msg = "Operation failed !!!";
					}
					else if($error == 0)
					{		
						pg_query($conn,$com_wrk);
						$dis_msg = "Deleted Successfully !!!";
					}
				}
			 else
			 {
				pg_query($conn,$ret_wrk);
				$dis_msg = "Please correctly input all mandaratory fields";
			 }
		  if($dis_msg)
		  {
		    msgalert($dis_msg);
			print("<script> window.parent.location.href='delete_ago_product.php';</script>");
		  }
		}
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
	function supautocomplete()
	{
	 $(document).ready(function(){
		//alert('IN..........')
		$( "#suppliername" ).autocomplete({
		source: 'searchsupl_man.php',
		minLength: 1,
		focus: function( event, ui ) { // What happens when an autocomplete result is focused on
					$("#suppliername").val( ui.item.value );
					return false;
			  },
			  select: function ( event, ui ) { // What happens when an autocomplete result is selected
				  $("#suppliername").val( ui.item.value );
				  $('#supplier').val( ui.item.id );
			  }
		});
		
	});
	if(document.getElementById("suppliername").value=="")
	document.getElementById("supplier").value=="";
	}
function pdtautocomplete(val)
{ 
	
	var supp_id=document.frm.supplier.value;
	if(supp_id)
	{
		  $(document).ready(function(){
		  $("#product_sel"+val).autocomplete({
			   source: 'searchsupl_man1_auto.php?supplier_id='+supp_id, // The source of the AJAX results
				minLength: 1, // The minimum amount of characters that must be typed before the autocomplete is triggered
				focus: function( event, ui ) { // What happens when an autocomplete result is focused on
					$("#product_sel"+val).val( ui.item.value );
					return false;
			  },
			  select: function ( event, ui ) { // What happens when an autocomplete result is selected
				  $("#product_sel"+val).val( ui.item.value );
				  $('#txt_prod_code'+val).val( ui.item.id );
			  }
		  });
		});
	}
	else
	{
	alert("Please Choose Supplier Id!"); 
	return false;
	}
	if(document.getElementById("product_sel"+val).value=="")
	clear_row(val);
}

	</script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script>
		function stringchknum(vlue,idv)
		{
			if (isNaN(vlue))
			{
				document.getElementById(idv).value="";
				alert("Only Numbers are Possible");
				return false;
			}
			else
			{
				return true;
			}
		}
		function resetall()
		{
			window.parent.location.href='delete_ago_product.php';
		}
		
		function fullvalid(btnid)
			{
					var flag=0;
						if(document.getElementById('intend_num').value==0)
						{
								alert('Deletion Number Is Missing');
								document.getElementById('intend_num').focus();
								var flag=1;
								return false;
						}
						else if(document.getElementById('dated').value==0)
						{
								alert('Deletion Date Is Missing');
								document.getElementById('dated').focus();
								var flag=1;
								return false;
						}
						else if(document.getElementById('cmb_order').value==0)
						{
								alert('Please Select A Godown Order');
								document.getElementById('cmb_order').focus();
								var flag=1;
								return false;
						}
						else if(!document.getElementById('remarks').value.trim())
						{
								alert('Please Enter Remarks');
								document.getElementById('remarks').focus();
								var flag=1;
								return false;
						}

					if(flag==0)
					{
					 var btnvalue=document.getElementById(btnid).value;
					 //alert(btnvalue);
					    if(btnvalue=='Delete')
						var r=confirm("Do you want to Delete ..?");
						else if(btnvalue=='Save')
						var r=confirm("Do you want to Save ..?");
						else if(btnvalue=='Update')
						var r=confirm("Do you want to Update ..?");
						else if(btnvalue=='Approve')
						var r=confirm("Do you want to Approve ..?");
						if (r==true)
						{
						document.getElementById("butn_save").style.display='none';
						return true;
						}
						else
						{
						return false;
						}
					
					}
					else
					return false;
			}
		
		
		
	</script>
	
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
	<style type="text/css">
	.mandatory
	{
		color:red;
	}
	</style>
</head>
<body>
	<form id="frm" name="frm" method="post" action="">
	<div id="loading" align="center" > 
	  
</div>
	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
	<?php
	if($flagfunc)
	{
	?>
	<input type="hidden" name="order_index" id="order_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hiddeleteval" id="hiddeleteval" value="<?php print($deletefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
	<input type="hidden" name="pdtindex" id="pdtindex" value="">
	
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>DELETE AUTOMATIC GODOWN ORDER</b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
		  		 <td colspan="5" ><legend>Deletion Details</legend></td>
		  	</tr>
			<tr>
			<td width="23%" align="left"><label class="fontlabel">Deletion  Number </label></td>
			<td width="1%">:</td>
			<td width="16%"><input type="text" name="intend_num" id="intend_num" value="<?php echo $intend_code ?>" class="txtboxreadonly" maxlength="20" readonly="readonly"></td>
			<td width="" align="left"><label class="fontlabel">Deletion Date<span class="mandatory">*</span></label></td>
			<td width="">:</td>
			<td width=""><input type="text" name="dated" id="dated" value="<?php echo $curnt_date; ?>" class="textboxsmall1" onBlur="checkDate(this);"  maxlength="10" readonly="true">
			<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
			<script type="text/javascript">
			    document.getElementById("cal1").style.visibility = 'hidden';
				Calendar.setup({
				inputField : "dated",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			</script>
			</td>
		</tr>
		<tr>
			<td width="23%" align="left"><label class="fontlabel">Order Number<span class="mandatory">*	</span></label></td>
			<td width="1%">:</td>
			<td width="16%">
			<select name="cmb_order" id="cmb_order" class="combo_small"   onChange="load_details('Load_product');"  style="width:150px ">
					<option value="0">-Select Order-- </option>
					<?php 
					// $curnt_dbdate=getdbdate($curnt_date);
					 //LoadCombo($conn,"godown.godown_order_m","order_index","order_id",'',"where autopo_status=1 and app_status=3 and status='Pending' and ('$curnt_dbdate'-ord_date)>45 and (delete_flag!=1 or delete_flag is null) order by order_index"); 
					 $curnt_dbdate=getdbdate($curnt_date);
					 $prev_month=date("m",strtotime("-3 Months"));
					 $first_date=date("Y-$prev_month-01", strtotime($curnt_dbdate));
					 $second_date=date("Y-m-t", strtotime($curnt_dbdate));
								// echo $sql="select order_index,order_id,ord_date,supplier_index from godown.godown_order_m where autopo_status=1 and status='Pending' and
								//  (('$curnt_dbdate'-ord_date)>23 or ('$curnt_dbdate'-date(created)>23) ) and (delete_flag!=1 or delete_flag is null) order by order_index";
					 			$sql="select order_index,order_id,ord_date,supplier_index from godown.godown_order_m where autopo_status=1 and status='Pending' and
								 ord_date between '$first_date' and '$second_date' and (delete_flag!=1 or delete_flag is null) order by order_index";
								//print $sql;
								$sql1=pg_query($sql);
								while($row=pg_fetch_array($sql1))
								{
								    $order_index=$row[order_index];
								    $order_id=$row[order_id];
									$ord_date=$row[ord_date];
									$ord_date=getdisplaydate($ord_date);
									$supplier_index=$row[supplier_index];
									$supplier_id=getAfield($conn,"sup_id","parameter.supplier_m","where sup_index=$supplier_index");
									$prd_count=getAfield($conn,"count(*)","godown.godown_order_d","where order_index=$order_index and product_index not in
									(SELECT product_index FROM godown.purchase_invoice_d where order_index=$order_index)");
									if($prd_count>0)
									{
									 $order_id=$order_id."  ".$ord_date."  ".$supplier_id;
								     print("<option value=\"$order_index\">$order_id</option>");
									}
								}
					 ?>
			     </select>
            </td>
			
			<td width="23%" align="left" rowspan="1"></td>
			<td width="1%"></td>
			<td width="16%"></td>
			
		</tr>
		<tr>
		  <td colspan="3"><div id="supname"></div> </td>
		  <td width="28%">&nbsp;</td>
		</tr>
	    </table>
		<div id="date_div" style="display:none; ">
		<table width="100%" height="49">
		<tr>
			<td width="23%" align="left"><label class="fontlabel">Order Date</label></td>
			<td>:
			  <input type="text" name="ord_dated" id="ord_dated"  class="textboxsmall1" onBlur="checkDate(this);" onChange="checkord_date(this.value);" autofocus="autofocus" maxlength="10">
			  <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
		      <script type="text/javascript">
				Calendar.setup({
				inputField : "ord_dated",
				ifFormat : "%d/%m/%Y",
				button : "cal2"
				}); 
			  </script></td>
			<td width="18%" align="left"></td>
			<td width="1%"></td>
			<td width="18%">			 
		    </td></tr>
		</table>
		</div>
		<div id="manufctr_div" style="display:none; ">
		<table width="70%" height="49" bgcolor="#CCCCCC" align="center">
		<tr><td colspan="5" align="center">Previous Purchase Order Details</td></tr>
		<tr>
		</tr>
		<tr>
			<td width="13%"></td>
			<td width="25%" align="left" class="smallabel12">Last Order Number :</td>
			<td width="22%" id="tdintend" class="smallabel11"></td>
		    <td width="25%" class="smallabel12">Order Date :</td>
			<td width="15%" id="tdorddate" class="smallabel11"></td>
		</tr>
		<tr>
			<td></td>
			<td width="25%" align="left" class="smallabel12">No.Of Product Ordered :</td>
			<td id="tdordqty" class="smallabel11"></td>
			<td class="smallabel12">No.Of Product Received :</td>
			<td id="tdrecvqty" class="smallabel11"></td>
		</tr>
		<tr>
			<td></td>
			<td width="25%" align="left" class="smallabel12">Received Date :</td>
			<td id="tdrecvdat" class="smallabel11"></td>
			<td class="smallabel12">Status :</td>
			<td id="tdstatu" class="smallabel11"></td>
		</tr>
		<tr>
			<td></td>
			<td width="25%" align="left" class="smallabel12">Invoice Number :</td>
			<td id="tdinvoice" class="smallabel11"></td>
			<td class="smallabel12"></td>
			<td  class="smallabel11"></td>
		</tr>
		</table>
		</div>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  
	  <tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="104%" height="139">
			<tr>
				
		  		<td colspan="14" ><legend>Product Details</legend></td>
		 		 <td colspan="9"></td>
		  	</tr>
		<tr bgcolor="#F6F6F6">
			<th width="16%" align="center" class="tdtr1s">Product Name</th>
			<th width="6%" align="center" class="tdtr1s">Type</th>
			<th width="6%" align="center" class="tdtr1s">Box Quantity</th>
			<th width="6%" align="center" class="tdtr1s">Boxes</th>
			<th width="6%" align="center" class="tdtr1s">Quantity</th>
			<th width="6%" align="center" class="tdtr1s">Cost</th>
			<th width="6%" align="center" class="tdtr1s">Stock</th>
			<th width="9%" align="center" class="tdtr1s">Monthly Requirement</th>
			<th width="8%" align="center" class="tdtr1s">Avarage Sales</th>
			<th width="8%" align="center" class="tdtr1s">Invoice Number</th>
			<th width="8%" align="center" class="tdtr1s">Invoice Date</th>
			<th width="6%" align="center" class="tdtr1s">Lastp. Quantity</th>
			<th width="6%" align="center" class="tdtr1s">Counter Stock</th>
			<th width="6%" align="center" class="tdtr1s">Other Stock</th>
			<th width="3%" bgcolor="#FFFFFF"></th>
		</tr>
		
				<?php 
				
				if($sup_index)
				{
					$sel_cmp=pg_query($conn,"select * from parameter.supplier_d where sup_index='$sup_index'");
					while($cmpnce=pg_fetch_array($sel_cmp))
					{
						$comp_index=$cmpnce['comp_index'];
						$sql_pro=pg_query($conn,"select * from parameter.product_m where comp_index='$comp_index'");
						while($prodct=pg_fetch_array($sql_pro))
						{
							$product_index=$prodct['product_index'];
							$description=$prodct['description'];
							$ptype=$prodct['ptype'];
							$company=getAfield($conn,"comp_id","parameter.company_m","where comp_index=$comp_index");
							$product_display=$description."  ".$ptype."(Company :".$company.")";
								echo "<option value=$product_index >$product_display</option>";
							
						}
					}
				}
			 ?>
			<td></td>
		</tr> 
		<?php
		for($im=1;$im<=350;$im++)
		{
		?>
		<tr id="<?php echo 'added'.$im;?>" style="display:none ">
		<input type="hidden" name="txt_hid_id<?php echo $im ?>" id="txt_hid_id<?php echo $im ?>" value="">
			<td>
			<!--<select name="product_sel<?php echo $im ?>" id="product_sel<?php echo $im ?>" class="combo_order" onChange="return ajaxpagemcpmsval(<?php echo $im ?>,this.value);">
				<option value="0">--Select Product--</option>
				<?php 
				
				if($sup_index)
				{
					$sel_cmp=pg_query($conn,"select * from parameter.supplier_d where sup_index='$sup_index'");
					while($cmpnce=pg_fetch_array($sel_cmp))
					{
						$comp_index=$cmpnce['comp_index'];
						$sql_pro=pg_query($conn,"select * from parameter.product_m where comp_index='$comp_index'");
						while($prodct=pg_fetch_array($sql_pro))
						{
							$product_index=$prodct['product_index'];
							$description=$prodct['description'];
							$company=getAfield($conn,"comp_id","parameter.company_m","where comp_index=$comp_index");
							$product_display=$description."(Company :".$company.")";
								echo "<option value=$product_index >$product_display</option>";
							
						}
					}
				}
			 ?>
			</select>-->
			<input type="text" name="product_sel<?php echo $im ?>" id="product_sel<?php echo $im ?>" value="" class="txtboxlarge12" onKeyPress="return pdtautocomplete(<?php echo $im ?>);" onKeyUp="return autosearch('<?php echo $im ?>',event);" onChange="return ajaxpagemcpmsval(<?php echo $im ?>,this.value);">
			<input type="hidden" name="txt_prod_code<?php echo $im ?>" id="txt_prod_code<?php echo $im ?>" value="">
			</td>
			<!--</td>-->
			<td align="center"><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value="" class="verysmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_bx_qty<?php echo $im ?>" id="txt_bx_qty<?php echo $im ?>" value="" class="verysmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_bx<?php echo $im ?>" id="txt_bx<?php echo $im ?>" value="" class="verysmall" onKeyPress="return numeric(event);" onChange="return ajaxpagemcpmscost(<?php echo $im ?>,this.value);" maxlength="10"></td>
			<td align="center"><input type="text" name="txt_qty<?php echo $im ?>" id="txt_qty<?php echo $im ?>" value="" class="normalsmall" readonly="readonly" ></td>
			<td align="center"><input type="text" name="txt_cost<?php echo $im ?>" id="txt_cost<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_stck<?php echo $im ?>" id="txt_stck<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_mnt<?php echo $im ?>" id="txt_mnt<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_avg_sal<?php echo $im ?>" id="txt_avg_sal<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_inv_no<?php echo $im ?>" id="txt_inv_no<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_dat<?php echo $im ?>" id="txt_dat<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_lp_qty<?php echo $im ?>" id="txt_lp_qty<?php echo $im ?>" value="" class="verysmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_cstk<?php echo $im ?>" id="txt_cstk<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_airstk<?php echo $im ?>" id="txt_airstk<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
			<!--<td align="center"><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="delproduct(<?php echo $im;?>)"/></td>-->
		</tr>
		<?php
		}
		?>
		<tr>
			<th>Remarks</th>
			<td><textarea name="remarks" id="remarks" class="txtboxlarge1"></textarea></td>
		</tr>
		
		</table>
     </fieldset></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
			<td align="center">
			  <input type="submit" name="butn_save" id="butn_save"  value="Delete"  onClick="return fullvalid(this.id);"  <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>> 
			  <input type="submit" name="butn_appruv" id="butn_appruv" class="button1m" value="Approve" onClick="return checkorder(this.id);" style="display:none; "> 
			  <input type="button" name="butn_print_off" id="butn_print_off" class="button1m" value="Indent Print" onClick="return goaction_office();" style="display:none;">
			  <input type="button" name="butn_word_off" id="butn_word_off" class="button1m" value="Indent Word" onClick="return goaction_word();" style="display:none;">
			  <input type="button" name="butn_print_apprv" id="butn_print_apprv" class="button1m" value="Order Print" onClick="return goaction_approv();" style="display:none;"> 
			  <input type="button" name="butn_word_apprv" id="butn_word_apprv" class="button1m" value="Order word" onClick="return goaction_approv_word();" style="display:none;">			  
			  <input type="submit" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
			<td width="1%">&nbsp;</td>
			<td width="1%"></td>
			
		</tr>
	  </table>
		
	</td>
	</tr>
	</table>
	
	</form>
`	<?php 
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>
</body>
</html>
<?php
	///////////////Get Next Intend Number/////////////////////////////////////////////////////////////////////////////////////////
	function getnextdeleteAGO($conn)
	{
		
		$delete_id=getAfield($conn,"delete_id","godown.delete_ago","order by to_number(delete_id,'9999999999999999999999999') desc limit 1");
		$id=explode("/", $delete_id);
		
		$nxtid=$id[1]+1;
		
		$nxt_del_id='DAGO/'.$nxtid;
		
		return($nxt_del_id);
	}
	
?>