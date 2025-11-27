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
$comp_index  = isset($_POST["cmb_cmpny1"]) && $_POST["cmb_cmpny1"] ? $_POST["cmb_cmpny1"] : 0 ;
$sup_index=isset($_POST["cmb_supplier"]) &&  htmlentities(pg_escape_string($_POST["cmb_supplier"])) ? $_POST["cmb_supplier"]:0 ;
if($to_date )$_SESSION['frm_date'] = $frm_date;
if($frm_date)$_SESSION['to_date'] = $to_date;
if($comp_index)$_SESSION['cmb_cmpny1'] = $comp_index;
$title1="Despatched Item Details Between".$frm_date."  To  ".$to_date;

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
function go_pdf(frmdate,todate,supplier,company)
{
	//alert("hai");
	//window.open ('expiry_pdf.php'?fdate=+frmdate+'&tdate='+todate+'&comp='+company);
	window.open ('expiry_pdf.php?fdate='+frmdate+'&tdate='+todate+'&sup_index='+supplier+'&comp='+company);
	
}
function go_excel(frmdate,todate,supplier,company)
{
	window.open ('expiry_excel.php?fdate='+frmdate+'&tdate='+todate+'&sup_index='+supplier+'&comp='+company);
	//window.open ('expiry_excel.php'fdate=+frmdate+'&tdate='+todate+'&comp='+company);
}
function fullvalid()
{
	var frmdate=document.getElementById("frm_date").value;
	var todate=document.getElementById("to_date").value;
}
 $(function() {
		      
		    
			$( "#cmb_supplier" ).autocomplete({
			  source: 'searchdistributor.php',
			  minLength:0
			  });
					   
	       });
 function split_company(value)
		{
		
		var split_value=value.split('***');
		document.getElementById("cmb_supplier").value=split_value[0];
		}
 
</script>
</head>
<body>
<form action=""  method="post"  id="frm"  name ="frm">
<?php MasterPageHeader("../");?>
<br><br><br><br>
<table  class="tb_main1m" width="90%" cellpadding="3" cellspacing="3" border="0" align="center">
<tr class="headerrow">
	<td colspan="3">Despatched Items </td>
</tr>
<tr>
    <td width="2%">&nbsp;</td>
   	<td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
    <table width = "89%">
     <tr>
        <td colspan="2"><legend>Search </legend></td>
      </tr>
	  <tr>
		<td width="18%" align="left">&nbsp;</td>
		<td colspan="3">&nbsp;</td>
        <td></td>
		<td></td>
		<td width="10%"></td>
	</tr>
    <tr>
       <td class="fontlabel">From Date </td>
       <td> <input type="text" name="frm_date" id="frm_date" value="<?php if($frm_date ) print($frm_date); else echo $today;?>" onBlur="checkDate(this);">
	  <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
      <script type="text/javascript">
		Calendar.setup({
		inputField : "frm_date",
		ifFormat : "%d/%m/%Y",
		button : "cal1"
		}); 
	</script></td>
      </tr>
      <tr>
       <td width="29%" class="fontlabel">To Date </td>
       <td width="71%">          <input type="text" name="to_date" id="to_date" value="<?php  if($to_date ) print($to_date); else echo $today;?>" onBlur="checkDate(this);">
	<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
    <script type="text/javascript">
					Calendar.setup({
					inputField : "to_date",
					ifFormat : "%d/%m/%Y",
					button : "cal2"
					}); 
	 </script></td>
      </tr>
	   <tr  id='distributor'>
            <td class="fontlabel">Distributor</td>
             <td>
                
                <input type="text" name="cmb_supplier" id="cmb_supplier" 
                 value="<?php if($sup_index) echo $sup_index; ?>" class="txtboxlarge1" 
                     onChange="split_company(this.value);return ajaxpagemcpms('Load_company');"/>
              </td>
        </tr>
    <!-- <tr>
       <td class="fontlabel">Company</td>
       <td><select name="cmb_cmpny" class="combo_small" id="cmb_cmpny" >
	<option value="0">--Select --</option>
     <?php   LoadCombo($conn,"parameter.company_m" ,"comp_index" ,"company_name",$comp_index,"where active = 1","order by company_name  asc"); ?>
       	    </select></td>
      </tr>-->
	    <tr id='cmb_cmpny_dis'>
          <td class="fontlabel">Company</td>
          <td>
            <select name="cmb_cmpny1" class="combo_small" id="cmb_cmpny1">
		     <option value="0">--Select--</option>
             </select>
        </td>
        
       </tr>
      <tr>
       <td>&nbsp;</td>
       	<td><input name="show_report" type="submit" class="button" id="show_report" value="Show" onClick="return fullvalid();">
	<input name="btn_clear" id="btn_clear"  type="reset" class="button" i value="Clear" onClick ="window.parent.location.href='despatched_items.php';" ></td>
      </tr>
    </table>
    </fieldset></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
