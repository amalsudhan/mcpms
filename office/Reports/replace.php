<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	$conn=dbconnect();
	//$curnt_date=date('d/m/Y');
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	//echo $CurUsId;
/***************************************************************************************************************/	
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	
	//$counter_indx=8;
	if($counter_indx)
	$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");
/**************************************************************************************************************/	
  
	   $date1=isset($_POST['dated_from']) && htmlentities(pg_escape_string(trim($_POST['dated_from'])))? $_POST['dated_from'] :'';
	   if($date1)$db_from=getdbdate($date1);
	   $date2=isset($_POST['dated_to']) && htmlentities(pg_escape_string(trim($_POST['dated_to'])))? $_POST['dated_to'] :'';
	   if($date2)$db_to=getdbdate($date2);
	   $rprt_typ=isset($_POST['rad_from']) && htmlentities(pg_escape_string(trim($_POST['rad_from'])))? $_POST['rad_from'] :1;
	   $counter_sel=isset($_POST['sel_counter'])&& htmlentities(pg_escape_string(trim($_POST['sel_counter'])))? $_POST['sel_counter'] :0;
	 $distributor =isset($_POST['txt_distributor']) && htmlentities(pg_escape_string( trim($_POST['txt_distributor'])))? 
	     $_POST['txt_distributor'] :'';
	   $distributor=trim($distributor);
	   $dist_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_id='$distributor'");
		if(isset($_POST['butn_show']))
        {
			$title="Replaced Items Report Of ".$dist_name;
			
			if($date1 && $date2)
			{
				$title .="  From  ".$date1."  To  ".$date2;
			}
			else
			{
				$title .=" From ".$date1;
			}
			//echo $title_cnd_d;
			
				if($search_by)
				$_SESSION['search_by']=$search_by;
				if($title)
				$_SESSION['title_replace']=$title;
				if($search_value)
				$_SESSION['search_value1']=$search_value;
				$_SESSION['rprt_typ']=$rprt_typ;
				$_SESSION['distributor']=$distributor;
	}
/**************************************************************************************************************/	

?>

