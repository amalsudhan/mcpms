
<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
$conn= dbconnect();
/**************************************************************/
$i=0;

   	if(isset($_SESSION['BalRows'])) $_SESSION['BalRows']=$_SESSION['mybalrows'];
    $gloSortBy=isset($_REQUEST['SortBy']) && $_REQUEST['SortBy'] ? $_REQUEST['SortBy'] : "";
	$gloOrd=isset($_REQUEST['ord']) && $_REQUEST['ord'] ? $_REQUEST['ord'] : "";
	
	if($gloSortBy && $gloOrd)
	{
		unset($_SESSION['SOffset']);
		unset($_SESSION['BalRows']);
		unset($_SESSION['STotRows']);
		unset($_SESSION['mysec']);
		unset($_SESSION['mybalrows']);
	}
	
    $FirstVal=isset($_REQUEST['txtEntVal']) && $_REQUEST['txtEntVal'] ? $_REQUEST['txtEntVal'] : 0;//For Pagination
	$GgloSel=isset($_REQUEST['gloSel']) && $_REQUEST['gloSel'] ? $_REQUEST['gloSel'] : "";//For Pagination
	$Lmt=100;//For Pagination

	if($gloSortBy && $gloOrd) 
	{
		$_SESSION['OffDet_OrderBy']=$gloSortBy;
		$_SESSION['OffDet_Ord']=$gloOrd;
		if($gloSortBy==$_SESSION['OffDet_preOrdBy'])
		{
			if($_SESSION['OffDet_preOrd']=="asc") $_SESSION['OffDet_Ord']="desc";
			else $_SESSION['OffDet_Ord']="asc";
		}
	}











 $counter_index  = isset($_POST["cmb_stock"]) && $_POST["cmb_stock"] ? $_POST["cmb_stock"] : 0 ;
 if($counter_index)
 $_SESSION['co'] =$counter_index ;

 //$_SESSION['counter_no'] =$counter_index;
$fields_qry = "select counter_index, counter_id,counter_name, status from parameter.counter_m ";
if($counter_index )
$fields_qry .= "  where counter_index = $counter_index ";
$fields_qry .= " order by  status,counter_name  asc";

$_SESSION['fields_qry'] = $fields_qry;
$select_field =  isset($_POST['cmb_search_item'] ) && $_POST['cmb_search_item'] ? trim($_POST['cmb_search_item']) : 0;
$key_wrd =  isset($_POST['txt_keyword'] ) && $_POST['txt_keyword'] ? test_input($_POST['txt_keyword']) : "";
//echo $fields_qry;

?>

<!doctype html>
<html >
	<head>
		<title>MCPMS</title>
		<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
		<link type="text/css"  rel="stylesheet" href="../css/mcpmsstyle.css">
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
</form>
<br><br>
<div style="width:100% " align="right"><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
onClick="go_pdf(<?php echo $counter_index?>);">&nbsp;
<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel(<?php echo $counter_index?>);">&nbsp;&nbsp;</div>

  <?php 
  if($counter_index )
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
							sel_price,cr, mrp";
							
							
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
				
		} 
							//echo $data_qry;
							$_SESSION['main_qry'] = $data_qry;
							 $TotalRows=pg_num_rows(pg_query($conn,$data_qry));//gi
							$_SESSION['STotRows']=$TotalRows;//gi
							if(!isset($_SESSION['BalRows'])) $_SESSION['BalRows']=$TotalRows;//gi
                    		setOffSetAndBalanceRows4Off($GgloSel,$FirstVal,$Lmt,$Lmt,$TotalRows);//gi
							if($_SESSION['OffDet_OrderBy']) $_SESSION['OffDet_preOrdBy']=$_SESSION['OffDet_OrderBy'];//gi
							if($_SESSION['OffDet_Ord']) $_SESSION['OffDet_preOrd']=$_SESSION['OffDet_Ord'];//gi
							
						    $data_qry=$data_qry."order by product_index,expiry_date"." offset ".$_SESSION['SOffset']." limit $Lmt ";	
							//echo $data_qry;
							$rslt = pg_query($data_qry);
							$_SESSION['STotRows']=$TotalRows;//gi
							$FColor="#000000";//gi
		                    $SlNo=$_SESSION['SOffset']+1;//gi
							
