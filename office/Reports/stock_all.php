<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../System/headermaster.php");
	include("../js/snccjsfns.js");
	 $SlNo=0;//gi
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	//echo $CurUsId;
	
	$UsrOffiId=$_SESSION['office_type'];
	// echo "hii".$UsrOffiId;
	$Crate_permission=0;
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	if($UsrOffiId==1 || $UsrOffiId==2 ||$UsrOffiId==5 ||$UsrOffiId==10 || $UsrOffiId==100)
	{
		$Crate_permission=1;
	}
	else
	{
		$Crate_permission=0;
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
/*************************************************************************************************************/

 $counter_index  = isset($_POST["cmb_stock"]) && $_POST["cmb_stock"] ? $_POST["cmb_stock"] : 0 ;
 if($counter_index)
 $_SESSION['co'] =$counter_index ;
/*************************************************************************************************************/
$fields_qry = "select counter_short,counter_index from parameter.counter_short ";
if($counter_index )
$fields_qry .= "  where counter_index  in (select counter_index from parameter.counter_m where counter_index=$counter_index) ";
$fields_qry .= " order by  counter_index asc";

$_SESSION['fields_qry'] = $fields_qry;
$select_field =  isset($_POST['cmb_search_item'] ) && $_POST['cmb_search_item'] ? trim($_POST['cmb_search_item']) : 0;
$key_wrd =  isset($_POST['txt_keyword'] ) && $_POST['txt_keyword'] ? test_input($_POST['txt_keyword']) : "";

$ptype =  isset($_POST['txt_type_value'] ) && $_POST['txt_type_value'] ? test_input($_POST['txt_type_value']) : "";
$comp_id =  isset($_POST['txt_comp_value'] ) && $_POST['txt_comp_value'] ? test_input($_POST['txt_comp_value']) : "";
//$_SESSION['select_field'] = $select_field;
//$_SESSION['key_wrd'] = $key_wrd;
//echo $fields_qry;

/*************************************************************************************************************/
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
		function go_pdf(id)
		{
			window.open ('stock_all_pdf.php?counter_type='+id);
		}
		/*************************************************************************************************************/

		function go_excel(id)
		{
		var serch_val=document.getElementById("cmb_search_item").value ;
		var keywrd=document.getElementById("txt_keyword").value ;
		var CRate_permission=document.getElementById("CRate_permission").value ;
		window.open ('stock_all_excel.php?=counter_index'+id+'&keywrd='+keywrd+'&search_val='+serch_val+'&CRate_permission='+CRate_permission);
		}
		/*************************************************************************************************************/

		 function type_autocomplete()
	     {
				  
				  $(function()
				   {
					 $( "#txt_keyword" ).autocomplete({
					 source: function(request, response) {
					 $.getJSON
					 (

						"Select_type.php",
						{ term:request.term, type:$('#cmb_search_item').val() }, 
						 response
						);
					},
					minLength: 0
				});
			});
		  }
		/*************************************************************************************************************/
  
		function split_company(value)
		{
			var split_value=value.split('***');
			document.getElementById("txt_keyword").value=split_value[0];
			var a=document.getElementById("txt_type_value").value=split_value[1];
			  var b=document.getElementById("txt_comp_value").value=split_value[2];
			 // alert(a);
			  //alert(b);
		}
		/*************************************************************************************************************/
		function split_product(value)
		{
		  var split_value=value.split('**');
		  document.getElementById("txt_keyword").value=split_value[0];
		  /*var a=document.getElementById("txt_type_value").value=split_value[1];
		  var b=document.getElementById("txt_comp_value").value=split_value[2];
		  alert(a);
		  alert(b);*/
		}
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='stock_all.php';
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
	<table  class="tb_main1m" width="90%" cellpadding="3" cellspacing="3" border="0" align="center">
		 <tr class="headerrow"><td colspan="3">Current Stock Details</td></tr>
          <!-------------------------------------------------------------------------------->
           <tr>
               <td width="2%">&nbsp;</td>
             <td width="96%" class="labels">	<fieldset class="fieldsetnew1"  >
   			 	 <table width = "89%">
    			   <tr>
                     <td colspan="2"><legend>Search </legend></td>
            </tr>
          <!-------------------------------------------------------------------------------->
                  <tr>
                     <td class="fontlabel">Stock at</td>
                      <td><select name="cmb_stock"  class="combo_small"  id="cmb_stock"  onChange="submit(this);">
                        <option value="0">All</option>
                         </select></td>
                 </tr>
        <!-------------------------------------------------------------------------------->
        <tr>
           <td width="29%" class="fontlabel">Search By </td>
              <td width="71%"><select name="cmb_search_item" class="combo_small" id="cmb_search_item">
		
		  	 <option value="0" <?php if($select_field == 0) print ("selected"); ?>>Select</option>
             <option value="2" <?php if($select_field == 2) print ("selected"); ?>>Item Name</option>
             <option value="3" <?php if($select_field == 3) print ("selected"); ?>>Type</option>
             <option value="4" <?php if($select_field == 4) print ("selected"); ?>>Chemical</option>
             <option value="5" <?php if($select_field == 5) print ("selected"); ?>>Company</option>
	         </select></td>
      </tr>
      <!-------------------------------------------------------------------------------->
      <tr>
        <td class="fontlabel">Keyword to find </td>
        <td><input name="txt_keyword" type="search" class="txtbox" id="txt_keyword"  style="width:300px; "
             value="<?php echo $key_wrd;?>"  onKeyPress="type_autocomplete();" onChange="split_company(this.value);"
             onBlur="split_product(this.value);"/>
			 <input type="hidden" name="txt_type_value" id="txt_type_value" value="<?php if($ptype) echo $ptype; ?>" class="txtboxlarge1">
			 <input type="hidden" name="txt_comp_value" id="txt_comp_value" value="<?php if($comp_id) echo $comp_id; ?>" class="txtboxlarge1">
			 <input type="hidden" name="CRate_permission" id="CRate_permission" value="<?php echo $Crate_permission; ?>" class="txtboxlarge1">
			 
           <!-- <input type="image" src="../images/search.png" id= "btn_search" name="btn_search" alt="Submit Form" width="20" height="20" />-->
        </td>
      </tr>
     <!-------------------------------------------------------------------------------->
      <tr>
        <td>&nbsp;</td>
        <td><input type="submit" name="butn_show" id="butn_show" class="button1m" value="Show" >
          <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();">          </td>
      </tr>
       <!-------------------------------------------------------------------------------->
    </table>
    </fieldset></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  
  <td class="labels"><fieldset class="fieldsetnew">
	<table width="100%">
		<tr>
			
			<td colspan="2" ><legend>Stock Details</legend></td>
			<td>
		     <img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel(<?php echo $counter_index?>);"></td>
		</tr>

		<?php
		if(isset($_POST['butn_show']))
		{
		?>
		<?php
		}
		?>
		<tr>
		<td colspan="22">
		<table  border="1" cellpadding="1" width="1400">
	<tr bgcolor="#CC9999">
  	<td width="48" class="tdtr1">S.No.</td>
    <td width="276" class="tdtr1">Item Name</td>
    <td width="93" class="tdtr1">Type</td>
    <td width="187" class="tdtr1">Chemical</td>
    <td width="93" class="tdtr1">Mfgr</td>
    <td width="94" class="tdtr1">Batch</td>
    <td width="94" class="tdtr1">Expiry</td>
    <?php
		if(!$counter_index)
		{
			$dis_fields = pg_query($conn,$fields_qry);
			while($row2 = pg_fetch_object($dis_fields))
			{
	?>
    <td width="52" class="tdtr1" align="center"><?php echo $row2 -> counter_short ;?></td>	
	<?php
		   }///while
		   pg_free_result( $dis_fields);
    ?>
	<td width="70" class="tdtr1">Total</td>
	<td width="72" class="tdtr1">G.R.Ord.</td>
	<td width="73" class="tdtr1">C.Re.Ord.</td>
	<?php 
	}
	?>
	<?php 
	if($Crate_permission==1)
	{
	?>
    <td width="70" class="tdtr1">CR</td>
    <?php
	}
	?>
    <td width="69" class="tdtr1">SR</td>
    <td width="26" class="tdtr1">MRP</td>
    <td width="26" class="tdtr1">GST</td>
  </tr>
  </table>
<?php
if(isset($_POST['butn_show']))
{
?>
<!--<div id="disp" style="overflow-y:scroll; height:300; width:100%; background-color:#ffffff">-->
<div id="disp" style="overflow-y:scroll; height:300; width:1450px; background-color:#ffffff">
<table width="1413"  border="1" cellpadding="2" >
<?php
if(!$counter_index )
  {
    $data_qry = "SELECT  distinct product_index,batch_id, expiry_date,sel_price,packet,cr, mrp FROM godown.stock_godown_m   ";
  }
  if($select_field)
  {
	switch($select_field)
	{
	 case "2" :
		{ 
		
		if($ptype=='')
		{
		//echo "haii";
		$data_qry.="where product_index in(select product_index from parameter.product_m where lower(description) like lower('$key_wrd') and comp_id='$comp_id')";
		}
		else
		{
		$data_qry.="where product_index in(select product_index from parameter.product_m where lower(description) like lower('$key_wrd') and ptype='$ptype' and comp_id='$comp_id')";
		
		}
	   break;
	 }
	 case "3" :
	 {
		$data_qry.="where product_index in(select product_index from parameter.product_m where lower(ptype) like lower('$key_wrd'))";
					break;
	 }
	 case "4" :
	 {
	
	  $data_qry.="where product_index in(select product_index from parameter.product_m where lower(chemical_name) like lower('$key_wrd'))";
							break;
	 }
	 /*case "5" :
	 {
		$data_qry .="  where product_index in(select product_index from parameter.product_m where comp_index in 
		           (select comp_index from parameter.company_m where lower(comp_id) like lower('$key_wrd' ))) ";
		break;
	 }*/
	 case "5" :
	 {
		$data_qry="SELECT 
product_index,
case when product_index is not null then (select description from parameter.product_m as a where a.product_index=godown.stock_godown_m.product_index)end as product,
batch_id, expiry_date,sel_price,packet,cr, mrp FROM  godown.stock_godown_m where product_index in(select product_index from parameter.product_m where comp_index in
 (select comp_index from parameter.company_m where lower(comp_id) like lower('$key_wrd' ) ) ) order by product";
        $flag=5;
		break;
	 }
	 
	 default : break;
	}//switch
  } //select field
	
	
	//echo $TotalRows=pg_num_rows(pg_query($conn,$data_qry));//gi
	
    if($flag!=5)
	{
    $data_qry=$data_qry."order by product_index,expiry_date";
	}
	
	//echo $data_qry;
	$_SESSION['main_qry'] = $data_qry;
	$rslt = pg_query($conn,$data_qry);
	 $TotalRows=pg_num_rows($rslt );
	
/******************************************************************************************************/		                    
if($TotalRows)
{
?>


 <?php							
 if(pg_num_rows($rslt))
 {
       //gi
		 $slNo=1;
		while($rslt_row = pg_fetch_object($rslt))
		{	
			$product_index=$rslt_row -> product_index;
			$batch_id = trim($rslt_row -> batch_id);
			 $batch_idnew= wordwrap($batch_id,5, "\n", true);
			$sel_price = $rslt_row -> sel_price;
			$packet = $rslt_row -> packet;
			$new_sel_price=$sel_price/$packet ;
			 $expiry_date1= $rslt_row -> expiry_date;
		    $expiry_date = getdisplayexpiry($rslt_row -> expiry_date);
		    if(!$counter_index)
			{
				$total=0;
				$dis_fields = pg_query($conn,$fields_qry);
				 $str="";
				while($row4 = pg_fetch_object($dis_fields))
				{   
				  
				   $counter_id=strtolower( $row4 ->counter_id );
				   $cindex=$row4 ->counter_index;
				   if($cindex==1)
				   {
					 $counter_qty=getAfield($conn,"sum(quantity)","godown.stock_godown_m","where product_index ='$product_index' and 
					 batch_id='$batch_id' and expiry_date='$expiry_date1'  and sel_price='$sel_price' ");
					 if(!$counter_qty)$counter_qty=0; 
					  $total=$total+$counter_qty;
				   }
				   else
				   {
					 $counter_qty=getAfield($conn,"sum(counter_quantity-sales_quantity)","godown.stock_godown_d",
					 "where counter_index =$cindex and stock_godown_m_index  IN( select stock_godown_m_index from  
					 godown.stock_godown_m  where product_index ='$product_index' and 
					 batch_id='$batch_id'  and expiry_date='$expiry_date1'  and sel_price='$sel_price' )"); 
					 if(!$counter_qty)$counter_qty=0;
					  $total=$total+$counter_qty;
				   }
				  
					  $str.="<td width='57' class='tdtr1'>$counter_qty</td>";
				  
				}//while
				
				pg_free_result( $dis_fields); 
				if( $total>0)
				{
				
				  $sql=pg_query($conn," select * from parameter.product_m where  product_index='$product_index'");
				  $re=pg_fetch_object($sql);
				  
				  $product=$re->description;
				   $productnew= wordwrap($product, 8, "\n", true);
				  $ptype = $re -> ptype;
				 $chemical_name1 = $re -> chemical_name;
				  $chemical_name= wordwrap($chemical_name1, 8, "\n", true);
				  $comp_index = $re -> comp_index;
				  $comp_name = getAfield($conn,"comp_id","parameter.company_m","where comp_index = $comp_index ");
				  $reorder_godown =$re ->reorder_godown;
				  $reorder_counter =$re ->reorder_counter;
				  $gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' " );	
				  $sel_price = $rslt_row -> sel_price;
				  $sel_price_gst1= $sel_price+( $sel_price * $gst_rate/100);
				  $sel_price_gst=round($sel_price_gst1,2);
				  $cr = round(($rslt_row -> cr),2);
				  $mrp = $rslt_row -> mrp;
				if($color=="#e6ffee")
						$color="#e0ebeb";
					else
						$color="#e6ffee";
				
          ?>  
					
                   <tr bgcolor="<?php echo $color ?>">
                    <td class="tdtr1" width="57"><?php echo $slNo;?></td>
			        <td class="tdtr1" width="273"><?php   echo "$productnew\n";?></td>
			        <td class="tdtr1" width="88"><?php echo $ptype; ?></td>
			        <td class="tdtr1" width="186"><?php echo "$chemical_name\n";?></td>
			        <td class="tdtr1" width="90"><?php echo $comp_name;?></td>
			        <td class="tdtr1" width="101"><?php echo "$batch_idnew\n";?></td>
			        <td class="tdtr1" width="87"><?php echo $expiry_date;?></td>
					<?php  echo $str; ?>
                 	
				    <td class="tdtr1" width="80"><?php echo $total;?></td>
					<td class="tdtr1" width="105"><?php echo $reorder_godown;?></td>
					<td class="tdtr1" width="73"><?php echo $reorder_counter;?></td>
					<?php
					if($Crate_permission==1)
					{
					?>
                    <td class="tdtr1" width="72"><?php echo $cr;?></td>
                    <?php
                	}
                	?>
			        <td class="tdtr1" width="45"><?php echo $sel_price_gst;?></td>
			        <td class="tdtr1" width="48"><?php echo $mrp;?></td>
			        <td class="tdtr1" width="48"><?php echo $gst_rate;?></td>
              </tr>
<?php 
 $slNo++;
	}
  }
 
}//while
}
  else
  {?>
  <tr><td colspan ="50" align="center">Nothing to Display</td></tr><?php 
  }
}  
}
			?>
			</table>
			</div>
			</td>
		</tr>
		</table>
     </fieldset></td>
    <td colspan="2"></td>
  	</tr>
		
	  </table>
		
	</form>
</body>
</html>