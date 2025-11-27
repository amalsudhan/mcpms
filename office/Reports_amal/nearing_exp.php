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
	
	$date1=isset($_POST['dated_from']) && trim($_POST['dated_from'] )? $_POST['dated_from'] :'';
	if($date1)
		$db_from=getdbdate($date1);
	$date2=isset($_POST['dated_to']) && trim($_POST['dated_to'] )? $_POST['dated_to'] :'';
	if($date2)
		$db_to=getdbdate($date2);
	  $distributor=isset($_POST['txt_distributor']) && htmlentities(pg_escape_string( trim($_POST['txt_distributor'])))? 
	     $_POST['txt_distributor'] :'';
	   $distributor=trim($distributor);
	
	$dist_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_id='$distributor'");
	$counter_sel=isset($_POST['sel_counter']) && trim($_POST['sel_counter'] )? $_POST['sel_counter'] :'';
	
	
	if(isset($_POST['butn_show']))
	{
			if($dist_name)
			$title="Nearing Expiry At Godown :".$dist_name;
			else
			$title="Nearing Expiry At Godown ";
		
		if($date1 && $date2)
		{
			$title .=",Date Between ".$date1." And ".$date2;
		}
		else
		{
			$title .=" And Date :-".$date1;
		}
		if($search_by)
		$_SESSION['search_by']=$search_by;
		if($title)
		$_SESSION['title_exp']=$title;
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
	function supautocomplete()
	{
	$(function() {
		//alert('IN..........')
		$( "#txt_distributor" ).autocomplete({
		source: 'searchsupl_man.php',
		minLength: 1
		});
		
	});
	}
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
	 function split_company(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_distributor").value=split_value[0];
		}
	</script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script>
		function fullvalid()
		{
			var date1s=document.getElementById("dated_from").value;
			var date2s=document.getElementById("dated_to").value;
			if(document.getElementById("sel_categry").value==0)
			{
				alert("Please Select The Type");
				document.getElementById("sel_categry").focus();
				return false;
			}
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
			window.parent.location.href='nearing_exp.php';
		}
		function go_pdf(date1,date2)
		{
			
			window.open ('nearing_exp_pdf.php?datep1='+date1+'&datep2='+date2);
		}
		function go_excel(date1,date2)
		{
			
			window.open ('nearing_exp_excel.php?datep1='+date1+'&datep2='+date2);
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
			<td colspan="3" align="center"><b>NEARING EXPIRY REPORT </b></td>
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
			<td><input type="text" name="dated_to" id="dated_to" value="<?php if($date2) echo $date2; else  echo $curnt_date;?>" class="textboxsmall1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10" >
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
			     <td align="left">Distributor</td>
			     <td>:</td>
			     <td><input type="text" name="txt_distributor" id="txt_distributor" onKeyPress="supautocomplete();"
                    value="<?php if($distributor) echo $distributor; ?>" class="txtboxlarge1" onChange="split_company(this.value);">
                 </td>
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
			
			<td colspan="2" ><legend>Nearing Expiry Details</legend></td>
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
			onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>');">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " 
			onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>');">&nbsp;&nbsp;</td>
		</tr>
		</table>
		<table width="93%" align="center">
		<tr>
		<td>
		<table id="nearing_exp" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		
		<th width="20%" align="left">Product Name</th>
		<th width="18%" align="left">Expiry Date</th>
		<th width="18%" align="left">Invoice Number</th>
		<th width="18%" align="left">Invoice Date</th>
		<th width="20%" align="left">Quantity</th>
		<th width="1%" align="right"></th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		
		<th width="20%" align="left">Product Name</th>
		<th width="18%" align="left">Expiry Date</th>
		<th width="18%" align="left">Invoice Number</th>
		<th width="18%" align="left">Invoice Date</th>
		<th width="20%" align="left">Quantity</th>
		<th width="1%" align="right"></th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#nearing_exp').DataTable({
					 "order": [1, 'asc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 5 }],
					"sAjaxSource": "nearing_exp_grid.php"
				});
				
		  		$('#nearing_exp thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#nearing_exp tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
	</td>
	</tr>
	</table>
		
			<?php
								
				$qry_sale="select * from godown.purchase_invoice_d where invoice_index is not null";
   		/*if($date1) 
		{
				if($date1 && $date2)
				{
					if($distributor)
					{
					$qry_sale.=" and expiry_date between '$db_from' and '$db_to' and invoice_index in(select invoice_index from godown.purchase_invoice_m  where supplier='$distributor')";
					$qry_grid.=" and expiry_date between '$db_from' and '$db_to'and invoice_index in(select invoice_index from godown.purchase_invoice_m where supplier='$distributor')";
					}
					else
					{
					$qry_sale.=" and expiry_date between '$db_from' and '$db_to'";
					$qry_grid.=" and expiry_date between '$db_from' and '$db_to'";
					}
				}
		}*/
		if($date1) 
		{
			if($date1 && $date2)
			{
				if($distributor)
				{
				$qry_sale.=" and expiry_date between '$db_from' and '$db_to' and invoice_index in(select invoice_index from godown.purchase_invoice_m  where supplier='$distributor') order by expiry_date asc";
				$qry_grid.=" and expiry_date between '$db_from' and '$db_to'and invoice_index in(select invoice_index from godown.purchase_invoice_m where supplier='$distributor')";// order by expiry_date desc";
				}
				else
				{
				$qry_sale.=" and expiry_date between '$db_from' and '$db_to' order by expiry_date asc";
				$qry_grid.=" and expiry_date between '$db_from' and '$db_to'";// order by expiry_date desc";
				}
			
			}
			elseif($date1)
			{
				if($distributor)
				{
				$qry_sale.=" and expiry_date='$db_from' and invoice_index in(select invoice_index from godown.purchase_invoice_m where supplier='$distributor') order by expiry_date asc";
				$qry_grid.=" and expiry_date='$db_from' and invoice_index in(select invoice_index from godown.purchase_invoice_m where supplier='$distributor')";// order by expiry_date desc";
				}
				else
				{
				$qry_sale.=" and expiry_date='$db_from' order by expiry_date asc";
				$qry_grid.=" and expiry_date='$db_from'";// order by expiry_date desc";
				}
			}
		}
		
	
	$_SESSION['qry_grid'] = $qry_grid;
	//echo $qry_sale;
	$_SESSION['nearing'] = $qry_sale;
	$sql_pro=pg_query($conn,$qry_sale);
	$numrows=pg_num_rows($sql_pro);
			}
				?>
		
	  </table>
		
	</form>
</body>
</html>