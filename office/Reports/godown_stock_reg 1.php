<?php
if(!isset($_SESSION)) session_start();

include("../Functions/commonfns.php");
include("../System/headermaster.php");
include("../js/snccjsfns.js");
include("../Parameter/mcpmsajax.js");
include("../Godown/mcpmsajaxforval.js");
include("../Godown/mcpmscost.js");
$conn= dbconnect();
$today =  date('d/m/Y');
$rad_sel=isset($_POST['rad_wise']) && trim($_POST['rad_wise'] )? $_POST['rad_wise'] :1;
$frm_date  = isset($_POST["frm_date"]) && $_POST["frm_date"] ? test_input($_POST["frm_date"]) : '';
$to_date  = isset($_POST["to_date"]) && $_POST["to_date"] ? test_input($_POST["to_date"]) : '' ;
$comp_index  = isset($_POST["cmb_cmpny"]) && $_POST["cmb_cmpny"] ? $_POST["cmb_cmpny"] : 0 ;
$sup_index  = isset($_POST["cmb_supplier"]) && $_POST["cmb_supplier"] ? $_POST["cmb_supplier"] : 0 ;
$product_index = isset($_POST["cmb_prdct"]) && $_POST["cmb_prdct"] ? $_POST["cmb_prdct"] : 0 ;
$show_type = isset($_POST["rdo_qty_cost"]) && $_POST["rdo_qty_cost"] ? $_POST["rdo_qty_cost"] : 1;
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
		<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
		<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
		<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
		<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
		<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
		<script type="text/javascript">
		function go_pdf()
		{
					window.open ('godown_current_stock_pdf.php');
		}
		function go_excel(id)
		{
					window.open ('godown_current_stock_excel.php');
		}</script>
	</head>
	
	<body>
	<form action=""  method="post"  id="frm"  name ="frm">
		<?php MasterPageHeader("../");?>
		<br><br><br><br>
		<table  class="tb_main1m" width="90%" cellpadding="3" cellspacing="3" border="0" align="center">
		<tr class="headerrow">
		<td colspan="3">Stock Register </td>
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
			<td colspan="3">
			<input type="radio" name="rad_wise" id="cmpany" <?php if($rad_sel==1) { ?>checked <?php } ?> onClick="submit(this.frm);" value="1">Company Wise			
			<input type="radio" name="rad_wise" id="supplier" <?php if($rad_sel==2) { ?>checked <?php } ?> onClick="submit(this.frm);" value="2">Distributor Wise
			</td>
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
	  <?php
		if($rad_sel==1)
		{
		?>
      <tr>
        <td class="fontlabel">Company</td>
        <td><select name="cmb_cmpny" class="combo_small" id="cmb_cmpny" onChange="submit(this);">
		<option value="0">--Select --</option>
       <?php   LoadCombo($conn,"parameter.company_m" ,"comp_index" ,"comp_id",$comp_index,"where active = 1","order by comp_id  asc"); ?>
        </select></td>
      </tr>
	  <?php
		}
		else
		if($rad_sel==2)
		{
		?>
		 <tr>
        <td class="fontlabel">Distributor</td>
        <td><select name="cmb_supplier" class="combo_small" id="cmb_supplier" onChange="submit(this);">
		<option value="0">--Select --</option>
       <?php   LoadCombo($conn,"parameter.supplier_m" ,"sup_index" ,"sup_id",$sup_index,"order by sup_id  asc"); ?>
        </select></td>
      </tr>
	   <tr>
        <td class="fontlabel">Company</td>
        <td><select name="cmb_cmpny" class="combo_small" id="cmb_cmpny" onChange="submit(this);">
		<option value="0">--Select --</option>
       <?php
	/*  if($sup_index)
				{
					$sel_cmp=pg_query($conn,"select * from parameter.supplier_d where sup_index='$sup_index'");
					while($cmpnce=pg_fetch_array($sel_cmp))
					{
						$comp_index=$cmpnce['comp_index']; 
						$sql_pro=pg_query($conn,"select * from parameter.company_m where comp_index='$comp_index'");
						while($prodct=pg_fetch_array($sql_pro))
						{
							$comp_name=$product->company_name;
							 //$product_display=$description."  ".$ptype."(Company :".$company.")";
								echo "<option value=$comp_index >$comp_name</option>";
							
						}
					}
				}*/
				LoadCombo($conn,"parameter.supplier_d" ,"comp_index" ,"comp_id",$comp_index,"where sup_index=$sup_index","order by comp_id  asc"); 
	    ?>
        </select></td>
      </tr>
	   <?php
		}?>
      <tr>
        <td class="fontlabel">Product</td>
        <td><select name="cmb_prdct" class="combo_small" id="cmb_prodct">
      <option value="0">--Select --</option>
       <?php   LoadCombo($conn,"parameter.product_m" ,"product_index" ,"description",$product_index,"where comp_index = $comp_index ","order by description  asc"); ?>
        </select></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td><input name="rdo_qty_cost"  id="rdo_qty_cost" type="radio"  value="1"  <?php if($show_type == 1 ) print("checked "); ?> >
    Show in Quantity
    <!--  <input name="rdo_qty_cost" id="rdo_qty_cost"  type="radio" value="2" <?php if($show_type == 2 ) print("checked = true; "); ?> >
    Show in Cost!@--></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td><input name="show_report" type="submit" class="button" id="show_report" value="Show">
		<input name="btn_clear" id="btn_clear"  type="reset" class="button" i value="Clear" onClick ="window.parent.location.href='godown_stock_reg.php';" ></td>
      </tr>
    </table>
    </fieldset></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
