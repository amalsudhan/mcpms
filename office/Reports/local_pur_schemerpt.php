<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	//include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
//	include("../Godown/mcpmsajaxforval.js");
	//include("../Godown/mcpmscost.js");
	//include("../Counter/salesajax.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	//echo $CurUsId;

	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		echo $counter_indx=$_SESSION['counter_id'];
	}
	//else
	//echo $counter_indx=8;
	//if($counter_indx)
	//$counter_indx=$counter_indx;
	//else
	//$counter_indx=8;
	//$counter_indx=8;
	if($counter_indx)
	$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");

	$date1=isset($_POST['dated_from']) && trim($_POST['dated_from'] )? $_POST['dated_from'] :'';
	if($date1)
		$db_from=getdbdate($date1);
	$date2=isset($_POST['dated_to']) && trim($_POST['dated_to'] )? $_POST['dated_to'] :'';
	if($date2)
		$db_to=getdbdate($date2);
	 //$schemeid=isset($_POST['sel_counter']) && trim($_POST['sel_counter'] )? $_POST['sel_counter'] :'';
	 	echo $sel_counter=isset($_POST['sel_counter']) && trim($_POST['sel_counter'] )? $_POST['sel_counter'] :'0';
	    echo $schemeid=isset($_POST['sel_scheme']) && trim($_POST['sel_scheme'] )? $_POST['sel_scheme'] :'0';
		echo $selmode=isset($_POST['sel_mode']) && trim($_POST['sel_mode'] )? $_POST['sel_mode'] :'0';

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
			var date_fla=0;
			if(document.getElementById("sel_scheme").value==0)
			{
				alert("Please Select a Scheme");
				document.getElementById("sel_scheme").focus();
				return false;
			}
			else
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
			window.parent.location.href='local_pur_schemerpt.php';
		}
		function go_pdf(date1,date2,schemeid,selmode,sel_counter)
		{

			window.open ('local_purchase_scheme_pdf.php?datep1='+date1+'&datep2='+date2+'&schemeid='+schemeid+'&selmode='+selmode+'&sel_counter='+sel_counter);
		}
		function go_excel(date1,date2,schemeid,selmode)
		{
			//alert(counter)
			window.open ('local_purchase_scheme_excel.php?datep1='+date1+'&datep2='+date2+'&schemeid='+schemeid+'&selmode='+selmode+'&sel_counter='+sel_counter);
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
			<td colspan="3" align="center"><b>LOCAL PURCHASE SHEME WISE REPORT </b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>

		  		<td colspan="5" ><legend>Ledger</legend></td>
		 		 <td></td>
		  	</tr>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Scheme</td>
			<td width="1%">:</td>
			<td width="28%"><select name="sel_scheme" id="sel_scheme">
			<option value=0>select</option>
			<?php
			LoadCombo($conn,"parameter.lp_customer_m","customer_index","cname",$schemeid,"","where customer_index is not null");

			?>
			</select></td>
			<td width="10%"></td>
			<td width="39%"></td>
		</tr>

		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Counter</td>
			<td width="1%">:</td>
			<td width="28%"><select name="sel_counter" id="sel_counter" onChange="">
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
			<?php  LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$sel_counter,"where status='C' order by counter_id asc"); ?>
			<?php
			}
			?>
			</select></td>
			<td width="10%"></td>
			<td width="39%"></td>
		</tr>

		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Status</td>
			<td width="1%">:</td>
			<td width="28%"><select name="sel_mode" id="sel_mode">
			<option value=0>Select</option>
			<!--<option value=1>Not Paid</option>
			<option value=2>By Cheque</option>
			<option value=3>By Cash</option>-->
			  <option value="1" <?php if($selmode==1) print("selected"); ?>>Not Paid</option>
              <option value="2" <?php if($selmode==2) print("selected"); ?>>By Cheque</option>
              <option value="3" <?php if($selmode==3) print("selected"); ?>>By Cash</option>
			</select></td>
			<td width="10%"></td>
			<td width="39%"></td>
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
			<td width="39%"></td>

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
			<td width="39%"></td>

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
		if($date1)
		{
		?>
		<tr>
			<td width="71%"></td>
			<td width="19%"></td>
			<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
			onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>',<?php echo $schemeid ?>,'<?php echo $selmode ?>','<?php echo $sel_counter ?>');">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>',<?php echo $schemeid ?>,<?php echo $sel_counter ?>);">&nbsp;&nbsp;</td>
		</tr>
		</table>


		<table id="sales_ledger_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >

		<th width="18%" align="left">Bill No</th>
		<th width="20%" align="left">Date</th>
		<th width="15%" align="left">Card Number</th>
		<th width="15%" align="left">Patient</th>
		<th width="15%" align="left">Payment status</th>
		<th width="15%" align="left">Amount</th>

	</tr>
	 </thead>
	 <tfoot>
	  <tr >

		<th width="18%" align="left">Bill No</th>
		<th width="20%" align="left">Date</th>
		<th width="15%" align="left">Card Number</th>
		<th width="15%" align="left">Patient</th>
		<th width="15%" align="left">Payment status</th>
		<th width="15%" align="left">Amount</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#sales_ledger_grid').DataTable({
					 "order": [ 1, 'desc' ],

					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": true, "targets": 5 }],
					"sAjaxSource": "local_purchaserpt_scheme_grid.php"
				});

		  		$('#sales_ledger_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#sales_ledger_grid tbody,tfoot').css(
				{

				'font-size':'small'
				}

				);

		});
	</script>

			<?php
			if($date1 && $date2)
			{
				if($selmode!=0 && $sel_counter!=0)
				{
				$qry="select * from counter.sales_m where bill_date between '$db_from' and '$db_to' and scheme_index=$schemeid  and paystatus=$selmode and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 and 


counter_index=$sel_counter order by bill_index";
				$table_qry=pg_query($conn,"select * from counter.sales_m where bill_date between '$db_from' and '$db_to' and scheme_index=$schemeid and paystatus=$selmode and (hold_status!=1 or hold_status is null ) and 


cancel_flag!=3 and counter_index=$sel_counter order by bill_index");
				$qry_grid=" and bill_date between '$db_from' and '$db_to' and scheme_index=$schemeid and paystatus=$selmode and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 and counter_index=$sel_counter ";
				}
				if($selmode==0 && $sel_counter==0)
				{
				$qry="select * from counter.sales_m where bill_date between '$db_from' and '$db_to' and scheme_index=$schemeid  and (hold_status!=1 or hold_status is null ) and cancel_flag!=3  order by bill_index";
				$table_qry=pg_query($conn,"select * from counter.sales_m where bill_date between '$db_from' and '$db_to' and scheme_index=$schemeid and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 order by bill_index");
				$qry_grid=" and bill_date between '$db_from' and '$db_to' and scheme_index=$schemeid and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 ";
				}
				if($selmode!=0 && $sel_counter==0)
				{
				$qry="select * from counter.sales_m where bill_date between '$db_from' and '$db_to' and scheme_index=$schemeid  and paystatus=$selmode and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 order by bill_index";
				$table_qry=pg_query($conn,"select * from counter.sales_m where bill_date between '$db_from' and '$db_to' and scheme_index=$schemeid and paystatus=$selmode and (hold_status!=1 or hold_status is null ) and 


cancel_flag!=3 order by bill_index");
				$qry_grid=" and bill_date between '$db_from' and '$db_to' and scheme_index=$schemeid and paystatus=$selmode and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 ";
				}
				if($selmode==0 && $sel_counter!=0)
				{
				$qry="select * from counter.sales_m where bill_date between '$db_from' and '$db_to' and scheme_index=$schemeid  and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 and counter_index=$sel_counter order by 


bill_index";
				$table_qry=pg_query($conn,"select * from counter.sales_m where bill_date between '$db_from' and '$db_to' and scheme_index=$schemeid and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 and 


counter_index=$sel_counter order by bill_index");
				$qry_grid=" and bill_date between '$db_from' and '$db_to' and scheme_index=$schemeid and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 and counter_index=$sel_counter ";
				}


			}
			else if($date1)
			{
				if($selmode!=0 && $sel_counter!=0)
				{
				$qry="select * from counter.sales_m where bill_date='$db_from' and scheme_index=$schemeid  and paystatus=$selmode and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 and counter_index=$sel_counter order 


by bill_index";
				$table_qry=pg_query($conn,"select * from counter.sales_m where bill_date='$db_from' and scheme_index=$schemeid and paystatus=$selmode and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 and 


counter_index=$sel_counter order by bill_index");
				$qry_grid=" and bill_date='$db_from' and scheme_index=$schemeid and paystatus=$selmode and (hold_status!=1 or hold_status is null )  and cancel_flag!=3 and counter_index=$sel_counter ";
				}
				if($selmode==0 && $sel_counter==0)
				{
				$qry="select * from counter.sales_m where bill_date='$db_from' and scheme_index=$schemeid  and (hold_status!=1 or hold_status is null ) and cancel_flag!=3  order by bill_index";
				$table_qry=pg_query($conn,"select * from counter.sales_m where bill_date='$db_from' and scheme_index=$schemeid and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 order by bill_index");
				$qry_grid=" and bill_date='$db_from' and scheme_index=$schemeid and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 ";
				}
				if($selmode!=0 && $sel_counter==0)
				{
				$qry="select * from counter.sales_m where bill_date='$db_from' and scheme_index=$schemeid  and paystatus=$selmode and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 order by bill_index";
				$table_qry=pg_query($conn,"select * from counter.sales_m where bill_date='$db_from' and scheme_index=$schemeid and paystatus=$selmode and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 order by 


bill_index");
				$qry_grid=" and bill_date='$db_from' and scheme_index=$schemeid and paystatus=$selmode and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 ";
				}
				if($selmode==0 && $sel_counter!=0)
				{
				$qry="select * from counter.sales_m where bill_date='$db_from' and scheme_index=$schemeid  and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 and counter_index=$sel_counter order by bill_index";
				$table_qry=pg_query($conn,"select * from counter.sales_m where bill_date='$db_from' and scheme_index=$schemeid and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 and counter_index=$sel_counter order by 


bill_index");
				$qry_grid=" and bill_date='$db_from' and scheme_index=$schemeid and (hold_status!=1 or hold_status is null ) and cancel_flag!=3 and counter_index=$sel_counter ";
				}

			}
			
			//echo $qry;
			//echo "<br>".$qry_grid;
			//echo "<br>".$table_qry;
			$_SESSION['table_qry'] = $qry;
			$_SESSION['qry_grid']=$qry_grid;
			$numrows=pg_num_rows($table_qry);
			}
				?>

	</form>
</body>
</html>