</table>
						
	<?php
		if(isset($_POST['show_report']))
		{
		?>
 		<table>
		<tr>
			<td width="70%"></td>
			<td width="19%"></td>
			<td>
<img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
onClick="go_pdf('<?php echo $frm_date ?>','<?php echo $to_date ?>','<?php echo $sup_index ?>',<?php echo $comp_index ?>);">&nbsp;
<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel('<?php echo $frm_date ?>','<?php echo $to_date ?>','<?php echo $sup_index ?>',<?php echo $comp_index ?>);">&nbsp;&nbsp;
</td>

</tr>
		</table>

  		<table width="93%" align="center">
		<tr>
		<td >
		<table id="expiry_grid" class="display compact"  cellspacing="0" width="100%" >
	    <thead>
	    <tr >
		<th width="8%" align="left">Reference No</th>
		<th width="20%" align="left">Product</th>
		<th width="8%" align="left">Despatched Date</th>
        <th width="12%" align="left">Type</th>
		<th width="12%" align="left">Batch Id</th>
		 <th width="8%" align="left">Expiry Date</th>
		<th width="8%" align="left">Quantity</th>
        <th width="12%" align="left">Amount</th>
	   </tr>
	    </thead>
	   <tfoot>
	    <tr >
		<th width="8%" align="left">Reference No</th>
		<th width="20%" align="left">Product</th>
		<th width="8%" align="left">Despatched Date</th>
        <th width="12%" align="left">Type</th>
		<th width="12%" align="left">Batch Id</th>
		<th width="8%" align="left">Expiry Date</th>
		<th width="8%" align="left">Quantity</th>
        <th width="12%" align="left">Amount</th>
	</tr>
	</tfoot>
	</table>
		
	<script type="text/javascript">
	 
		$(document).ready(
		function(){
				$('#expiry_grid').DataTable({
					 "order": [7, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 //"columnDefs": [{ "orderable": false, "searchable": false, "targets":6 }],
					"columnDefs": [{ "orderable": true, "searchable": false, "targets":7}],
					"sAjaxSource": "expiry_grid.php",
					//"data":"{from:fromdate}"
				});
				
				$('#expiry_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#expiry_grid tbody,tfoot').css(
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
   		$qry_sale="select * from godown.despatch_m where despatch_id is not null and app_stat=3";
		//$qry_grid="select * from godown.despatch_d where despatch_id is not null";
		if($frm_date && $to_date)
		{
				$dbfrmdate = getdbdate($frm_date);
				$dbtodate = getdbdate($to_date);
				$qry_sale.=" and despatch_date between '$dbfrmdate' and '$dbtodate'";
				$qry_grid.=" and despatch_date between '$dbfrmdate' and '$dbtodate' ";//order by despatch_date DESC
				//$main_title = "Despatched items Between ".$frm_date." and ".$to_date;
		}
		if($sup_index)
		{
		$qry_sale=$qry_sale." and comp_index in (select comp_index from parameter.supplier_d where sup_id='$sup_index')";
		$qry_grid=$qry_grid." and comp_index in (select comp_index from parameter.supplier_d where sup_id='$sup_index')";
		}
		if($comp_index )
		{
				$qry_sale=$qry_sale." and comp_index=$comp_index";
				$qry_grid=$qry_grid." and comp_index=$comp_index ";//order by despatch_date DESC
				//$comp_name =  getAfield($conn,"comp_index","parameter.company_m","where comp_index = $comp_index ");
				//$sub_title = "Company :".$comp_name;
		}
    //$title="Despatched Items For the Period From: ".getDateIn_DMY($frm_date)." To: ".getDateIn_DMY($to_date);
		$qry_sale.=" order by despatch_id asc";//order by despatch_id asc
		$_SESSION['qryu_grid'] = $qry_grid;
		//echo $qry_sale;
		$_SESSION['qry_unsav_issu'] = $qry_sale;
		$_SESSION['comp_index'] = $comp_index;
		$_SESSION['supplier'] = $sup_index;
		$sql_pro=pg_query($conn,$qry_sale);
		$numrows=pg_num_rows($sql_pro);
 
}		
   		//$_SESSION['qry'] = $qry;// $_SESSION['title']=$maintitle;// $_SESSION['frm_date'] = $frm_date;
		// $_SESSION['to_date'] = $to_date;// $_SESSION['comp_index'] = $comp_index;
?>
</form>
</body>
</html>