if($TotalRows)
{	?>							
<table  border="1" cellpadding="1" width="100%" class ="search_result_tbl"  style="border-collapse:collapse" align="center">
  <caption >
  <h2>
  Search Result</h2>
  </caption>
  <tr>
			<th colspan="22" bgcolor="#004080" align="left">
			<?php
				displayRptButtons4Off($_SESSION['SOffset'],$TotalRows,$_SESSION['BalRows'],$_SESSION['STotRows'],"godown_current_stock.php",$FColor,$Lmt,$offtype);
			?>
			</th>
		</tr>
		
  <tr  class ="search_result_tbl" >
  	  <th width="6%" scope="col">SL.No.</th>
    <th width="18%" scope="col">Item Name</th>
    <th width="4%" scope="col">Type</th>
    <th width="20%" scope="col">Chemical</th>
    <th width="11%" scope="col">Mfgr</th>
    <th width="5%" scope="col">Batch</th>
    <th width="6%" scope="col">Expiry</th>
	<?php if($counter_index){?>
    <th width="4%" scope="col">Qty</th>
    <th width="7%" scope="col">Reorder</th>
	<?php }
			else {
			$dis_fields = pg_query($conn,$fields_qry);
			while($row2 = pg_fetch_object($dis_fields))
					{?>
    <th width="4%" scope="col"><?php echo $row2 -> counter_name ;?></th>
	<?php }
	pg_free_result( $dis_fields); ?>
	<th width="4%" scope="col">Total</th>
	<th width="10%" scope="col">Gdn.Re.Ord.</th>
	<th width="11%" scope="col">Count.Re.Ord.</th>
	<?php }?>
    <th width="4%" scope="col">CR</th>
    <th width="4%" scope="col">SR</th>
    <th width="4%" scope="col">MRP</th>
    <th width="5%" scope="col">Cost</th>
  </tr>
  <?php							
							//$sl =0;
if(pg_num_rows($rslt))
{
		while($rslt_row = pg_fetch_object($rslt))
		{
				$product = $rslt_row -> product;
				$ptype = $rslt_row -> ptype;
				$chemical_name = $rslt_row -> chemical_name;
				$comp_index = $rslt_row -> comp_index;
				$comp_name = getAfield($conn,"company_name","parameter.company_m","where comp_index = $comp_index ");
				$batch_id = $rslt_row -> batch_id;
				$expiry_date = getdisplayexpiry($rslt_row -> expiry_date);
				 $sel_price = round($rslt_row -> sel_price);
				$cr = round($rslt_row -> cr);
				$mrp = round($rslt_row -> mrp);
				
		
				
		  ?>
		  <tr>
		  <td scope="col"><?php echo ++$sl;?></td>
			<td scope="col"><?php echo $product;?></td>
			<td scope="col"><?php echo $ptype; ?></td>
			<td scope="col"><?php echo $chemical_name;?></td>
			<td scope="col"><?php echo $comp_name;?></td>
			<td scope="col"><?php echo $batch_id;?></td>
			<td scope="col"><?php echo $expiry_date;?></td>
					<?php 
			if($counter_index)
			{
					if($counter_index == 1)
					{
							$quantity = $rslt_row -> quantity;
							$reorder= $rslt_row -> reorder_godown;
					}
					else
					{
							$quantity = $rslt_row -> counter_quantity;
							$reorder= $rslt_row -> reorder_counter;
					}
					$actual_qty =$quantity; ?>
					<td scope="col"><?php echo $quantity;?></td>
					<td scope="col"><?php echo $reorder;?></td>
					<?php 
			}
			else 
			{
					
					$dis_fields = pg_query($conn,$fields_qry);
					while($row4 = pg_fetch_object($dis_fields))
					{
							 $counter_id =strtolower( $row4 -> counter_id );
							 $counter_qty=$rslt_row -> $counter_id ;
							?>
							<td scope="col"><?php if($counter_qty)echo $counter_qty ; else echo "0";?></td>
							<?php 
					}
					pg_free_result( $dis_fields); 
					$tot_quantity =$rslt_row -> tot_quantity; 
					 $actual_qty = $tot_quantity;
					$reorder_godown =$rslt_row -> reorder_godown;
					$reorder_counter =$rslt_row -> reorder_counter;
					?>
					<td scope="col"><?php echo $tot_quantity;?></td>
					<td scope="col"><?php echo $reorder_godown;?></td>
					<td scope="col"><?php echo $reorder_counter;?></td><?php 
			}
			 $cost = $actual_qty * $sel_price;?>
			<td scope="col"><?php echo $cr;?></td>
			<td scope="col"><?php echo $sel_price;?></td>
			<td scope="col"><?php echo $mrp;?></td>
			<td scope="col"><?php echo $cost;?></td>
		  </tr><?php }
 }
  else
  {?>
  <tr><td colspan ="50" align="center">Nothing to Display</td></tr><?php 
  		
  }
}  
  
  
	function setOffSetAndBalanceRows4Off($GgloSel,$FirstCase,$Lmt,$RecLmt,$TotalRows)
	{
		if($GgloSel=="pre")
		{	
			$_SESSION['SOffset']-=$Lmt;
			$_SESSION['BalRows']+=$Lmt;
			
			if($_SESSION['SOffset']<0)
			{
				$_SESSION['SOffset']=0;
				$_SESSION['BalRows']=$_SESSION['STotRows'];
			}
		}
		else if($GgloSel=="next")
		{	
			$cuoffset=$_SESSION['SOffset']+1;
			
			if($cuoffset==$FirstCase)
			{	
				if(isset($_SESSION['BalRows']) && $_SESSION['BalRows'])
				{	
					if($_SESSION['BalRows']>$Lmt)
					{		
						$_SESSION['SOffset']+=$Lmt;
						$_SESSION['BalRows']-=$Lmt;
					}
					else
					{
						$_SESSION['SOffset']+=$_SESSION['BalRows'];
						$_SESSION['BalRows']=0;
					}
				}
				//else msgprint("IN 1st ELSE");
			}
			else
			{
				if($FirstCase)  
				{
					if($FirstCase<=$Lmt)
					{
						$_SESSION['SOffset']=0;
						$_SESSION['BalRows']=$_SESSION['STotRows'];
					}
					else
					{
						$_SESSION['SOffset']=$FirstCase-1;
						$_SESSION['BalRows']=$_SESSION['STotRows']-$_SESSION['SOffset'];
					}
				}
				//else msgprint("IN 2nd ELSE");
			}
		}
		else if($GgloSel=="first")
		{
			$_SESSION['SOffset']=0;
			$_SESSION['BalRows']=$_SESSION['STotRows'];
		}
		else if($GgloSel=="last")
		{
			if($TotalRows>$Lmt)
				$_SESSION['SOffset']=$TotalRows-$Lmt;
			else $_SESSION['SOffset']=0;
			$_SESSION['BalRows']=0;
		}
		else $_SESSION['SOffset']=0;
		
		$_SESSION['mysec']=$_SESSION['SOffset'];
		$_SESSION['mybalrows']=$_SESSION['BalRows'];
	}
  
  
  function displayRptButtons4Off($secOffset,$TotalRows,$secBalRows,$secTotRows,$spage,$FColor,$Lmt,$OffType)
	{
		if($TotalRows)
		{
		
		    //echo $TotalRows;//10
			$blnctotal=$secOffset+$secBalRows;//0
			
			$sval="next";
			$fromnum=$secOffset+1;//1
			$tonum=$fromnum+$Lmt-1;//5
			if($tonum>$TotalRows) $tonum=$TotalRows;
			print("<table border='0' width='100%' cellpadding='0' cellspacing='0'>");
			print("<tr>");
			print("<td align='left' width='10%' valign='middle' height='30' nowrap>&nbsp;&nbsp;");
			print("<a href=\"$spage?gloSel=first&cbooffcat=$OffType\" title='First'>");
			print("<font color='$FColor'>");
			print("<img src='../images/first.gif' border='0'title='First'/>");
			print("</font></a>&nbsp;&nbsp;");
			if($secBalRows==$secTotRows)
			{
				print("<font color='$FColor'>");
				print("<img src='../images/previous.gif' border='0' title='Previous'/>");
				print("</font>&nbsp;&nbsp;");
			}
			else
			{
				print("<a href=\"$spage?gloSel=pre&cbooffcat=$OffType\">");
				print("<font color='$FColor'>");
				print("<img src='../images/previous.gif' border='0' title='Previous'/>");
				print("</font></a>&nbsp;&nbsp;");
			}
			print("</td>");
			print("<td align='left' width='20%' valign='middle' nowrap nowrap>");
			print("<input type='text' name='txtEntVal' id='txtEntVal' class='smalltxt' ");
			print(" onKeyPress='return Numeric(event)' maxlength='10' ");
			print("value='$fromnum'/>&nbsp;");
			print("<font color='$FColor'>&nbsp;to <strong>$tonum</strong>");
			print(" of <strong>&nbsp;$TotalRows</strong> &nbsp;&nbsp;</font>");
			print("<input type=\"hidden\" name=\"hidTotDisp\" id=\"hidTotDisp\" value=\"$tonum\"/></td>");
			print("<td align='left' width='70%' valign='middle' nowrap>");
			print("<font color='$FColor'>");
			print("<img src='../images/next.gif' border='0' class='btncur' title='Next' ");
			
			print("onClick=\"sbtForm('$spage','$sval',$TotalRows)\"");
			
			print("/>");
			print("</font>");
			print("&nbsp;&nbsp;<a href=\"$spage?gloSel=last&cbooffcat=$OffType\">");//,
			print("<font color='$FColor'>");
			print("<img src='../images/last.gif' border='0' title='Last'/>");
			print("</font></a>");
			print("</td>");
			
			print("</tr>");
			print("</table>");
		} else print("&nbsp;");
	}
?>
</table>

</body>

</html>