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
	
	$rprt_typ=isset($_POST['rad_adstrct']) && trim($_POST['rad_adstrct'] )? $_POST['rad_adstrct'] :1;
	$search_by=isset($_POST['sel_by']) && trim($_POST['sel_by'] )? $_POST['sel_by'] :1;
	$search_type=isset($_POST['sel_typ']) && trim($_POST['sel_typ'] )? $_POST['sel_typ'] :1;
	$search_value=isset($_POST['txt_value']) && trim($_POST['txt_value'] )? $_POST['txt_value'] :'';
	$counter_sel=isset($_POST['sel_counter']) && trim($_POST['sel_counter'] )? $_POST['sel_counter'] :'';
	if(!$counter_sel)
	{
	 $counter_sel=0;
	}
	$sales_mode=isset($_POST['sel_sale_type']) && trim($_POST['sel_sale_type'] )? $_POST['sel_sale_type'] :'';
	$type_value=isset($_POST['txt_type_value']) && trim($_POST['txt_type_value'] )? $_POST['txt_type_value'] :'';
	$comp_value=isset($_POST['txt_comp_value']) && trim($_POST['txt_comp_value'] )? $_POST['txt_comp_value'] :'';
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
	}
	
	if($search_by)
	$_SESSION['search_by']=$search_by;
	if($title_cnd)
	$_SESSION['title_cnd']=$title_cnd;
	if($search_value)
	$_SESSION['search_value1']=$search_value;
	$_SESSION['rprt_typ']=$rprt_typ;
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
			window.parent.location.href='item_sales.php';
		}
		function go_pdf(date1,date2,rprt,serch_val,conutr)
		{
			
			window.open ('sales_item_pdf.php?datep1='+date1+'&datep2='+date2+'&rprt='+rprt+'&serch_val='+serch_val+'&countr='+conutr);
		}
		function go_excel(date1,date2,rprt,serch_val,conutr)
		{
			
			window.open ('sales_item_excel.php?datep1='+date1+'&datep2='+date2+'&rprt='+rprt+'&serch_val='+serch_val+'&countr='+conutr);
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
		document.getElementById("txt_type_value").value=split_value[1];
		document.getElementById("txt_comp_value").value=split_value[2];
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
	<input type="hidden" name="exp_trans_index" id="exp_trans_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>ITEM WISE SALES REPORT </b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Search</legend></td>
		 		 <td></td>
		  	</tr>
		<tr>
			<td width="18%" align="left"></td>
			<td align="left" class="tdtr"><input type="radio" name="rad_adstrct" id="rad_adstrct" value="1" <?php if($rprt_typ==1 || !$rprt_typ) { ?> checked <?php }?>>Abstract Report</td>
			<td></td>
			<td class="tdtr"><input type="radio" name="rad_adstrct" id="rad_adstrct" value="2" <?php if($rprt_typ==2) { ?> checked <?php }?>>Detialed Report</td>
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Counter Id </td>
			<td width="1%">:</td>
			<td width="27%"><select name="sel_counter" id="sel_counter">
			<option value="0">-Select-</option>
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
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Sales Mode</td>
			<td width="1%">:</td>
			<td width="27%">
			<select name="sel_sale_type" id="sel_sale_type" onChange="">
			<?php
			if($sales_mode==0)
			{
			?>
			<option value="0" selected>Both</option>
			<option value="1">Normal sale</option>
			<option value="2">Local purchase</option>
			<?php
			}
			else
			if($sales_mode==1)
			{
			?>
			<option value="0" >Both</option>
			<option value="1" selected>Normal sale</option>
			<option value="2">Local purchase</option>
			<?php
			}
			else
			if($sales_mode==2)
			{
			?>
			<option value="0" >Both</option>
			<option value="1" >Normal sale</option>
			<option value="2" selected>Local purchase</option>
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
			<td><input type="text" name="txt_value" id="txt_value" value="<?php if($search_value) echo $search_value; ?>" class="txtboxlarge1" onKeyPress="type_autocomplete();" onChange="split_product(this.value);"><br>
			<input type="hidden" name="txt_type_value" id="txt_type_value" value="<?php if($type_value) echo $type_value; ?>" class="txtboxlarge1">
			<input type="hidden" name="txt_comp_value" id="txt_comp_value" value="<?php if($comp_value) echo $comp_value; ?>" class="txtboxlarge1">
           
           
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
  <td class="labels"><fieldset class="fieldsetnew">
	<table width="100%">
		<tr>
			
			<td colspan="2" ><legend>Sales Details</legend></td>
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
			onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>',<?php echo $rprt_typ ?>,'<?php echo $search_value ?>',<?php echo $counter_sel ?>);">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>',<?php echo $rprt_typ ?>,'<?php echo $search_value ?>',<?php echo $counter_sel ?>);">&nbsp;&nbsp;</td>
		</tr>
		<?php
		}
		?>
		<tr>
		<td colspan="3">
			<table width="99%">
			
				
			<tr bgcolor="#CC9999">
				<th width="10%" align="center" class="tdtr1tab">Sl No</th>
				<th width="20%" align="center" class="tdtr1tab">Product Name</th>
				<th width="10%" align="center" class="tdtr1tab">Type</th>
				<th width="10%" align="center" class="tdtr1tab">Company Id</th>
				
				<?php
				if($rprt_typ==1)
				{
				?>
				<th width="10%" align="center" class="tdtr1tab">Sales Count</th>
				<?php
				}
				else
				{
				?>
				<th width="10%" align="center" class="tdtr1tab">Batch Id</th>
				<th width="10%" align="center" class="tdtr1tab">Bill No</th>
				<th width="10%" align="center" class="tdtr1tab">Bill Date</th>
				<th width="10%" align="center" class="tdtr1tab">Sales Quantity</th>
				<?php
				}
				?>
				<th width="10%" align="center" class="tdtr1tab">Amount</th>
				
			</tr>
			</table>
			<?php
				if(isset($_POST['butn_show']))
				{
				?>
			<div id="disp" style="overflow-y:scroll; height:300; width:100%; background-color:#ffffff">
			<table width="100%">
			<?php
			if($rprt_typ==1)
			{
				$qry_sale="select count(product_index) as tota,product_index,sum(amount) as amount from counter.sales_d where product_index IN";
				
					$qry="select product_index from parameter.product_m where product_index is not null";
					if($search_by==1)
					{
						if($search_type && $search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and product_id like '$strup%' or product_id like '$strlw%' or product_id like '$strfir%'";
							/*else
							if($search_type==2)
							$qry .=" and product_id like '%$strup%' or product_id like '%$strlw%' or product_id like '%$strfir%'";*/
						}
					}
					else
					if($search_by==2)
					{
						if($search_type && $search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							if(!$type_value)
							$qry .=" and description like '$strup%' or description like '$strlw%' or description like '$strfir%'  and comp_id='$comp_value'";
							else
							$qry .=" and description like '$strup%' or description like '$strlw%' or description like '$strfir%' and ptype='$type_value' and comp_id='$comp_value'";
							/*else
							if($search_type==2)
							$qry .=" and description like '%$strup%' or description like '%$strlw%' or description like '%$strfir%'";*/
						}
					}
					else
					if($search_by==3)
					{
						if($search_type && $search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%'";
							/*else
							if($search_type==2)
							$qry .=" and ptype like '%$strup%' or ptype like '%$strlw%' or ptype like '%$strfir%'";8/
						}
					}
					else
					if($search_by==4)
					{
						if($search_type && $search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and chemical_name like '$strup%' or chemical_name like '$strlw%' or chemical_name like '$strfir%'";
							/*else
							if($search_type==2)
							$qry .=" and chemical_name like '%$strup%' or chemical_name like '%$strlw%' or chemical_name like '%$strfir%'";*/
						}
					}
					else
					if($search_by==5)
					{
						if($search_type && $search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%'";
							/*else
							if($search_type==2)
							$qry .=" and comp_id like '%$strup%' or comp_id like '%$strlw%' or comp_id like '%$strfir%'";*/
						}
					}
					if($date1)
					{
						//if($counter_indx)
						//$qry_sale=$qry_sale."($qry) and counter_index='$counter_indx' and bill_index IN";
						//else
						if($counter_sel)
						{
						 $qry_sale=$qry_sale."($qry) and counter_index='$counter_sel' and bill_index IN";
						}
						else
						{
						 $qry_sale=$qry_sale."($qry) and bill_index IN";
						}
						
						//$qry_sale=$qry_sale."($qry) and counter_index='$counter_sel' and bill_index IN";
						if($date1 && $date2)
						if($sales_mode==1)
						$qry_sale.="(select bill_index from counter.sales_m where bill_date between '$db_from' and '$db_to' and scheme_type is null and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)) group by product_index";
						else if($sales_mode==2)
						$qry_sale.="(select bill_index from counter.sales_m where bill_date between '$db_from' and '$db_to' and scheme_type is not null and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)) group by product_index";
						else
						$qry_sale.="(select bill_index from counter.sales_m where bill_date between '$db_from' and '$db_to' and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)) group by product_index";
						//else
						//if($date1)
						//$qry_sale.="(select bill_index from counter.sales_m where bill_date='$db_from') group by product_index";
					}
			}
			else
			if($rprt_typ==2)
			{
				$qry_sale="select product_index,batch_id,amount,quantity,billno from counter.sales_d where product_index IN";
				
					$qry="select product_index from parameter.product_m where product_index is not null";
					if($search_by==1)
					{
						if($search_type && $search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and product_id like '$strup%' or product_id like '$strlw%' or product_id like '$strfir%'";
							/*else
							if($search_type==2)
							$qry .=" and product_id like '%$strup%' or product_id like '%$strlw%' or product_id like '%$strfir%'";*/
						}
					}
					else
					if($search_by==2)
					{
						if($search_type && $search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							if(!$type_value)
							$qry .=" and description like '$strup%' or description like '$strlw%' or description like '$strfir%' and comp_id='$comp_value'";
							else
							$qry .=" and description like '$strup%' or description like '$strlw%' or description like '$strfir%' and ptype='$type_value' and comp_id='$comp_value'";
							/*else
							if($search_type==2)
							$qry .=" and description like '%$strup%' or description like '%$strlw%' or description like '%$strfir%'";*/
						}
					}
					else
					if($search_by==3)
					{
						if($search_type && $search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%'";
							/*else
							if($search_type==2)
							$qry .=" and ptype like '%$strup%' or ptype like '%$strlw%' or ptype like '%$strfir%'";*/
						}
					}
					else
					if($search_by==4)
					{
						if($search_type && $search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and chemical_name like '$strup%' or chemical_name like '$strlw%' or chemical_name like '$strfir%'";
							/*else
							if($search_type==2)
							$qry .=" and chemical_name like '%$strup%' or chemical_name like '%$strlw%' or chemical_name like '%$strfir%'";*/
						}
					}
					else
					if($search_by==5)
					{
						if($search_type && $search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%'";
							/*else
							if($search_type==2)
							$qry .=" and comp_id like '%$strup%' or comp_id like '%$strlw%' or comp_id like '%$strfir%'";*/
						}
					}
					if($date1)
					{
						//if($counter_indx)
						//{
						//if($sales_mode==2)
						//$qry_sale=$qry_sale."($qry) and counter_index='$counter_sel' and scheme_type is not null and bill_index IN";
						//if($sales_mode==1)
						//$qry_sale=$qry_sale."($qry) and counter_index='$counter_sel' scheme_type is null and bill_index IN";
						//else
						//$qry_sale=$qry_sale."($qry) and counter_index='$counter_sel' and bill_index IN";
						//}
						
						//else
						if($counter_sel)
						{
						 $qry_sale=$qry_sale."($qry) and counter_index='$counter_sel' and bill_index IN";
						}
						else
						{
						 $qry_sale=$qry_sale."($qry) and bill_index IN";
						}
						
						//$qry_sale=$qry_sale."($qry) and counter_index='$counter_sel' and bill_index IN";
						if($date1 && $date2)
						{
						if($sales_mode==1)
						$qry_sale.="(select bill_index from counter.sales_m where bill_date between '$db_from' and '$db_to' and scheme_type is null and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0))";
						else if($sales_mode==2)
						$qry_sale.="(select bill_index from counter.sales_m where bill_date between '$db_from' and '$db_to' and scheme_type is not null and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0))";
						
						else
						$qry_sale.="(select bill_index from counter.sales_m where bill_date between '$db_from' and '$db_to' and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0))";
						}
						else
						$qry_sale.="(select bill_index from counter.sales_m where bill_date='$db_from')";
					}
			}
				
				
				//echo $qry_sale;
				$_SESSION['qry_sale'] = $qry_sale;
				$sql_pro=pg_query($conn,$qry_sale);
				$numrows=pg_num_rows($sql_pro);
				
				$slNo=1;
				while($Rows=pg_fetch_object($sql_pro))
				{
					if($rprt_typ==1)
					$count=$Rows->tota;
					else
					$batch_id=$Rows->batch_id;
					
					$product_index=$Rows->product_index;
					$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
					$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
					$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
					$billno=$Rows->billno;
					$billdate1=getAfield($conn,"bill_date","counter.sales_m","where billno='$billno'");
					$billdate=getdisplaydate($billdate1);
					$sum_total=$sum_total+$count;
					$amount=$Rows->amount;
					$tot_amnt=$tot_amnt+$amount;
					$sales1=$Rows->quantity;
					$sales=intval($sales1);
					$sales_tot=$sales_tot+$sales;
					if($color=="#e6ffee")
						$color="#e0ebeb";
					else
						$color="#e6ffee";
				?>
				<tr bgcolor="<?php echo $color ?>">
					<td align="center" class="tdtr1" width="10%"><?php echo $slNo ?></td>
					<td align="left" class="tdtr1" width="20%"><?php echo $description ?></td>
					<td align="center" class="tdtr1" width="10%"><?php echo $ptype ?></td>
					<td align="center" class="tdtr1" width="10%"><?php echo $mfgr ?></td>
					<td align="center" class="tdtr1" width="10%"><?php if($rprt_typ==1) echo $count; else echo $batch_id; ?></td>
					<?php if($rprt_typ==2)
					{
					?>
					<td align="center" class="tdtr1" width="10%"><?php echo $billno; ?></td>
					<td align="center" class="tdtr1" width="10%"><?php echo $billdate; ?></td>
					<td align="center" class="tdtr1" width="10%"><?php echo $sales; ?></td>
					
					<?php } ?>
				<td align="center" class="tdtr1" width="10%"><?php echo $amount ?></td>
				</tr>
				<?php
				$slNo++;
				}
				if($numrows>0)
				{
					if($rprt_typ==1)
					{
					?>
					<tr bgcolor="#CC9999">
					<td align="center" colspan="4">Total</td>
					<td align="center" class="tdtr1"><?php echo $sum_total ?></td>
					<td align="center" class="tdtr1"><?php echo $tot_amnt ?></td>
					</tr>
					<?php
					}
					if($rprt_typ==2)
					{
					?>
					<tr bgcolor="#CC9999">
					<td align="center" colspan="7">Total</td>
					<td align="center" class="tdtr1"><?php echo $sales_tot ?></td>
					<td align="center" class="tdtr1"><?php echo $tot_amnt ?></td>
					</tr>
					<?php
					}
				}
				else
				{
				?>
				<tr bgcolor="#CC9999">
					<td align="center" colspan="6">No Records Found</td>
					
					</tr>
				<?php
				}
			}
			?>
			</table>
			</div>
		</td>
		</tr>
		</table>
     </fieldset></td>
    <td colspan="2"></td>
  	</tr>
		
	  </table>
		
	</form>
</body>
</html>