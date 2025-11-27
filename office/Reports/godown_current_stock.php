
<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
$conn= dbconnect();

 $counter_index  = isset($_POST["cmb_stock"]) && $_POST["cmb_stock"] ? $_POST["cmb_stock"] : 0 ;
 if($counter_index)
 $_SESSION['co_index'] =$counter_index ;

 //$_SESSION['counter_no'] =$counter_index;
$fields_qry = "select counter_index, counter_id,counter_name, status from parameter.counter_m ";
if($counter_index )
$fields_qry .= "  where counter_index = $counter_index ";
$fields_qry .= " order by  status,counter_name  asc";
$_SESSION['fields_qry']=$fields_qry;
/************************************************************************************************************************/
$select_field =  isset($_POST['cmb_search_item'] ) && $_POST['cmb_search_item'] ? trim($_POST['cmb_search_item']) : 0;
$key_wrd =  isset($_POST['txt_keyword'] ) && $_POST['txt_keyword'] ? test_input($_POST['txt_keyword']) : "";
//echo $fields_qry;
/************************************************************************************************************************/
?>
<!doctype html>
<html >
	<head>
		<title>MCPMS</title>
        
	<link rel="stylesheet" href="../css/jquery.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<link type="text/css"  rel="stylesheet" href="../css/mcpmsstyle.css">
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
    <link type="text/css"  rel="stylesheet" href="../js/jscalendar/calendar-win2k-cold-2.css">
    
  <!-----------------------------------------DESIGN PART -------------------------------------------------------->
  
        <script src="../js/jquery2.js"></script>
	    <script src="../js/jquery3.js"></script>
		<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
		<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
		<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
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
		}</script>
	</head>
<!------------------------------------------------------------------------------------------------->
	<body>
	<form action=""  method="post"  id="frm"  name ="frm">
		<?php MasterPageHeader("../");?>
		<br><br><br><br>
<!------------------------------------------------------------------------------------------------->
	<table  class="tb_main1m" width="90%" cellpadding="3" cellspacing="3" border="0" align="center">
	<tr class="headerrow">
	<td colspan="3">Current Stock Details
	</td>
	</tr>
<!------------------------------------------------------------------------------------------------->
  <tr>
    <td width="2%">&nbsp;</td>
    <td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
    <table width = "89%">
      <tr>
        <td colspan="2"><legend>Search </legend></td>
      </tr>
      <tr>
        <td height="45" class="fontlabel">Stock at</td>
        <td><select name="cmb_stock"  class="combo_small"  id="cmb_stock" >
            <option value="0">All</option>
            <?php LoadCombo($conn,"parameter.counter_m" ,"counter_index" ,"counter_name",$counter_index,"order by  status,counter_name  asc ");?>
        </select></td>
      </tr>
<!------------------------------------------------------------------------------------------------->
      <tr>
        <td width="29%" height="47" class="fontlabel">Search By </td>
        <td width="71%"><select name="cmb_search_item" class="combo_small" id="cmb_search_item">
		    <option value="0" <?php if($select_field == "0") print ("selected"); ?>>Select</option>
            <option value="2" <?php if($select_field == "2") print ("selected"); ?>>Item Name</option>
            <option value="3" <?php if($select_field == "3") print ("selected"); ?>>Type</option>
            <option value="4" <?php if($select_field == "4") print ("selected"); ?>>Chemical</option>
            <option value="5" <?php if($select_field == "5") print ("selected"); ?>>Mfgr</option>
            <option value="6" <?php if($select_field == "6") print ("selected"); ?>>Batch</option>
            <option value="7" <?php if($select_field == "7") print ('selected'); ?>>Expiry</option>
			</select>
            </td>
      </tr>
<!------------------------------------------------------------------------------------------------->

      <tr>
        <td height="58" class="fontlabel">Keyword to find </td>
        <td><input name="txt_keyword" type="text" class="txtbox" id="txt_keyword"   value="<?php echo $key_wrd;?>" />
           <!-- <input type="image" src="../images/search.png" id= "btn_search" name="btn_search" alt="Submit Form" width="20" height="20" />-->
        </td>
      </tr>
 <!------------------------------------------------------------------------------------------------->
      <tr>
        <td>&nbsp;</td>
        <td><input type="submit" name="show" id="show" value="Show"/></td>
      </tr>
    </table>
    </fieldset></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
</form>
<!------------------------------------------------------------------------------------------------->

<br><br>
<div style="width:85% " align="right"><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
onClick="go_pdf(<?php echo $counter_index?>);">&nbsp;
<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel(<?php echo $counter_index?>);">&nbsp;&nbsp;</div>
<!------------------------------------------------------------------------------------------------->
<?php
if($counter_index == 0)
{ 
?>
  <table width="93%" align="center">
		<tr>
		<td>
	    <table id="cheque_grid1" class="display"  cellspacing="0" width="100%" >
	     <thead>
	        <tr>
              <th>Item Name</th>
              <th>Type</th>
              <th>Chemical Name</th>
              <th>Mfgr</th>
              <th>Batch</th>
              <th>Expiry</th>
              <th>Godown</th>
              <th>Counter1</th>
              <th>Counter2</th>
              <th>Counter3</th>
              <th>Counter4</th>
              <th>Emergency Counter</th>
              <th>Extention Counter</th>
              <th>Staff Counter</th>
              <!--<th>Total Qty</th>-->
              <th>Gdn.Re.Ord</th>
              <th>Count.Re.Ord.</th>
              <th>CR</th>
              <th>SR</th>
              <th>MRP</th>
              <th>Cost</th>
	       </tr>
	    </thead>
	    <tfoot>
	       <tr>
              <th>Item Name</th>
              <th>Type</th>
              <th>Chemical Name</th>
              <th >Mfgr</th>
              <th>Batch</th>
              <th>Expiry</th>
              <th>Godown</th>
              <th>Counter1</th>
              <th>Counter2</th>
              <th>Counter3</th>
              <th>Counter4</th>
              <th>Emergency Counter</th>
              <th>Extention Counter</th>
              <th>Staff Counter</th>
              <!--<th>Total Qty</th>-->
              <th>Gdn.Re.Ord</th>
              <th>Count.Re.Ord.</th>
              <th>CR</th>
              <th>SR</th>
              <th>MRP</th>
              <th>Cost</th>
             </tr>
	</tfoot>
	</table>
  <!------------------------------------------------------------------------------------------------------>  
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#cheque_grid1').DataTable({
					 "order": [0,'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": true, "targets": 20 }],
					"sAjaxSource": "godown_counter_stockall_grid.php"
				});
				
		  		$('#cheque_grid1 thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#cheque_grid1 tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
		});
   </script>