</form>
	<?php
		if(isset($_POST['show_report']))
		{
		?>

<br><br>
<div style="width:100% " align="right"><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
onClick="go_pdf();">&nbsp;
<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel();">&nbsp;&nbsp;</div>
<div  ><p><h1><?php echo $main_title;  ?> </h1></p></div>



  		<table width="93%" align="center">
		<tr>
		<td >
		<table id="stock_grid" class="display compact"  cellspacing="0" width="100%" >
	    <thead>
	    <tr >
		<th width="8%" >SL.No.</th>
		<th width="20%" >Item Name</th>
        <th width="12%" >Batch ID</th>
		<th width="12%" >OB</th>
	   <th width="8%" >Purchase </th>
		<th width="8%" >Sales </th>
        <th width="12%" >Bad Stock </th>
		<th width="12%" >CB</th>
	   </tr>
	    </thead>
	   <tfoot>
	    <tr >
		<th width="8%" >SL.No.</th>
		<th width="20%" >Item Name</th>
        <th width="12%" >Batch ID</th>
		<th width="12%" >OB</th>
	   <th width="8%" >Purchase </th>
		<th width="8%" >Sales </th>
        <th width="12%" >Bad Stock </th>
		<th width="12%" >CB</th>
	</tr>
	</tfoot>
	</table>
		<script type="text/javascript">
	 
		$(document).ready(
		function(){
				$('#stock_grid').DataTable({
					 "order": [1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets":1 }],
					"sAjaxSource": "stock_grid.php",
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
 		$invoice_index_qry ="select invoice_index from godown.purchase_invoice_m where invoice_date";
		$qry = "select  product_index,batch_id,sr ,sum((qty + free +replaced)*cast(pack as integer)) as purchase ,
		case when product_index is not null then (select description from parameter.product_m where product_index = godown.purchase_invoice_d.product_index ) end as 
		product
		 from godown.purchase_invoice_d where  invoice_index in( select invoice_index from godown.purchase_invoice_m where app_status = 3 ";
		if($frm_date && $to_date)
		{
				$dbfrmdate = getdbdate($frm_date);
				$dbtodate = getdbdate($to_date);
				$qry .= " and invoice_date between '$dbfrmdate' and '$dbtodate' ";
				$qrygrid=$qry;
				//$main_title = "Stock Register Between ".$frm_date." and ".$to_date;
				
		}
		if($sup_index)
		{
			$qry=$qry. " and sup_index in( select  sup_index from parameter.supplier_d where sup_index = $sup_index )";
			$qrygrid=$qrygrid. " and sup_index in( select  sup_index from parameter.supplier_d where sup_index = $sup_index )";
				//$comp_name =  getAfield($conn,"comp_index","parameter.supplier_d","where sup_index = $sup_index ");
				//$sub_title = "Company :".$comp_name;
		}
		if($comp_index )
		{
				$qry=$qry. " and sup_index in( select  sup_index from parameter.supplier_d where comp_index = $comp_index )";
			$qrygrid=$qrygrid. " and sup_index in( select  sup_index from parameter.supplier_d where comp_index = $comp_index )";				
				//$comp_name =  getAfield($conn,"comp_index","parameter.company_m","where comp_index = $comp_index ");
				//$sub_title = "Company :".$comp_name;
		}
		
		if($product_index)
		{
				$qry=$qry. " and product_index = $product_index ";
				$qrygrid=$qrygrid. " and product_index = $product_index ";
			//$prod_name =  getAfield($conn,"description","parameter.product_m","where product_index = $product_index ");
				//$sub_title .= " ,Product Name : ". $prod_name;
		}
		$qry.=" )group By product_index, batch_id , sr";
		$_SESSION['qry_grid'] = $qrygrid;

		$_SESSION['qry_issu'] = $qry;
		$sql_pro=pg_query($conn,$qry);
		$numrows=pg_num_rows($sql_pro);
 
}

	?>
		</body>

</html>

	<?php
	/*	
		$rslt = pg_query($qry);
		$sl =0;
		$ob = 0;
		$sq	 = 0;
		$dq = 0;
		if(pg_num_rows($rslt))
		{
		while($rslt_row = pg_fetch_object($rslt))
		{
				
				$product_index = $rslt_row -> product_index;
				$product =  $rslt_row -> product;
				$batch_id = $rslt_row -> batch_id;
				$sr = $rslt_row -> sr;
				$purchase = $rslt_row -> purchase;
				$dbobdate = getdbdate($ob_date);
		}
				$ob_qry =pg_query($conn,"select sum((qty + free +replaced)*cast(pack as integer)) as ob from godown.purchase_invoice_d where invoice_index in (select invoice_index from 
				godown.purchase_invoice_m where app_status = 3 and invoice_date < '$dbobdate ' )  and product_index = $product_index and batch_id = '$batch_id' and sr = '$sr' ");
				if($ob_data = pg_fetch_object($ob_qry))
				$ob1= $ob_data -> ob;
				$ob = $ob+$ob1;
				
				$saled_qry = pg_query($conn, "select sum(quantity) as sq from counter.sales_d where bill_index in (select bill_index from counter.sales_m where bill_date between '$dbfrmdate'  and  '$dbtodate' )  and
				product_index = $product_index and batch_id = '$batch_id' and mrp ='$sr' ");
				if($selled_qty = pg_fetch_object($saled_qry))
						$sq1 = $selled_qty -> sq;
						$sq = $sq + $sq1;
				
				$dam_qry =pg_query($conn, "select sum(quantity) as dq from counter.counter_damaged_stock_d where cdamage_index in (select 
				cdamage_index from counter.counter_damaged_stock_m where cdamage_date between '$dbfrmdate'  and  '$dbtodate' ) and
				product_index = $product_index and batch_id = '$batch_id' and rate ='$sr'");
		 		if($dam_qty = pg_fetch_object($dam_qry))
						$dq1 = $dam_qty -> dq; /////////////////////damaged qty
						$dq = $dq+ $dq1; //////////////////////////////damaged qty
						$cb = ($ob+ $purchase )-($sq + $dq);
				
				}}
		  }?>
*/