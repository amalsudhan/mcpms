<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	include("../Counter/salesajax.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	//echo $CurUsId;
	
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	/*if($counter_indx)
	$counter_indx=$counter_indx;
	else
	$counter_indx=8;*/
	//$counter_indx=8;
	if($counter_indx)
	$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");
	
	/*$date1=isset($_POST['dated_from']) && trim($_POST['dated_from'] )? $_POST['dated_from'] :'';
	if($date1)
		$db_from=getdbdate($date1);
	$date2=isset($_POST['dated_to']) && trim($_POST['dated_to'] )? $_POST['dated_to'] :'';
	if($date2)
		$db_to=getdbdate($date2);*/
	$counter_sel=isset($_POST['sel_counter']) && trim($_POST['sel_counter'] )? $_POST['sel_counter'] :'';
	$search_val=isset($_POST['search_val']) && trim($_POST['search_val'] )? $_POST['search_val'] :''; 
	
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
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script>
		function fullvalid()
		{
			if(document.getElementById("sel_counter").value==0)
			{
				alert("Please Select Counter");
				document.getElementById("sel_counter").focus();
				return false;
			}
			else if(document.getElementById("search_val").value==0)
			{
			    alert("Please Select Company ID First Letter");
				document.getElementById("search_val").focus();
				return false;
			}
			
			else
			{
			 return true;
			}
		}
		
		function dashboard(id)	
		{  
		 //alert("haii");
	     //alert(id)

				var p_index=id;
				
						$.ajax ({
									type: "POST",
									url: "model_counter_stock.php",
									data: {p_index:p_index},
									success: function(result)
									{
										$("#myModal").modal('show');
										$(".modal-body").html(result);
									}	// end success
						});	// end ajax
		}
		
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='aco_monitoring.php';
		}
		
				
	</script>
	
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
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

	?>
	<br><br><br><br>
	<input type="hidden" name="exp_trans_index" id="exp_trans_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>AUTOMATIC COUNTER ORDER MONITORING SYSTEM</b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>MONITORING</legend></td>
		 		 <td></td>
		  	</tr>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Counter Id </td>
			<td width="1%">:</td>
			<td width="27%"><select name="sel_counter" id="sel_counter" >
			<option value=0>select</option>
			<?php
			if($counter_indx)
			{
			?>
			<option value="<?php echo $counter_indx ?>" selected><?php echo $counter_id ?></option>
			<?php
			}
			else
			{
			?>
			<?php  LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_sel,"where status='C' order by counter_id asc"); ?>
			<?php
			}
			?>
			</select></td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		<!--<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">From Date</td>
			<td>:</td>
			<td><input type="text" name="dated_from" id="dated_from" value="<?php if($date1) echo $date1; else  echo $curnt_date;?>" class="textboxsmall1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
                <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
                <script type="text/javascript">
				Calendar.setup({
				inputField : "dated_from",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			  </script>
            </td>
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">To Date</td>
			<td>:</td>
			<td><input type="text" name="dated_to" id="dated_to" value="<?php if($date2) echo $date2; else  echo $curnt_date;?>" class="textboxsmall1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
                <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal12"/>
                <script type="text/javascript">
				Calendar.setup({
				inputField : "dated_to",
				ifFormat : "%d/%m/%Y",
				button : "cal12"
				}); 
			  </script>
            </td>
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr>-->
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Company ID First Letter</td>
			<td width="1%">:</td>
			<td width="28%"><select name="search_val" id="search_val">
			 <option value="0" selected>--Select--</option>
			 <?php
				
				   if($search_val)
				   {
					?>
					<option value="<?php echo $search_val ?>" selected><?php echo $search_val ?></option>
					<?php
				   }
				   else
				   {
						foreach (range('A', 'Z') as $char)
						{ 
						  ?>
						  <option value="<?php echo "$char";?>"><?php echo "$char";?></option>
						  <?php
						}
				   }
			?>
			</select></td> 
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
	    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  <tr>
		<td align="center">
		  <input type="submit" name="butn_show" id="butn_show" class="button1m" value="Show" onClick="return fullvalid();"> 
		   <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
		<td width="1%">&nbsp;</td>
		<td width="1%"></td>
			
	</tr>


  <td class="labels"><fieldset class="fieldsetnew">
	<table width="" border="0">
		<tr>
		<th width="30%" align="left"><font size="+3">Product Name</font></th>
		<th width="15%" align="left"><font size="+3">Type</font></th>
		<th width="15%" align="left"><font size="+3">Current Stock</font></th>
		<th width="15%" align="left"><font size="+3">Re-Order Qty</font></th>
		</tr>
			 <?php
			 
			   if(isset($_POST['butn_show']))
				 {
						//$selcomp="select comp_id,comp_index from parameter.company_m where comp_id like '$search_val%' order by comp_id";
						$selcomp="select distinct(comp_id),comp_index from parameter.reorder_level where counter_index='$counter_sel' and comp_id like '$search_val%' order by comp_id";

						$exccomp=pg_query($conn,$selcomp);
						while($comprows=pg_fetch_object($exccomp))
						{
							 $comp_id=$comprows->comp_id;
							 $comp_index=$comprows->comp_index;
							 print("<tr  bgcolor=\"#f7f9f9\">");
							 print("<td colspan=\"3\" align=\"left\" class=\"tdtr1s\"><font color=\"#f25804\">Company ID:$comp_id</font></td>");
							 print(" </tr>");
							
							$qry_pro="select product_index,description,ptype from parameter.product_m where
							product_index is not null and  
							product_index not in(select product_index from counter.counter_order_d where autopostatus=1 and 
							corder_index in (select corder_index from counter.counter_order_m where counter_index=$counter_sel))  
							and comp_index=$comp_index order by description";
							$sql_pro=pg_query($conn,$qry_pro);
							$numRows=pg_num_rows($sql_pro);
								if($numRows>0)
								{
									while($prod_row=pg_fetch_object($sql_pro))
									{
									 $product_index=$prod_row->product_index;
									 $CounterStock=getAfield($conn,"sum(counter_quantity-sales_quantity)","godown.stock_godown_d"," where counter_index='$counter_sel' and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_m where product_index=$product_index)");
									 if($CounterStock<0 || !$CounterStock) $CounterStock=0;
									 $reorder_level=getAfield($conn,"reorder_level","parameter.reorder_level"," where counter_index='$counter_sel' and product_id in (select product_id from parameter.product_m where product_index=$product_index)");
                                     
										 if($reorder_level > $CounterStock)
										   {	
											   $corder_index=trim(getAfield($conn,"corder_index","counter.counter_order_m","where  counter_index=$counter_sel and autopostatus='1'  and app_status=3 and corder_id in
												(select corder_id from counter.counter_order_d where product_index='$product_index' )order by corder_date desc limit 1"));	
												  if($corder_index)
													{
													$qry_pro1="select creceipt_index from counter.counter_receipt_d where product_index='$product_index' and creceipt_index in
																	(select creceipt_index from counter.counter_receipt_m  where counter_index=$counter_sel and corder_index in 
																	( select issue_index from godown.counter_issue_m where counter_index=$counter_sel and app_status=3 and status='C' and corder_index=$corder_index 
																	and issue_index in(select issue_index from godown.counter_issue_d where product_index='$product_index')
																	)and  receiptid is not null )";
													$qry_del_count="select count(*) as delete_count from counter.counter_order_d where corder_index=$corder_index and product_index='$product_index' and delete_flag=1 and autopostatus=0";
													}
													
													if($qry_pro1 && $qry_del_count)
													{
														$sql_pro1=pg_query($conn,$qry_pro1);
														$numRow=pg_num_rows($sql_pro1);
														
														$res_del_count=pg_query($conn,$qry_del_count);
														$Rows=pg_fetch_object($res_del_count);
														$del_count=$Rows->delete_count;
													}
													
													if($numRow>0) 
													{
													 $description=$prod_row->description;
													 $ptype=$prod_row->ptype;
													 //echo "<br>".$description."===".$CounterStock."===".$reorder_level;
													?>
														<tr id="<?php echo $product_index;?>" height="15%" onClick="return dashboard(this.id);">
														<td align="left" class="tdtr1"><font color=\"#b747ef\"><b><?php print($description);?></b></font></td>
														<td align="left"><font color=\"#b747ef\"><b><?php print($ptype); ?></b></font></td>
														<td align="center"><font color=\"#b747ef\"><b><?php print($CounterStock); ?></b></font></td>
														<td align="center"><font color=\"#b747ef\"><b><?php print($reorder_level); ?></b></font></td>
														</tr>
													<?php 
													
													}
													else if(!$corder_index)
													{
													 $description=$prod_row->description;
													 //echo "<br>".$description."===".$CounterStock."===".$reorder_level;
													?>
														<tr id="<?php echo $product_index;?>" height="15%" onClick="return dashboard(this.id);">
														<td align="left" class="tdtr1"><font color=\"#b747ef\"><b><?php print($description);?></b></font></td>
														<td align="left"><font color=\"#b747ef\"><b><?php print($ptype); ?></b></font></td>
														<td align="center"><font color=\"#b747ef\"><b><?php print($CounterStock); ?></b></font></td>
														<td align="center"><font color=\"#b747ef\"><b><?php print($reorder_level); ?></b></font></td>
														</tr>
													<?php 
													}
													else if($del_count>0)
													{
													 $description=$prod_row->description;
													 //echo "<br>".$description."===".$CounterStock."===".$reorder_level;
													?>
														<tr id="<?php echo $product_index;?>" height="15%" onClick="return dashboard(this.id);">
														<td align="left" class="tdtr1"><font color=\"#b747ef\"><b><?php print($description);?></b></font></td>
														<td align="left"><font color=\"#b747ef\"><b><?php print($ptype); ?></b></font></td>
														<td align="center"><font color=\"#b747ef\"><b><?php print($CounterStock); ?></b></font></td>
														<td align="center"><font color=\"#b747ef\"><b><?php print($reorder_level); ?></b></font></td>
														</tr>
													<?php 
													}
				 
										   }
									}
								}
					 
					 
						}
				 }

			 ?>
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
<!--*---------------------------------------MODEL POP-UP-----------------------------------------------------*-->
<!--*--------------------------------------------------------------------------------------------------------*-->

	</form>
</body>
</html>