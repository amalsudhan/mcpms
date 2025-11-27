<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
include("../js/snccjsfns.js");
include("../Parameter/mcpmsajax.js");
include("../Godown/mcpmsajaxforval.js");
include("../Godown/mcpmscost.js");
$conn= dbconnect();
$i=0;
$counter_index  = isset($_POST["cmb_stock"]) && $_POST["cmb_stock"] ? $_POST["cmb_stock"] : 0 ;
$select_field =  isset($_POST['cmb_search_item'] ) && $_POST['cmb_search_item'] ? trim($_POST['cmb_search_item']) : 0; 
$key_wrd =  isset($_POST['txt_keyword'] ) && $_POST['txt_keyword'] ? test_input($_POST['txt_keyword']) : ""; 
if($counter_index) $_SESSION['co'] =$counter_index ;
if($select_field) $_SESSION['se_field']=$select_field;
if($key_wrd) $_SESSION['keyword']=$key_wrd;
/*$fields_qry = "select counter_index, counter_id,counter_name, status from parameter.counter_m ";
if($counter_index )
$fields_qry .= "  where counter_index = $counter_index ";
$fields_qry .= " order by  status,counter_name  asc";
$_SESSION['fields_qry'] = $fields_qry;*/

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
 

//echo $fields_qry;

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
<script src="../js/jquery2.js"></script>
<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
<script type="text/javascript">
function go_pdf(id)
{
	window.open ('godown_current_stock_pdf.php?counter_type='+id);
}
function go_excel(id)
{
	window.open ('godown_current_stock_excel.php?counter_type='+id);
}
</script>
	</head>
	
	<body>
	<form action=""  method="post"  id="frm"  name ="frm">
		<?php MasterPageHeader("../");?>
		<br><br><br><br>
		<table  class="tb_main1m" width="90%" cellpadding="3" cellspacing="3" border="0" align="center">
		<tr class="headerrow">
		<td colspan="3">Current Stock Details
		</td>
		</tr>
  <tr>
    <td width="2%">&nbsp;</td>
    <td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
    <table width = "89%">
      <tr>
        <td colspan="2"><legend>Search </legend></td>
      </tr>
      <tr>
        <td class="fontlabel">Stock at</td>
        <td><select name="cmb_stock"  class="combo_small"  id="cmb_stock"  onChange="submit(this);">
            <option value="0">All</option>
            <?php LoadCombo($conn,"parameter.counter_m" ,"counter_index" ,"counter_name",$counter_index,"order by  status,counter_name  asc ");?>
        </select></td>
      </tr>
      <tr>
        <td width="29%" class="fontlabel">Search By </td>
        <td width="71%"><select name="cmb_search_item" class="combo_small" id="cmb_search_item">
		
		  	
            <option value="product" <?php if($select_field == "product") print ("selected"); ?>>Item Name</option>
            <option value="ptype" <?php if($select_field == "ptype") print ("selected"); ?>>Type</option>
            <option value="chemical" <?php if($select_field == "chemical") print ("selected"); ?>>Chemical</option>
            <option value="mfg" <?php if($select_field == "mfg") print ("selected"); ?>>Mfgr</option>
            <option value="batch" <?php if($select_field == "batch") print ("selected"); ?>>Batch</option>
            <option value="exp" <?php if($select_field == "exp") print ('selected'); ?>>Expiry</option>
			<option value="0" <?php if($select_field == "0") print ("selected"); ?>>Select</option>
			        </select></td>

            <?php /* if($counter_index)
			{?>
            <option value="qty" <?php if($select_field == "qty") print ("selected"); ?>>Quantity</option>
            <option value="reord" <?php if($select_field == "reord") print ("selected"); ?>>Reorder</option>
            <?php }
			  else {
			$dis_fields = pg_query($conn,$fields_qry);
					while($row = pg_fetch_object($dis_fields))
					{?>
            <option value="<?php echo $row -> counter_index ;?>"><?php echo $row -> counter_name ;?></option>
            <?php }
			pg_free_result( $dis_fields ); } */ ?>
            <!--<option value="cr" <?php if($select_field == "cr") print ("selected"); ?>>CR</option>
			<option value="sr"<?php if($select_field == "sr") print ("selected"); ?>>SR</option>
			<option value="mrp" <?php if($select_field == "mrp") print ("selected"); ?>>MRP</option>
			<option value="cost" <?php if($select_field == "cost") print ("selected"); ?>>Cost</option>-->
      </tr>
      <tr>
        <td class="fontlabel">Keyword to find </td>
        <td><input name="txt_keyword" type="search" class="txtbox" id="txt_keyword"  style="width:300px; " value="<?php echo $key_wrd;?>" />
            <input type="image" src="../images/search.png" id= "btn_search" name="btn_search" alt="Submit Form" width="20" height="20" />
        </td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
    </table>
    </fieldset></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
<?php
	//if(isset($_POST['btn_search']))
	//{
?>
<table>
<tr>
	<td width="70%"></td>
	<td width="19%"></td>
	<td>