<html>
<head>
	<title>Govt.Medical College Hospital</title>
    
    <link rel="stylesheet" href="../css/jquery.css">
    <link type="text/css" rel="stylesheet" href="../css/extstyle.css">
    <link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
    
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
    <script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<script type="text/javascript">
	    $(function() {

		    $( "#txt_distributor" ).autocomplete({
			source: 'searchdistributor.php',
			minLength:0
			});
		
	    });
	 /************************************************************************/
		function fullvalid()
		{
			var date1s=document.getElementById("dated_from").value;
			var date2s=document.getElementById("dated_to").value;
			if(document.getElementById("txt_distributor").value=="")
			{
			alert("Select Manufacturer");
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
	   /********************************************************************************/
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='replace.php';
		}
		/********************************************************************************/

		function go_pdf(date1,date2,distributor)
		{
			
			window.open ('replace_pdf.php?datep1='+date1+'&datep2='+date2+'&distributor='+distributor);
		}
		/********************************************************************************/

		function go_excel(date1,date2,distributor)
		{
			
			window.open ('replace_excel.php?datep1='+date1+'&datep2='+date2+'&distributor='+distributor);
		}
	/********************************************************************************/
	 function split_supplier(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_distributor").value=split_value[0];
		}
	</script>
<!--------------------------------------------------------------------------------------->
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
<!--------------------------------------------------------------------------------------->
</head>
<body>
<!--------------------------------------------------------------------------------------->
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
<!--------------------------------------------------------------------------------------->
<?php
MasterPageHeader("../");
?>
     <br><br><br><br>
	<input type="hidden" name="exp_trans_index" id="exp_trans_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
<!--------------------------------------------------------------------------------------->
<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
 <tr class="headerrow">
   <td colspan="3" align="center"><b>REPLACED ITEMS REPORT </b></td>
 </tr>
<!--------------------------------------------------------------------------------------->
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
		<!--------------------------------------------------------------------------------------->
         <tr>
			     <td width="18%" align="left">&nbsp;</td>
			     <td align="left">Distributor <span class="mandatory">*</span></td>
			     <td>:</td>
			     <td><input type="text" name="txt_distributor" id="txt_distributor" 
                    value="<?php if($distributor) echo $distributor; ?>" class="txtboxlarge1" onChange="split_supplier(this.value);">
                 </td>
		    </tr>
<!---------------------------------------------------------------------------------------->
	    </table>
        </fieldset></td>
        <td colspan="2"></td>
  </tr>
<!---------------------------------------------------------------------------------------> 
  <tr>
		<td align="center">
		  <input type="submit" name="butn_show" id="butn_show" class="button1m" value="Show" onClick="return fullvalid();"> 
		   <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
		<td width="1%">&nbsp;</td>
		<td width="1%"></td>
			
	</tr>
    </table>
<!------------------------------------------------------------------------------------------>
<table>
<?php
if(isset($_POST['butn_show']))
{
?>
<tr>
	<td width="71%"></td>
	<td width="19%"></td>
	<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
		onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>','<?php $distributor?>');">&nbsp;
		<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  
        style="cursor:pointer " onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>','<?php $distributor?>');">&nbsp;&nbsp;
     </td>
</tr>
</table>
<!----------------------------------------------------------------------------------------->
<table width="93%" align="center">
 <tr>
	<td>
	<table id="replace_grid" class="display"  cellspacing="0" width="100%" >
	 <thead>
	  <tr>
		<th width="18%" align="left">Invoice Date</th>
		<th width="18%" align="left">Reference Number</th>
		<th width="18%" align="left">Produt Name</th>
		<th width="20%" align="left">Batch</th>
		<th width="20%" align="left">Expiry</th>
		<th width="15%" align="left">Replaced Quantity</th>
		<th width="15%" align="left">Amount</th>
		<th width="1%" align="right"></th>
		
	  </tr>
	 </thead>
	 <tfoot>
	  <tr>
		<th width="18%" align="left">Invoice Date</th>
		<th width="18%" align="left">Reference Number</th>
		<th width="18%" align="left">Produt Name</th>
		<th width="20%" align="left">Batch</th>
		<th width="20%" align="left">Expiry</th>
		<th width="15%" align="left">Replaced Quantity</th>
		<th width="15%" align="left">Amount</th>
		<th width="1%" align="right"></th>
	</tr>
	</tfoot>
	</table>
<!--------------------------------------------------------------------------------------->
<script type="text/javascript">
	$(document).ready(
	function(){
	$('#replace_grid').DataTable({
	 "order": [ 1, 'desc' ],
	 "processing": true,
	 "serverSide": true,
	 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 7}],
	 "sAjaxSource": "replaced_grid.php"
	});
	$('#replace_grid thead').css(
	{
		'cursor':'pointer',
		'font-size':'small'
	}
	);
	$('#replace_grid tbody,tfoot').css(
	{
	  'font-size':'small'
	});
   });
</script>
<!--------------------------------------------------------------------------------------->
</td>
</tr>
</table>
<!--------------------------------------------------------------------------------------->
<?php
    $qry_sale="select * from godown.purchase_invoice_d where replaced>0 and invoice_index in(select invoice_index from godown.purchase_invoice_m where invoice_index is not null ";
   	if($distributor)
	{
		if($date1) 
		{
			if($date1 && $date2)
			{
				//$qry_sale.=" and invoice_date between '$db_from' and '$db_to' and supplier='$distributor')";
				//$qry_grid.=" and invoice_index in(select invoice_index from godown.purchase_invoice_m where invoice_date between '$db_from' and '$db_to' and supplier='$distributor')";
				$qry_sale.=" and invoice_date between '$db_from' and '$db_to' and sup_index in (select sup_index from parameter.supplier_m where sup_id='$distributor'))";
				$qry_grid.=" and invoice_index in(select invoice_index from godown.purchase_invoice_m where invoice_date between '$db_from' and '$db_to' and sup_index in (select sup_index from parameter.supplier_m where sup_id='$distributor'))";
			}
			else if($date1)
			{
				$qry_sale.=" and invoice_date='$db_from' and sup_index in (select sup_index from parameter.supplier_m where sup_id='$distributor'))";
				$qry_grid.=" and invoice_date='$db_from' and sup_index in (select sup_index from parameter.supplier_m where sup_id='$distributor'))";
			}
		}
	  }
	
	$_SESSION['qryrep_grid'] = $qry_grid;
	//echo $qry_sale;
	$_SESSION['replaced'] = $qry_sale;
	$sql_pro=pg_query($conn,$qry_sale);
	$numrows=pg_num_rows($sql_pro);
}
?>
<!--------------------------------------------------------------------------------------->
</form>
</body>
</html>