<!------------------------------------------------------------------------------------------------------>  

	</td>
	</tr>
	</table>
 <?php
 }
 else
 { 
?>
  <table width="93%" align="center">
		<tr>
		<td>
	    <table id="cheque_grid" class="display"  cellspacing="0" width="100%" >
	     <thead>
	        <tr>
              <th>Item Name</th>
              <th>Type</th>
              <th>Chemical Name</th>
              <th >Mfgr</th>
              <th>Batch</th>
              <th>Expiry</th>
              <th>Qty</th>
              <th>Reorder</th>
              <th>CR</th>
              <th>SR</th>
              <th>MRP</th>
              <th>Cost</th>
	       </tr>
	    </thead>
	    <tfoot>
	       <tr>
              <th>Item Name</th>
              <th>Type</th>
              <th>Chemical Name</th>
              <th >Mfgr</th>
              <th>Batch</th>
              <th>Expiry</th>
              <th>Qty</th>
              <th>Reorder</th>
              <th>CR</th>
              <th>SR</th>
              <th>MRP</th>
              <th>Cost</th>
             </tr>
	</tfoot>
	</table>
  <!------------------------------------------------------------------------------------------------------>  
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#cheque_grid').DataTable({
					 "order": [0,'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": true, "targets": 11 }],
					"sAjaxSource": "godown_counter_stock_grid.php"
				});
				
		  		$('#cheque_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#cheque_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
		});
   </script>
<!------------------------------------------------------------------------------------------------------>  
	</td>
	</tr>
	</table>
<?php
}
?>
<?php 
if(isset($_POST['show']))
{ 
	 $data_qry = "SELECT product_index,batch_id,expiry_date,sel_price,cr,mrp,quantity,sel_price,stock_godown_m_index
	             FROM godown.stock_godown_m ";
 /***************************************************************************************/ 
				 
  if( $counter_index !=0) ////case of godown
  {
     
	    $data_qry.= " where  stock_godown_m_index IN (SELECT  stock_godown_m_index from godown.stock_godown_d 
			        where counter_index =$counter_index)";
		 $grid_query.=" where  stock_godown_m_index IN (SELECT  stock_godown_m_index from godown.stock_godown_d 
			        where counter_index =$counter_index)";		
  }
 /***************************************************************************************/ 
  if($select_field)
  {
  		if($select_field==2)
		{
		  $data_qry.="  AND product_index in(select product_index from parameter.product_m WHERE lower(description) like 
		                 lower('$key_wrd%' ))";
		  $grid_query.="  AND product_index in(select product_index from parameter.product_m WHERE lower(description) like 
		                 lower('$key_wrd%' ))";			 
		}
		else if($select_field==3)
		{
			$data_qry.="  AND product_index in(select product_index from parameter.product_m WHERE lower(ptype) 
			               like lower('$key_wrd%' )) ";
			$grid_query.="  AND product_index in(select product_index from parameter.product_m WHERE lower(ptype) 
			               like lower('$key_wrd%' )) ";			   			  
		}
		else if($select_field==4)
		{
			$data_qry.="  AND product_index in(select product_index from parameter.product_m WHERE lower(chemical_name) 
			               like lower('$key_wrd%' )) ";
			$grid_query.="  AND product_index in(select product_index from parameter.product_m WHERE lower(chemical_name) 
			               like lower('$key_wrd%' )) ";			   
		}
		else if($select_field==5)
		{
		   $data_qry.="  AND product_index in(select product_index from parameter.product_m WHERE
		      comp_index IN (select comp_index from parameter.company_m WHERE lower(company_name) 
			  like lower('$key_wrd%' )))";
			  
		   $grid_query.="  AND product_index in(select product_index from parameter.product_m WHERE
		      comp_index IN (select comp_index from parameter.company_m WHERE lower(company_name) 
			  like lower('$key_wrd%' )))";  
		}
		else if($select_field==6)
		{
			$data_qry.="  AND  batch_id  lower(batch_id) like lower('$key_wrd%')";
			$grid_query.="  AND  batch_id  lower(batch_id) like lower('$key_wrd%')";
		}
		else if($select_field==7)
		{
			$data_qry.=" AND  to_char(expiry_date,'mm/yyyy')  like lower('$key_wrd%')";
			$grid_query.=" AND  to_char(expiry_date,'mm/yyyy')  like lower('$key_wrd%')";
		}
  }
/***************************************************************************************/ 
   //echo $data_qry;
  //echo $grid_query;
  $_SESSION['main_qry'] =$data_qry;
  $_SESSION['grid_qry'] =$grid_query;
}
?>
</body>
</html>