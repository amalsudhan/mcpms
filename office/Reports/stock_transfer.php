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
	
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	
	//$counter_indx=8;
	if($counter_indx)
	$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");
	
	$date1=isset($_POST['dated_from']) && trim($_POST['dated_from'] )? $_POST['dated_from'] :'';
	if($date1)
		$db_from=getdbdate($date1);
	$date2=isset($_POST['dated_to']) && trim($_POST['dated_to'] )? $_POST['dated_to'] :'';
	if($date2)
		$db_to=getdbdate($date2);
	
	$rprt_typ=isset($_POST['rad_from']) && trim($_POST['rad_from'] )? $_POST['rad_from'] :1;
	$search_by=isset($_POST['sel_by']) && trim($_POST['sel_by'] )? $_POST['sel_by'] :1;
	$search_type=isset($_POST['sel_typ']) && trim($_POST['sel_typ'] )? $_POST['sel_typ'] :1;
	$search_value=isset($_POST['txt_value']) && trim($_POST['txt_value'] )? $_POST['txt_value'] :'';
	$counter_sel=isset($_POST['sel_counter']) && trim($_POST['sel_counter'] )? $_POST['sel_counter'] :'';
	$counter_to=isset($_POST['to_counter']) && trim($_POST['to_counter'] )? $_POST['to_counter'] :0;
	$title="Stock Transfer Reports From ";
	if($counter_sel)
	{
		$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_sel");
		$title .=$cuntr_id;
	}
	if($counter_to)
	{
		$cuntr_id_to=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_to");
		$title .=" To ".$cuntr_id_to;
	}
	if($date1 && $date2)
	{
		$title .=" , Date Between ".$date1." And ".$date2;
	}
	else
	{
		$title .=" Of ".$date1;
	}
	if($search_value)
	{
		if($search_by==1)
			$title_cnd='Product Id';
		else
		if($search_by==2)
			$title_cnd='Description';
		else
		if($search_by==3)
			$title_cnd='Product Type';
		else
		if($search_by==4)
			$title_cnd='Chemical Name';
		else
		if($search_by==5)
			$title_cnd='Company Id';
			
		if($search_type==1)
			$title_cnd=$title_cnd." Start With ".$search_value;
		else
		if($search_type==2)
			$title_cnd=$title_cnd." Have Any Where ".$search_value;
			
		$title_cnd_d=$title." And ".$title_cnd;
	}
	else
	$title_cnd_d=$title;
	//echo $title_cnd_d;
	if(isset($_POST['butn_show']))
	{
		if($search_by)
		$_SESSION['search_by']=$search_by;
		if($title_cnd_d)
		$_SESSION['title_blnz']=$title_cnd_d;
		if($search_value)
		$_SESSION['search_value1']=$search_value;
		$_SESSION['rprt_typ']=$rprt_typ;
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
			var date1s=document.getElementById("dated_from").value;
			var date2s=document.getElementById("dated_to").value;
			if(!document.getElementById("dated_from").value)
			{
				alert("Please Select The Date");
				document.getElementById("dated_from").focus();
				return false;
			}
			if(date1s && date2s)
			{
				dateFirst = date1s.split('/');
				dateSecond = date2s.split('/');
				var D1 = new Date(dateFirst[2], dateFirst[1], dateFirst[0]); //Year, Month, Date
				var D2 = new Date(dateSecond[2], dateSecond[1], dateSecond[0]);
				
				if(D1>D2)
				{
					alert("Please Enter A Valid Date Differene");
					document.getElementById("dated_from").focus();
					return false;
				}
			}
			
		}
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='stock_transfer.php';
		}
		function go_pdf(date1,date2,serch_val)
		{
			
			window.open ('stck_trnsfr_pdf.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val);
		}
		function go_excel(date1,date2,serch_val)
		{
			
			window.open ('stck_trnsfr_excel.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val);
		}
		function check_cntr()
		{
			var frm_vlue=document.getElementById("sel_counter").value;
			var to_value=document.getElementById("to_counter").value;
			if(frm_vlue==to_value)
			{
				document.getElementById("to_counter").value=0;
				alert("Transfer Report Not Possible In Same Counter");
				return false;
			}
		}
		 function type_autocomplete()
	     {
				  
				  $(function()
				   {
					 $( "#txt_value" ).autocomplete({
					 source: function(request, response) {
					 $.getJSON
					 (
						"Select_type.php",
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
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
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
		<tr class="headerrow">
			<td colspan="3" align="center"><b>STOCK TRANSFER REPORT </b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Search</legend></td>
		 		 <td></td>
		  	</tr>
			<?php
			if($counter_indx)
			{
			?>
		<tr>
			<td width="18%" align="left"></td>
			<td align="left" class="tdtr"><input type="radio" name="rad_from" id="rad_from" value="1" <?php if($rprt_typ==1 || !$rprt_typ) { ?> checked <?php }?> onClick="submit(this.form);">Counter From</td>
			<td></td>
			<td class="tdtr"><input type="radio" name="rad_from" id="rad_from" value="2" <?php if($rprt_typ==2) { ?> checked <?php }?> onClick="submit(this.form);">Counter To</td>
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr>
		<?php
		}
		?>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Counter From </td>
			<td width="1%">:</td>
			<td width="27%"><select name="sel_counter" id="sel_counter" onChange="return check_cntr();">
			<?php
			if($counter_indx && $rprt_typ==1)
			{ 
			?>
			<option value="<?php echo $counter_indx ?>" selected><?php echo $counter_id ?></option>
			<?php
			}
			else
			if($rprt_typ==1)
			{
			
			 LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_sel,"where status='C' order by counter_id asc"); ?>
			<?php
			}
			else
			if($rprt_typ==2 && $counter_indx)
			{
				LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_to,"where status='C' and counter_index!=$counter_indx order by counter_id asc"); 
			}
			?>
			</select></td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Counter To </td>
			<td width="1%">:</td>
			<td width="27%"><select name="to_counter" id="to_counter" onChange="return check_cntr();">
			<?php
			if($rprt_typ==1)
			{
			?>
			<option value="0" selected>--Select--</option>
			<?php 
			}
			if($counter_indx && $rprt_typ==1)
			{ 
				LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_to,"where status='C' and counter_index!=$counter_indx order by counter_id asc"); 
			}
			else
			if($rprt_typ==1)
			{
				LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_to,"where status='C' order by counter_id asc"); 
			}
			else
			if($rprt_typ==2 && $counter_indx)
			{
			?>
			<option value="<?php echo $counter_indx ?>" selected><?php echo $counter_id ?></option>
			<?php
			}
			?>
			
			</select></td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		<tr>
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
			
			<option value="1" selected>Product Id</option>
			<option value="2">Description</option>
			<option value="3">Product Type</option>
			<option value="4">Chemical Name</option>
			<option value="5">Comp Id</option>
			<?php
			}
			else
			if($search_by==2)
			{
			?>
			
			<option value="1">Product Id</option>
			<option value="2" selected>Description</option>
			<option value="3">Product Type</option>
			<option value="4">Chemical Name</option>
			<option value="5">Comp Id</option>
			<?php
			}
			else
			if($search_by==3)
			{
			?>
			
			<option value="1">Product Id</option>
			<option value="2">Description</option>
			<option value="3" selected>Product Type</option>
			<option value="4">Chemical Name</option>
			<option value="5">Comp Id</option>
			<?php
			}
			else
			if($search_by==4)
			{
			?>
			
			<option value="1">Product Id</option>
			<option value="2">Description</option>
			<option value="3">Product Type</option>
			<option value="4" selected>Chemical Name</option>
			<option value="5">Comp Id</option>
			<?php
			}
			else
			if($search_by==5)
			{
			?>
			
			<option value="1">Product Id</option>
			<option value="2">Description</option>
			<option value="3">Product Type</option>
			<option value="4">Chemical Name</option>
			<option value="5" selected>Comp Id</option>
			<?php
			}
			?>
			</select>
            </td>
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr>
		<!--<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Search Type</td>
			<td>:</td>
			<td><select name="sel_typ" id="sel_typ" onChange="">
			<?php
			if($search_type==1)
			{
			?>
			<option value="1" selected>Start With</option>
			<option value="2">Any Where</option>
			<?php
			}
			else
			if($search_type==2)
			{
			?>
			<option value="1">Start With</option>
			<option value="2" selected>Any Where</option>
			<?php
			}
			?>
			</select>
            </td>
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr>-->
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
   <td colspan="2"></td>
  </tr>
  <tr>
		<td align="center">
		  <input type="submit" name="butn_show" id="butn_show" class="button1m" value="Show" onClick="return fullvalid();"> 
		   <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
		<td width="1%">&nbsp;</td>
		<td width="1%"></td>
			
	</tr>
  </table>
  <table width="90%" align="center">
		<?php
		if(isset($_POST['butn_show']))
		{
		?>
		<tr>
			<td width="71%"></td>
			<td width="19%"></td>
			<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
			onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>','<?php echo $search_value ?>');">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>',<?php echo $rprt_typ ?>,'<?php echo $search_value ?>');">&nbsp;&nbsp;</td>
		</tr>
		
		<tr>
		<td colspan="5">
		<table id="stck_trnsfr_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		
		<th width="18%" align="left">Product Name</th>
		<th width="20%" align="left">Type</th>
		<th width="15%" align="left">Company Id</th>
		<th width="15%" align="left">Batch Id</th>
		<th width="15%" align="left">Counter To</th>
		<th width="15%" align="left">Transfer Quantity</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		
		<th width="18%" align="left">Product Name</th>
		<th width="20%" align="left">Type</th>
		<th width="15%" align="left">Company Id</th>
		<th width="15%" align="left">Batch Id</th>
		<th width="15%" align="left">Counter To</th>
		<th width="15%" align="left">Transfer Quantity</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#stck_trnsfr_grid').DataTable({
					 "order": [0, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 5 }],
					"sAjaxSource": "stck_trnsfr_grid.php"
				});
				
		  		$('#stck_trnsfr_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#stck_trnsfr_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
			<?php
				if(isset($_POST['butn_show']))
				{
				?>
			<?php
			
				$qry_sale="select product_index,batch_id,qty_transferred,transfer_index,transfer_id from counter.counter_transfer_d where product_index IN";
				
					$qry="select product_index from parameter.product_m where product_index is not null";
					if($search_by==1)
					{
						if($search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and product_id like '$strup%' or product_id like '$strlw%' or product_id like '$strfir%'";
							//else
							//if($search_type==2)
							//$qry .=" and product_id like '%$strup%' or product_id like '%$strlw%' or product_id like '%$strfir%'";
						}
					}
					else
					if($search_by==2)
					{
						if($search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and description like '$strup%' or description like '$strlw%' or description like '$strfir%'";
							//else
							//if($search_type==2)
							//$qry .=" and description like '%$strup%' or description like '%$strlw%' or description like '%$strfir%'";
						}
					}
					else
					if($search_by==3)
					{
						if($search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%'";
							//else
							//if($search_type==2)
							//$qry .=" and ptype like '%$strup%' or ptype like '%$strlw%' or ptype like '%$strfir%'";
						}
					}
					else
					if($search_by==4)
					{
						if($search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and chemical_name like '$strup%' or chemical_name like '$strlw%' or chemical_name like '$strfir%'";
							//else
							//if($search_type==2)
							//$qry .=" and chemical_name like '%$strup%' or chemical_name like '%$strlw%' or chemical_name like '%$strfir%'";
						}
					}
					else
					if($search_by==5)
					{
						if($search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%'";
							//else
							//if($search_type==2)
							//$qry .=" and comp_id like '%$strup%' or comp_id like '%$strlw%' or comp_id like '%$strfir%'";
						}
					}
					if($date1)
					{
						if($counter_indx)
						{
							$qry_sale=$qry_sale."($qry) and transfer_index IN";
							$qry_grid="($qry) and transfer_index IN";
						}
						else
						{
							$qry_sale=$qry_sale."($qry) and transfer_index IN";
							$qry_grid="($qry) and transfer_index IN";
						}
						if($date1 && $date2)
						{
							if($counter_to)
							{
								$qry_sale.="(select transfer_index from counter.counter_transfer_m where cfrom_index='$counter_sel' and cto_index='$counter_to' and transfer_date between '$db_from' and '$db_to' and app_status=3)";
								$qry_grid.="(select transfer_index from counter.counter_transfer_m where cfrom_index='$counter_sel' and cto_index='$counter_to' and transfer_date between '$db_from' and '$db_to' and app_status=3)";
							}
							else
							{
								$qry_sale.="(select transfer_index from counter.counter_transfer_m where cfrom_index='$counter_sel' and transfer_date between '$db_from' and '$db_to' and app_status=3)";
								$qry_grid.="(select transfer_index from counter.counter_transfer_m where cfrom_index='$counter_sel' and transfer_date between '$db_from' and '$db_to' and app_status=3)";
							}
						
						}
						else
						{
							$qry_sale.="(select transfer_index from counter.counter_transfer_m where transfer_date='$db_from' and app_status=3)";
							$qry_grid.="(select transfer_index from counter.counter_transfer_m where transfer_date='$db_from' and app_status=3)";
						}
					}
			
				
				
				//echo $qry_grid;
				$_SESSION['qry_stck_tra'] = $qry_sale;
				$_SESSION['qry_grid'] = $qry_grid;
				$sql_pro=pg_query($conn,$qry_sale);
				$numrows=pg_num_rows($sql_pro);
			}
		}
				?>
		
	  </table>
		
	</form>
</body>
</html>