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
	
	$date1=isset($_POST['dated_from']) && trim($_POST['dated_from'] )? $_POST['dated_from'] :'';
	if($date1)
		$db_from=getdbdate($date1);
	$date2=isset($_POST['dated_to']) && trim($_POST['dated_to'] )? $_POST['dated_to'] :'';
	if($date2)
		$db_to=getdbdate($date2);
	$counter_sel=isset($_POST['sel_counter']) && trim($_POST['sel_counter'] )? $_POST['sel_counter'] :'';
	$shift_sel=isset($_POST['sel_shift']) && trim($_POST['sel_shift'] )? $_POST['sel_shift'] :''; 
	$cost=isset($_POST['txt_cost']) && trim($_POST['txt_cost'] )? $_POST['txt_cost'] :'';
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
	<script type="text/javascript">
		function fullvalid()
		{
			var date1s=document.getElementById("dated_from").value;
			var date2s=document.getElementById("dated_to").value;
			var date_fla=0;
			/*if(document.getElementById("sel_counter").value==0)
			{
				alert("Please Select Counter");
				document.getElementById("sel_counter").focus();
				return false;
			}
			else*/
			if(!document.getElementById("dated_from").value)
			{
				alert("Please Select The Date");
				document.getElementById("dated_from").focus();
				return false;
			}
			else
			if(!document.getElementById("dated_to").value)
			{
				alert("Please Select The Date");
				document.getElementById("dated_to").focus();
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
			window.parent.location.href='nearing_exp_counter.php';
		}
		function go_pdf(date1,date2,counter)
		{
			
			window.open ('nearing_exp_counter_pdf.php?datep1='+date1+'&datep2='+date2+'&counter='+counter);
		}
		function go_excel(date1,date2,counter)
		{
			
			window.open ('nearing_exp_counter_excel.php?datep1='+date1+'&datep2='+date2+'&counter='+counter);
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
			<td colspan="3" align="center"><b>NEARING EXPIRY AT COUNTER</b></td>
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
			<td width="19%" align="left">Counter Id </td>
			<td width="1%">:</td>
			<td width="27%"><select name="sel_counter" id="sel_counter" onChange="return ajaxpagemcpms('Load_shift');">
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
			<td width="19%" align="left">Company Rate Greater Than </td>
			<td width="1%">:</td>
			<td width="27%"><input type="text" name="txt_cost" id="txt_cost" value="" onKeypress="return numeric(event);" >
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
			
			<td colspan="2" ><legend>Details</legend></td>
			 <td width="10%"></td>
		</tr>
		<?php
		if($date1)
		{
		?>
		<tr>
			<td width="71%"></td>
			<td width="19%"></td>
			<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
			onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>',<?php echo $counter_sel ?>);">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>',<?php echo $counter_sel ?>);">&nbsp;&nbsp;</td>
		</tr>
		</table>
		
		
		<table id="neraing_exp_counter_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		
		<th width="18%" align="left">Product name</th>
		<th width="20%" align="left">Type</th>
		<th width="15%" align="left">Batch</th>
		<th width="15%" align="left">Expiry</th>
		<th width="15%" align="left">Company</th>
		<th width="15%" align="left">Quantity</th>
		<th width="15%" align="left">C.Rate</th>
		<th width="1%" align="left"></th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		
		<th width="18%" align="left">Product name</th>
		<th width="20%" align="left">Type</th>
		<th width="15%" align="left">Batch</th>
		<th width="15%" align="left">Expiry</th>
		<th width="15%" align="left">Company</th>
		<th width="15%" align="left">Quantity</th>
		<th width="15%" align="left">C.Rate</th>
		<th width="1%" align="left"></th>
	</tr>
	</tfoot>
	</table>
	
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#neraing_exp_counter_grid').DataTable({
					 "order": [ 3, 'asc' ],
					
					"processing": true,
					"serverSide": true,
					"columnDefs": [{ "orderable": false, "searchable": false, "targets": 7 }],
					"sAjaxSource": "nearing_exp_counter_grid.php"
				});
				
		  		$('#neraing_exp_counter_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#neraing_exp_counter_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
			<?php
			if($counter_index)
			$counter_index=$counter_index;
			else
			$counter_index=$counter_sel;
			if($date1 && $date2)
			{
				if($counter_indx)
				{
					if($cost)
					{
						$qry="select * from  godown.stock_godown_m where expiry_date between '$db_from' and '$db_to' and cr > $cost and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where counter_index=$counter_indx and (counter_quantity-sales_quantity)>0) order by expiry_date asc";
						$table_qry=pg_query($conn,"select * from  godown.stock_godown_m where expiry_date between '$db_from' and '$db_to' and cr > $cost and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where counter_index=$counter_indx and (counter_quantity-sales_quantity)>0) order by expiry_date asc");
						$qry_grid=" and expiry_date between '$db_from' and '$db_to' and cr > $cost and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where counter_index=$counter_indx and (counter_quantity-sales_quantity)>0)";
					}
					else
					{
						$qry="select * from  godown.stock_godown_m where expiry_date between '$db_from' and '$db_to' and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where counter_index=$counter_indx and (counter_quantity-sales_quantity)>0) order by expiry_date asc";
						$table_qry=pg_query($conn,"select * from  godown.stock_godown_m where expiry_date between '$db_from' and '$db_to' $cost and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where counter_index=$counter_indx and (counter_quantity-sales_quantity)>0)order by expiry_date asc");
						$qry_grid=" and expiry_date between '$db_from' and '$db_to' and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where counter_index=$counter_indx and (counter_quantity-sales_quantity)>0)";
					}
				}
				else
				{
					if($counter_sel==0)
					{
						$c_str='';
					}
					else
					{
						$c_str=' counter_index='.$counter_sel.' and ';
					}
					//echo "hiiiii=".$counter_sel;
					if($cost)
					{
					$qry="select * from  godown.stock_godown_m where expiry_date between '$db_from' and '$db_to' and cr > $cost and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where $c_str (counter_quantity-sales_quantity)>0) order by expiry_date asc";
					$table_qry=pg_query($conn,"select * from  godown.stock_godown_m where expiry_date between '$db_from' and '$db_to' and cr > $cost and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where $c_str (counter_quantity-sales_quantity)>0) order by expiry_date asc");
					$qry_grid=" and expiry_date between '$db_from' and '$db_to' and cr > $cost and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where $c_str (counter_quantity-sales_quantity)>0)";
					}
					else
					{
					$qry="select * from  godown.stock_godown_m where expiry_date between '$db_from' and '$db_to' and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where $c_str (counter_quantity-sales_quantity)>0) order by expiry_date asc";
					$table_qry=pg_query($conn,"select * from  godown.stock_godown_m where expiry_date between '$db_from' and '$db_to' $cost and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where $c_str (counter_quantity-sales_quantity)>0) order by expiry_date asc");
					$qry_grid=" and expiry_date between '$db_from' and '$db_to' and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where $c_str (counter_quantity-sales_quantity)>0)";
					}
				}
			}
			//echo $qry;
			$_SESSION['table_qry_exp_counter'] = $qry;
			$_SESSION['qry_grid']=$qry_grid;
			$_SESSION['counter_sel'] = $counter_sel;
			$_SESSION['counter_index']=$counter_index;
			$numrows=pg_num_rows($table_qry);
			}
				?>
		
	</form>
</body>
</html>