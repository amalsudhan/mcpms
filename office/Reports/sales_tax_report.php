<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
include("../js/snccjsfns.js");
include("../Parameter/mcpmsajax.js");
include("../Godown/mcpmsajaxforval.js");
include("../Godown/mcpmscost.js");
include("../Expiry/mcpmsajaxexpire.js");
$conn= dbconnect();
$today =  date('d/m/Y');
$frm_date  = isset($_POST["frm_date"]) && $_POST["frm_date"] ? test_input($_POST["frm_date"]) :'';
$to_date  = isset($_POST["to_date"]) && $_POST["to_date"] ? test_input($_POST["to_date"]) : '' ;
if($frm_date )$_SESSION['frm_date'] = $frm_date;
if($to_date)$_SESSION['to_date'] = $to_date;
if($comp_index)$_SESSION['cmb_cmpny1'] = $comp_index;
$title1="Cancelled Bill Details Between".$frm_date."  To  ".$to_date;

if(isset($_POST['show_report']))
{
		 $_SESSION['title_issue']=$title1;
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

<!doctype html>
<html >
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
<head>
<title>MCPMS</title>
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<link type="text/css"  rel="stylesheet" href="../css/mcpmsstyle.css">
<link type="text/css"  rel="stylesheet" href="../js/jscalendar/calendar-win2k-cold-2.css">
<script src="../js/jquery2.js"></script>
 <script src="../js/jquery3.js"></script>
<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
<script type="text/javascript">
function go_pdf()
{
	var frmdate=document.getElementById("frm_date").value ;
	var todate=document.getElementById("to_date").value ;
		var type=document.getElementById("type").value ;

	//if(document.getElementById("cmb_supplier").value=='')
	//{
	//alert("Please Choose Distributor");
	//return false;
	//}
	//else
	if(frmdate && todate && type)
	window.open ('sales_tax_pdf_hsn1.php?fdate='+frmdate+'&todate='+todate+'&type='+type);
	else
	{
	alert("Please Correctly Enter Dates");
	return false;
	}
	}
	function go_excel()
{
	var frmdate=document.getElementById("frm_date").value ;
	var todate=document.getElementById("to_date").value ;
	var type=document.getElementById("type").value ;
	
	//if(document.getElementById("cmb_supplier").value=='')
	//{
	//alert("Please Choose Distributor");
	//return false;
	//}
	//else
	if(frmdate && todate && type)
	window.open ('sales_tax_excel_amal.php?fdate='+frmdate+'&todate='+todate+'&type='+type);
	else
	{
	alert("Please Correctly Enter Dates");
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
<form action=""  method="post"  id="frm"  name ="frm">
<?php MasterPageHeader("../");?>
<br><br><br><br>
<table  class="tb_main1m" width="90%" cellpadding="3" cellspacing="3" border="0" align="center">
<tr class="headerrow">
	<td colspan="3">Sales Tax Report </td>
</tr>
<tr>
    <td width="2%" height="191">&nbsp;</td>
   	<td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
    <table width = "89%" height="232">
     <tr>
        <td colspan="2"><legend>Search </legend></td>
      </tr>
	  <tr>
		<td width="21%" align="left">&nbsp;</td>
		<td colspan="3">&nbsp;</td>
        <td></td>
		<td></td>
		<td width="4%"></td>
	</tr>
   <tr>
			<td width="21%" align="left">&nbsp;</td>
			<td width="24%" align="center">From Date</td>
			<td width="1%">:</td>
			<td width="42%"><input type="text" name="frm_date" id="frm_date" value="<?php if($frm_date) echo $frm_date; else  echo $today;?>" class="textboxsmall1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
                <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
                <script type="text/javascript">
				Calendar.setup({
				inputField : "frm_date",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			  </script>
            </td>
			<td width="0%"></td>
			<td width="8%"></td>
			
		</tr>
		<tr>
			<td width="21%" height="47" align="left">&nbsp;</td>
			<td align="center">To Date</td>
			<td>:</td>
			<td><input type="text" name="to_date" id="to_date" value="<?php if($to_date) echo $to_date; else  echo $today;?>" class="textboxsmall1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
                <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal12"/>
                <script type="text/javascript">
				Calendar.setup({
				inputField : "to_date",
				ifFormat : "%d/%m/%Y",
				button : "cal12"
				}); 
			  </script>
            </td>
			<td width="0%"></td>
			<td width="8%"></td>
			
		</tr>
		<tr>
			<td width="21%" height="47" align="left">&nbsp;</td>
			<td align="center">Report Type</td>
			<td>:</td>
			<td><select name="type" id="type">
				<option value="1">PRODUCT WISE</option>
				<option value="2">HSN WISE</option>
				<option value="3">HSN WISE ABSTRACT</option>
			</select></td>
			<td width="0%"></td>
			<td width="8%"></td>
			
		</tr>
      <tr>
       <td>&nbsp;</td>
       	<td width="24%" align="right"><input name="show_report" type="submit" class="button" id="show_report" value="Pdf" onClick="go_pdf();">
		<input name="show_report" type="submit" class="button" id="show_report" value="Excel" onClick="go_excel();">
	      <input name="btn_clear" id="btn_clear"  type="reset" class="button" i value="Clear" onClick ="window.parent.location.href='sales_tax_report.php';" ></td>
      </tr>
    </table>
    </fieldset></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
</table>
		
</form>
</body>
</html>
