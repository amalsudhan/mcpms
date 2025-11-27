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
	
	/*$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}*/
	/*if($counter_indx)
	$counter_indx=$counter_indx;
	else
	$counter_indx=8;*/
	//$counter_indx=8;
	//if($counter_indx)
	//$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");
	
	$date1=isset($_POST['dated_from']) && trim($_POST['dated_from'] )? $_POST['dated_from'] :'';
	if($date1)
		 $db_from=getdbdate($date1);
	$date2=isset($_POST['dated_to']) && trim($_POST['dated_to'] )? $_POST['dated_to'] :'';
	if($date2)
		 $db_to=getdbdate($date2);
	 $scheme_sel=isset($_POST['sel_scheme']) && trim($_POST['sel_scheme'] )? $_POST['sel_scheme'] :'';
	 $type_sel=isset($_POST['cmb_chk_type']) && trim($_POST['cmb_chk_type'] )? $_POST['cmb_chk_type'] :''; 
	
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
	 //alert("ffffffffffffffffffffffff");
	 var date1s=document.getElementById("dated_from").value;
			var date2s=document.getElementById("dated_to").value;
			var date_fla=0;
			
			if(!document.getElementById("dated_from").value)
			{
				alert("Please Select From Date");
				document.getElementById("dated_from").focus();
				return false;
			}
			else if(!document.getElementById("dated_to").value)
			{
				alert("Please Select To Date");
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
	
	
		/*
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='shift_report.php';
		}
		function go_pdf(date1,date2,counter)
		{
			
			window.open ('shift_report_pdf.php?datep1='+date1+'&datep2='+date2+'&counter='+counter);
		}
		function go_excel(date1,date2,counter)
		{
			
			window.open ('shift_register_excel.php?datep1='+date1+'&datep2='+date2+'&counter='+counter);
		}*/
				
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
	<tr class="headerrow"><td colspan="3" align="center">Scheme Report </td>
	  </tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Scheme Report </legend></td>
		 		 <td></td>
		  	</tr>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Scheme</td>
			<td width="1%">:</td>
			<td width="27%"><select name="sel_scheme" id="sel_scheme" ><!--onChange="return ajaxpagemcpms('Load_scheme');"-->
			<?php 
			      //LoadCombo($conn,"parameter.lp_customer_m","customer_index","cname","","","where cname like '%MCH%' or cname like '%SAT%'");
			      $select_scheme="select customer_index,cname from parameter.lp_customer_m where cname like '%MCH%' or cname like '%SAT%'";
				 $res=pg_query($conn,$select_scheme);
				while($row=pg_fetch_object($res))	 
				{
				  $scheme_id=$row->customer_index;
				  $scheme_name=$row->cname;
				  print("<option value='$scheme_id'>$scheme_name</option>");
				}
			
			
			  ?>
			</select></td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Type</td>
			<td width="1%">:</td>
			<td width="28%"><select name="cmb_chk_type" id="cmb_chk_type" class="combo_small"  onChange="schemetype(this.value);">
			<option value="0">--Select Type --</option>
			<option value="pending">pending</option>
			<option value="cancelled">cancelled</option>
			<option value="Cleared">Cleared</option>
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
	<!--<table width="100%">
		<tr>
			
			<td colspan="2" ><legend>Sales Details</legend></td>
			 <td width="10%"></td>
		</tr>
		<?php
		
		?>
		<tr>
			<td width="71%"></td>
			<td width="19%"></td>
			<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
			onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>',<?php echo $counter_sel ?>);">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>',<?php echo $counter_sel ?>);">&nbsp;&nbsp;</td>
		</tr>
	  </table>
		
		
		<table id="sales_ledger_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		
		<th width="18%" align="left">Counter</th>
		<th width="20%" align="left">Date</th>
		<th width="15%" align="left">Total</th>
		
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		
		<th width="18%" align="left">Counter</th>
		<th width="20%" align="left">Date</th>
		<th width="15%" align="left">Total</th>
	</tr>
	</tfoot>
	</table>-->
	<script type="text/javascript">
		/*$(document).ready(
		function(){
				$('#sales_ledger_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": true, "targets": 2 }],
					"sAjaxSource": "shift_report_grid.php"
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
				
		});*/
	</script>
	
			<table  border="1" cellpadding="1" width="100%" class ="search_result_tbl"  style="border-collapse:collapse" align="center">
			
		<tr>
			
			<td colspan="4" align="right"><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
			onClick="go_pdf('<?php echo $scheme_sel ?>','<?php echo $type_sel ?>','<?php echo $date1 ?>','<?php echo $date2 ?>');">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " 
			onClick="go_excel('<?php echo $scheme_sel ?>','<?php echo $type_sel ?>','<?php echo $date1 ?>','<?php echo $date2 ?>');">&nbsp;&nbsp;</td>
		</tr>
			<tr>
			     <td width="164" align="left" scope="col">Date</td>
				 <td width="493" align="left" scope="col">Scheme_name</td>                   
				 <td width="237" align="left"   scope="col">Status</td>
				 <td width="217" align="left" scope="col">Amount</td>
			</tr>
			<?php
			//echo "ddddddd";
			if($scheme_sel && $type_sel )  //&& date_from && date_to
			{
			  $selqry="select scheme_id,amount,status,rdate from accounts.daily_receipt_d where scheme_id=$scheme_sel and status='$type_sel' and rdate between '$db_from' and '$db_to' order by rdate";
			   $result=pg_query($conn,$selqry);
			 
			  while($row=pg_fetch_object($result))
				{
				     $scheme_id=$row->scheme_id;
					 $amount=$row->amount;
					 $status=$row->status;
					 $date=$row->rdate;
					 
					 $sel_scheme_name="select cname from parameter.lp_customer_m where customer_index=$scheme_id";
			         $schemeresult=pg_query($conn,$sel_scheme_name);
			         $row=pg_fetch_object($schemeresult);
					 $scheme_name=$row->cname;
					 
					 $total=$total+$amount;
					 
					 ?>
					 <tr>
					     <td width="164" align="left" scope="col"><?php echo getdisplaydate($date);?></td>   
						 <td width="493" align="left" scope="col"><?php echo $scheme_name;?></td>                   
						 <td width="237" align="left" scope="col"><?php echo $status; ?></td>
						 <td width="217" align="left" scope="col"><?php echo $amount ?></td>
			        </tr>
				<?php 
			  }
			}?>
			<!--</table>-->
			
			
			
			
			<?php
			if($scheme_sel  && !($type_sel))    //&& $date_from && $date_to
			{
			  $selqry="select scheme_id,amount,status,rdate from accounts.daily_receipt_d where scheme_id=$scheme_sel and rdate between '$db_from' and '$db_to' order by rdate";
			   $result=pg_query($conn,$selqry);
			 
			  while($row=pg_fetch_object($result))
				{
				     $scheme_id=$row->scheme_id;
					 $amount=$row->amount;
					 $status=$row->status;
					 $date=$row->rdate;
					 
					 $sel_scheme_name="select cname from parameter.lp_customer_m where customer_index=$scheme_id";
			         $schemeresult=pg_query($conn,$sel_scheme_name);
			         $row=pg_fetch_object($schemeresult);
					 $scheme_name=$row->cname;
					 
					 $total=$total+$amount;
					 
					 ?>
					 <tr>
					     <td width="164" align="left" scope="col"><?php echo getdisplaydate($date);?></td>   
						 <td width="493" align="left" scope="col"><?php echo $scheme_name;?></td>                   
						 <td width="237" align="left" scope="col"><?php echo $status; ?></td>
						 <td width="217" align="left" scope="col"><?php echo $amount ?></td>

			        </tr>
				<?php 
			  }
			}?>
			
			
			<tr>
				<td width="100" align="right" scope="col" height="18" colspan="4"></td>
			</tr>
			
			<tr>
			 <td align="Right" scope="col" colspan="3"><?php echo Total?></td>   
             <td width="217" align="left" scope="col"><?php echo $total;?></td>
		   </tr>
		</table>
		 <?php
			
			
			
			
			
				//echo $qry;
				//echo "<br>".$qry_grid;
			//$_SESSION['shift'] = $shift_sel;
			//$_SESSION['table_qry'] = $qry;
			//$_SESSION['qry_grid']=$qry_grid;
			//$numrows=pg_num_rows($table_qry);
				?>
				
		<script>
		function go_pdf(scheme_sel,type_sel,date1,date2)
		{
			//alert("haii");
			window.open ('scheme_report_pdf.php?date1='+date1+'&date2='+date2+'&scheme_sel='+scheme_sel+'&type_sel='+type_sel);//
		}
		function go_excel(scheme_sel,type_sel,date1,date2)
		{
			//alert("haii");
			window.open ('scheme_report_excell.php?date1='+date1+'&date2='+date2+'&scheme_sel='+scheme_sel+'&type_sel='+type_sel);
		}
		</script>
		
	</form>
</body>
</html>