<br><br>
<div style="width:100% " align="right"><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
onClick="go_pdf(<?php echo $counter_index?>);">&nbsp;
<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel(<?php echo $counter_index?>);">&nbsp;&nbsp;</div>
</td>
</tr>
</table>
  		<table width="93%" align="center">
		<tr>
		<td >
		<table id="stock_grid" class="display compact"  cellspacing="0" width="100%" >
	    <thead>
	    <tr >
		
		<th width="20%" >Item Name</th>
        <th width="12%" >Type</th>
		<th width="12%" >Chemical</th>
	   <th width="8%" >Mfgr</th>
		<th width="8%" >Batch</th>
        <th width="12%" >Expiry</th>
		<th width="8%" >Qty</th>
		<th width="20%" >Reorder</th>
        <th width="12%" >Total</th>
		<th width="12%" >Gdn.Re.Ord.</th>
	   <th width="8%" >Count.Re.Ord.</th>
		<th width="8%" >CR</th>
        <th width="12%" >SR</th>
		<th width="8%" >MRP</th>
        <th width="12%" >Cost</th>
	   </tr>
	    </thead>
	   <tfoot>
	    <tr >
		
		<th width="20%" >Item Name</th>
        <th width="12%" >Type</th>
		<th width="12%" >Chemical</th>
	   <th width="8%" >Mfgr</th>
		<th width="8%" >Batch</th>
        <th width="12%" >Expiry</th>
		<th width="8%" >Qty</th>
		<th width="20%" >Reorder</th>
        <th width="12%" >Total</th>
		<th width="12%" >Gdn.Re.Ord.</th>
	   <th width="8%" >Count.Re.Ord.</th>
		<th width="8%" >CR</th>
        <th width="12%" >SR</th>
		<th width="8%" >MRP</th>
        <th width="12%" >Cost</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#stock_grid').DataTable({
					 "order": [0, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets":14 }],
					"sAjaxSource": "stock_grid.php",
					//"data":"{from:fromdate}"
				});
				
		  		$('#stock_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#stock_grid tbody,tfoot').css(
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
    //$fields_qry = "select counter_index, counter_id,counter_name, status from parameter.counter_m ";
	//if($counter_index )
		//$fields_qry .= "  where counter_index = $counter_index ";
	//$fields_qry .= " order by  status,counter_name  asc";
  	$data_qry="select * from godown.stock_godown_m  where product_index is not null";
	/*if($counter_index )
  	{
  $data_qry = "SELECT stock_godown_m_index, product_index, 
  							case when product_index is not null then
							(select description from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as product , 
  							case when product_index is not null then
							(select ptype from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as ptype, 
  							case when product_index is not null then
							(select chemical_name from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as chemical_name, 
  							case when product_index is not null then
							(select comp_index from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as comp_index,
							batch_id, expiry_date,
							sel_price,  cr, mrp";
							
							if($counter_index && $counter_index == 1) ////case of godown
							{
									$data_qry .= " ,quantity ,case when product_index is not null then
									(select reorder_godown from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
									end as reorder_godown";
							}
							else  //////////////////case of counters
							{
									$data_qry .= " ,case when stock_godown_m_index is not null then
									(SELECT  counter_quantity from godown.stock_godown_d where stock_godown_m_index = godown.stock_godown_m.stock_godown_m_index and counter_index = $counter_index )
									 end as counter_quantity,case when product_index is not null then
									(select reorder_counter from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
									end as reorder_counter";
							}
							$data_qry .=" FROM godown.stock_godown_m ";
		}
		else
		{
				$data_qry = "SELECT stock_godown_m_index, product_index, 
  							case when product_index is not null then
							(select description from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as product , 
  							case when product_index is not null then
							(select ptype from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as ptype, 
  							case when product_index is not null then
							(select chemical_name from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as chemical_name, 
  							case when product_index is not null then
							(select comp_index from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as comp_index,
							batch_id, expiry_date,
							sel_price,  cr, mrp,
							case when product_index is not null then
									(select reorder_godown from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
									end as reorder_godown,case when product_index is not null then
									(select reorder_counter from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
									end as reorder_counter ,tot_quantity
									 ";
									 $dis_fields = pg_query($conn,$fields_qry);
							while($row3 = pg_fetch_object($dis_fields))
							{
									$counter_index2 = $row3 -> counter_index;
									$counter_id = $row3 -> counter_id;
									if($counter_index2 == 1)
									{
											$data_qry .= " ,quantity as  $counter_id";
									}
									else
									{
									$data_qry .= "  ,case when stock_godown_m_index is not null then
									(SELECT  counter_quantity from godown.stock_godown_d where stock_godown_m_index = godown.stock_godown_m.stock_godown_m_index and counter_index = $counter_index2 )
									 end as $counter_id ";
									 }
							}
							pg_free_result( $dis_fields);
							 $data_qry .=" FROM godown.stock_godown_m  ";
		}
		 if($select_field)
		{
				switch($select_field)
				{
						case "product" :
						{
							$data_qry .="  where product_index in(select product_index from parameter.product_m where lower(description) like lower('$key_wrd%' )) ";
							break;
						}
						case "ptype" :
						{
							$data_qry .="  where product_index in(select product_index from parameter.product_m where lower(ptype) like lower('$key_wrd%' )) ";
							break;
						}
						case "chemical" :
						{
							$data_qry .="  where product_index in(select product_index from parameter.product_m where lower(chemical_name) like lower('$key_wrd%' )) ";
							break;
						}
						case "mfg" :
						{
							$data_qry .="  where product_index in(select product_index from parameter.product_m where comp_index in ( select comp_index from parameter.company_m where lower(company_name) like lower('$key_wrd%' ))) ";
							break;
						}
						case "batch" :
						{
							$data_qry .="  where batch_id  lower(batch_id) like lower('$key_wrd%' ) ";
							break;
						}
						case "exp" :
						{
							$data_qry .="  where to_char(expiry_date,'mm/yyyy')  like lower('$key_wrd%' ) ";
							break;
						}
						
						
						default : break;
				}
				
		} */
	$data_qry=$data_qry." order by product_index,expiry_date";
	$_SESSION['data_qry'] = $data_qry;
	$sql_pro=pg_query($conn,$data_qry);
	$numrows=pg_num_rows($sql_pro);
//}
?>

</form>
</body>
</html>