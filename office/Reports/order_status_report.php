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
/*********************************************************************************/	
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
	}
	
	 //$counter_indx=8;
	 $rad_sel=isset($_POST['rad_wise']) && trim($_POST['rad_wise'] )? $_POST['rad_wise'] :1;
	 $sel_list=isset($_POST['sel_list']) && trim($_POST['sel_list'] )? $_POST['sel_list'] :1;
	 
	 $date1=isset($_POST['dated_from']) && htmlentities(pg_escape_string(trim($_POST['dated_from'] )))? $_POST['dated_from'] :'';
	 if($date1)$db_from=getdbdate($date1);
	 $date2=isset($_POST['dated_to']) && htmlentities(pg_escape_string(trim($_POST['dated_to'])))? $_POST['dated_to'] :'';
	 if($date2)$db_to=getdbdate($date2);
	
	
	if(isset($_POST['butn_show']))
	{
	  $manufacture_name=isset($_POST['txt_manufacture']) && trim($_POST['txt_manufacture'] )? $_POST['txt_manufacture'] :'';
	  
	    $order_value=isset($_POST['txt_order']) && trim($_POST['txt_order'] )? $_POST['txt_order'] :'';
		$prdct_name=isset($_POST['txt_prdct']) && trim($_POST['txt_prdct'] )? $_POST['txt_prdct'] :'';
		$mfgr=isset($_POST['txt_mfr']) && trim($_POST['txt_mfr'] )? $_POST['txt_mfr'] :'';
		$cmpany_name=isset($_POST['txt_cmpany_nam']) && trim($_POST['txt_cmpany_nam'] )? $_POST['txt_cmpany_nam'] :'';
		$company_name=getAfield($conn,"company_name","parameter.company_m","where comp_id='$cmpany_name'");
		$distributor=isset($_POST['txt_value']) && trim($_POST['txt_value'] )? $_POST['txt_value'] :'';
		$distributor_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_id='$distributor'");
	 	$order_value=trim($order_value);
	 	$prdct_name=trim($prdct_name);
		$mfgr=trim($mfgr);
		$cmpany_name=trim($cmpany_name);
		$distributor=trim($distributor);
		
		$sup_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index in (select supplier_index from godown.godown_order_m where order_id='$order_value' ) ");
		
		
		if($rad_sel==1)
		{
			$title="Order Wise Report  ";
			if($date1 && $date2)
	        {
		       $title.=" From    $date1   To   $date2 ";
            }
	        elseif($date1)
			 {
					$title.="  From $db_from ";
					
			 }
			if($order_value)
			{
			  $title.="   Order Id:  $order_value  Suppllier:    $sup_name"; 
			  
			}
			if($sel_list==1)
			$title.=" Listing All Orders";
			else
			if($sel_list==2)
			$title.=" Listing Pending Orders";
			else
			if($sel_list==3)
			$title.=" Listing Delivered Orders";
		}
		else if($rad_sel==2)
		{
			$title="Product Wise Report  ";
			if($date1 && $date2)
	        {
		       $title.=" From    $date1   To   $date2 ";
            }
	        elseif($date1)
			 {
					$title.="  From $db_from ";
					
			 }
			 if($prdct_name)
			 {
			 	$title.="     Product name:   $prdct_name ";
			 }
			if($sel_list==1)
			$title.=" Listing All Orders";
			else
			if($sel_list==2)
			$title.=" Listing Pending Orders";
			else
			if($sel_list==3)
			$title.=" Listing Delivered Orders";
		}
		else if($rad_sel==3)
		{
			$title="Company Wise Report  ";
			if($date1 && $date2)
	        {
		       $title.=" From    $date1   To   $date2 ";
            }
	        elseif($date1)
			 {
					$title.="  From $db_from ";
					
			 }
			 if($cmpany_name)
			 {
			 	$title.="     Company  Name :  $company_name";
			 
			 }
			if($sel_list==1)
			$title.=" Listing All Orders";
			else
			if($sel_list==2)
			$title.=" Listing Pending Orders";
			else
			if($sel_list==3)
			$title.=" Listing Delivered Orders";
		}
		else if($rad_sel==4)
		{
			$title="Distributor Wise Report  ";
			if($date1 && $date2)
	        {
		       $title.=" From    $date1   To   $date2 ";
            }
	        elseif($date1)
			 {
					$title.="   From $db_from ";
					
			 }
			 if($distributor)
			 {
			 	$title.="     Distributor Name:    $distributor_name   ";
			 }
			if($sel_list==1)
			$title.=" Listing All Orders";
			else
			if($sel_list==2)
			$title.=" Listing Pending Orders";
			else
			if($sel_list==3)
			$title.=" Listing Delivered Orders";
		}
/*******************************************************************************************/
	    //echo $title_cnd_d;
		if($mode_sel)
		$_SESSION['mode_sel']=$mode_sel;
		if($search_by)
		$_SESSION['search_by']=$search_by;
		if($title)
		$_SESSION['title_order_rprt']=$title;
		if($search_value)
		$_SESSION['search_value1']=$search_value;
		$_SESSION['rprt_typ']=$rprt_typ;
	}
/*******************************************************************************************/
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
    <script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<script>
	
	   $(function(){
		$( "#txt_order" ).autocomplete({
		source: 'search_order.php',
		minLength: 1
		});
		
		$( "#txt_prdct" ).autocomplete({
		source: 'search_prdct_name.php',
		minLength: 1
		});
		
		$( "#txt_cmpany_nam" ).autocomplete({
		source: 'search_cmpany.php',
		minLength: 1
		});
		
		 $( "#txt_value" ).autocomplete({
			  source: 'searchdistributor.php',
			  minLength:0
	    });

	});
/********************************************************************************************************************/	
		function fullvalid( rad_sel)
		{
			if(rad_sel==2)
			{
			if(document.getElementById("txt_prdct").value=='' )
			{
			alert("Please Select Product");
			return false;
			}
			else
			return true;
			}
			else
			return true;
		}
/********************************************************************************************************************/	
		
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='order_status_report.php';
		}
/********************************************************************************************************************/	
		function go_pdf(radiosel)
		{
			if(radiosel==1)
			{
				window.open ('order_wise_pdf.php');
			}
			else
			if(radiosel==2)
			{
				window.open ('prodct_wise_pdf.php');
			}
			else if(radiosel==3 || radiosel==4)
			{
				window.open ('company_wise_pdf.php');
			}
		}
/********************************************************************************************************************/	
		function go_excel(radiosel)
		{
		 //  alert(radiosel);
			if(radiosel==1)
			{
				window.open ('order_wise_excel.php');
			}
			else
			if(radiosel==2)
			{
				window.open ('prodct_wise_excel.php');
			}
			else
			if(radiosel==3 || radiosel==4 )
			{
				window.open ('company_wise_excel.php');
			}
		}
		
/********************************************************************************************************************/	
	function split_supplier(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_value").value=split_value[0];
		}
		
		function split_company(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_cmpany_nam").value=split_value[0];
		}
		function split_product(value)
		{
		var split_value=value.split('**');
		document.getElementById("txt_prdct").value=split_value[0];
		document.getElementById("txt_mfr").value=split_value[2];
		//alert(split_value[2]);
		}
		function split_orderno(value)
		{
		  //alert(value);
		  //var manufacture=value;
		  
		var split_value=value.split('**');
		document.getElementById("txt_order").value=split_value[0];
		document.getElementById("txt_manufacture").value=split_value[1];
		
		}
		
	</script>
<!------------------------------------------------------------------------>	
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
<!------------------------------------------------------------------------>	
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
   <!------------------------------------------------------------------------>	
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>ORDER STATUS REPORT </b></td>
		</tr>
        <!------------------------------------------------------------------------>	

		<tr>
		  <td class="labels"><fieldset class="fieldsetnew">
		   <table width="100%">
			<tr>
		  		<td colspan="5" ><legend>Search</legend></td>
		 		 <td></td>
		  	</tr>
		    <tr>
              <td width="15%" align="left">&nbsp;</td>
              <td colspan="3">
			    <input type="radio" name="rad_wise" id="order" <?php if($rad_sel==1) { ?>checked <?php } ?>
                 onClick="submit(this.form);" value="1">Order Wise
			    <input type="radio" name="rad_wise" id="prdct" <?php if($rad_sel==2) { ?>checked <?php } ?> 
                onClick="submit(this.form);" value="2">Product Wise
			   <input type="radio" name="rad_wise" id="cmpany" <?php if($rad_sel==3) { ?>checked <?php } ?> 
               onClick="submit(this.form);" value="3">Company Wise	
              <input type="radio" name="rad_wise" id="distributor" <?php if($rad_sel==4) { ?>checked <?php } ?> 
               onClick="submit(this.form);" value="4">Distributor Wise			</td>
            <td></td>
			<td width="26%"></td>
		  </tr>
		    <tr>
		      <td align="left">&nbsp;</td>
		      <td colspan="3">&nbsp;</td>
		      <td></td>
		      <td></td>
	         </tr>
       <!------------------------------------------------------------------------>	
       <tr>
			 <td width="15%" align="left">&nbsp;</td>
		    <td align="left">From Date</td>
			 <td>:</td>
			 <td>
                <input type="text" name="dated_from" id="dated_from" 
                value="<?php if($date1) echo $date1; else  echo $curnt_date;?>" class="txtboxlarge1" onBlur="checkDate(this);" 
                autofocus="autofocus" maxlength="10">
                    <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
                    <script type="text/javascript">
                    Calendar.setup({
                    inputField : "dated_from",
                    ifFormat : "%d/%m/%Y",
                    button : "cal1"
                    }); 
                  </script>              </td>
			  <td width="0%"></td>
		    <td width="26%"></td>
		</tr>
   <!------------------------------------------------------------------------------------------------->
	    <tr>
			<td width="15%" align="left">&nbsp;</td>
			<td align="left">To Date</td>
			<td>:</td>
			<td><input type="text" name="dated_to" id="dated_to" value="<?php if($date2) echo $date2; else  echo $curnt_date;?>" 
                class="txtboxlarge1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
                <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal12"/>
                <script type="text/javascript">
				Calendar.setup({
				inputField : "dated_to",
				ifFormat : "%d/%m/%Y",
				button : "cal12"
				}); 
			  </script>            </td>
			<td width="0%"></td>
			<td width="26%"></td>
		</tr>
   <!------------------------------------------------------------------------------------------------->
		<?php
		if($rad_sel==1)
		{
		?>
		<tr>
			<td width="15%" align="left">&nbsp;</td>
			<td width="11%" align="left">Enter Order Id</td>
			<td width="3%">:</td>
			<td width="45%">
            <input type="text" name="txt_order" id="txt_order" value="<?php if($order_value) echo $order_value; ?>" class="txtboxlarge1" onChange="split_orderno(this.value);">            <input type="text" name="txt_manufacture" id="txt_manufacture" value="<?php if($manufacture_name) echo $manufacture_name; ?>" class="txtboxlarge1" >
			</td>
			<td width="0%"></td>
			<td width="26%"></td>
		</tr>
       <!------------------------------------------------------------------------>	
		<?php
		}
		else
		if($rad_sel==2)
		{
		?>
		<tr>
			<td width="15%" align="left">&nbsp;</td>
			<td align="left">Product Name<span class="mandatory">*</span></td>
			<td>:</td>
			<td>
            <input type="text" name="txt_prdct" id="txt_prdct" value="<?php if($prdct_name) echo $prdct_name; ?>" class="txtboxlarge1" onChange="split_product(this.value);">
			<input type="hidden" name="txt_mfr" id="txt_mfr" value="<?php if($mfgr) echo $mfgr; ?>" class="txtboxlarge1" onChange="split_product(this.value);">                 </td>
			<td width="0%"></td>
			<td width="26%"></td>
		</tr>
       <!------------------------------------------------------------------------>	

		<?php
		}
		else
		if($rad_sel==3)
		{
		?>
		<tr>
			<td width="15%" align="left">&nbsp;</td>
			<td align="left">Company Name</td>
			<td>:</td>
			<td>
            <input type="text" name="txt_cmpany_nam" id="txt_cmpany_nam" value="<?php if($cmpany_name) echo $cmpany_name; ?>" class=
            "txtboxlarge1" onChange="split_company(this.value);">            </td>
			<td width="0%"></td>
			<td width="26%"></td>
		</tr>
		<?php
		}
		if($rad_sel==4)
		{
		?>
      <!------------------------------------------------------------------------>	
		<tr>
			<td width="15%" align="left">&nbsp;</td>
			<td align="left">Distributor Name</td>
			<td>:</td>
			<td>
            <input type="text" name="txt_value" id="txt_value" value="<?php if($distributor) echo $distributor; ?>" class=
            "txtboxlarge1" onChange="split_supplier(this.value);">            </td>
			<td width="0%"></td>
			<td width="26%"></td>
		</tr>
		<?php
		}
		?>
		<tr>
			<td width="15%" align="left">&nbsp;</td>
			<td align="left">List Type</td>
			<td>:</td>
			<td>
            <select name="sel_list" id="sel_list" onChange="" class=" txtboxlarge1 txtboxmedium">
            <option value="1" <?php if($sel_list==1) echo "selected";?>>All Orders</option>
			<option value="2" <?php if($sel_list==2) echo "selected";?>>Pending Orders</option>
			<option value="3" <?php if($sel_list==3) echo "selected";?>>Delivered Orders</option>
			</select>            </td>
			<td width="0%"></td>
			<td width="26%"></td>
		</tr>
     <!------------------------------------------------------------------------>	
	    </table>
    </fieldset></td>
      <td colspan="2"></td>
      </tr>
 <!------------------------------------------------------------------------>	
  <tr>
		<td align="center">
		  <input type="submit" name="butn_show" id="butn_show" class="button1m" value="Show" onClick="return fullvalid(<?php echo $rad_sel;?>);"> 
		   <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
		<td width="1%">&nbsp;</td>
		<td width="1%"></td>
	</tr>
<!------------------------------------------------------------------------>	
  </table>
  
<!------------------------------------------------------------------------>	
<table>
<?php
if(isset($_POST['butn_show']))
{
?>
<tr>
	<td width="71%"></td>
	<td width="19%"></td>
	<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
		onClick="go_pdf(<?php echo $rad_sel  ?>);">&nbsp;
		<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;" 
         style="cursor:pointer " onClick="go_excel(<?php echo $rad_sel  ?>);">&nbsp;&nbsp;
    </td>
</tr>
</table>
<!------------------------------------------------------------------------>	
<table width="93%" align="center">
 <tr>
  <td>
<!------------------------------------------------------------------------>	
	<?php
	if($rad_sel==1)
	{
	?>
	<table id="order_status_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr>
		<th align="left">Order Date </th>
		<th align="left" >Type</th>
		<th align="left" >Description</th>
		<th align="left">Ordered Qty</th>
		<th align="left">Received Qty</th>
		<th align="left">Balance</th>
        <th align="left">Status</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr>
		<th align="left">Order Date </th>
		<th align="left">Type</th>
		<th align="left">Description</th>
		<th align="left">Ordered Qty</th>
		<th align="left">Received Qty</th>
		<th align="left">Balance</th>
        <th align="left">Status</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#order_status_grid').DataTable({
					 "order": [ 6, 'desc' ],
			
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 6 }],
					"sAjaxSource": "order_status_grid.php"
				});
				
		  		$('#order_status_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#order_status_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
<!------------------------------------------------------------------------>	
	<?php
	}
	else
	if($rad_sel==2)  
	{
		
		?>
		<table id="order_sprdct_grid" class="display"  cellspacing="0" width="100%" >
		<thead>
		  <tr >
			
			<th width="18%" >Order No</th>
			<th width="20%" >Order Date</th>
			<th width="15%">Ordered Qty</th>
			<th width="15%">Received Qty</th>
			<th width="15%">Balance</th>
			<th width="15%">Status</th>
		</tr>
		 </thead>
		 <tfoot>
		  <tr >
			
			<th width="18%" >Order No</th>
			<th width="20%" >Order Date</th>
			<th width="15%">Ordered Qty</th>
			<th width="15%">Received Qty</th>
			<th width="15%">Balance</th>
			<th width="15%">Status</th>
		</tr>
		</tfoot>
		</table>
		<script type="text/javascript">
			$(document).ready(
			function(){
					$('#order_sprdct_grid').DataTable({
						 "order": [ 1, 'asc' ],
						
						 "processing": true,
						"serverSide": true,
						 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 4 }],
						"sAjaxSource": "order_sprdct_grid.php"
					});
					
					$('#order_sprdct_grid thead').css(
					{
					'cursor':'pointer',
					'font-size':'small'
					}
					);
					$('#order_sprdct_grid tbody,tfoot').css(
					{
					
					'font-size':'small'
					}
					
					);
					
			});
		</script>
		<?php
		}
	else if($rad_sel==3)
	{
	?>
<!------------------------------------------------------------------------>	

	<table id="order_scmpny_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		
		<th width="18%" >Order No</th>
		<th width="20%" >Order Date</th>
		<th width="15%">Status</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		
		<th width="18%" >Order No</th>
		<th width="20%" >Order Date</th>
		<th width="15%">Status</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#order_scmpny_grid').DataTable({
					 "order": [ 0, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 2 }],
					"sAjaxSource": "order_scmpny_grid.php"
				});
				
		  		$('#order_scmpny_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#order_scmpny_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
<!------------------------------------------------------------------------>	
	<?php
	}
    else if($rad_sel==4)
	{
	?>
<!------------------------------------------------------------------------>	
	<table id="order_scmpny_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr>
		<th width="18%" >Order No</th>
		<th width="20%" >Order Date</th>
		<th width="15%">Status</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr>
		
		<th width="18%" >Order No</th>
		<th width="20%" >Order Date</th>
		<th width="15%">Status</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#order_scmpny_grid').DataTable({
					 "order": [ 0, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": true, "targets": 2 }],
					"sAjaxSource": "order_scmpny_grid.php"
				});
				
		  		$('#order_scmpny_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#order_scmpny_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
<!------------------------------------------------------------------------>	
	<?php
	}
	?>
	</td>
	</tr>
	</table>
<!------------------------------------------------------------------------>	
<?php
				
if($rad_sel==1)
{
	$qry_sale="select * from godown.godown_order_d where product_index is not null";
	if($order_value)
	$qry=" and order_id='$order_value'";
				
	if($sel_list==2)
	{
	   if($order_value)
	   {
		  $qry_sale.=" and order_index IN(select order_index from godown.godown_order_m where status='Pending' and 
		              order_id='$order_value')";
		  $qry.=" and order_index IN(select order_index from godown.godown_order_m where status='Pending' and order_id='$order_value')";
	   }
	   else
	   {
	   	  $qry_sale.=" and order_index IN(select order_index from godown.godown_order_m where status='Pending')";
		  $qry.=" and order_index IN(select order_index from godown.godown_order_m where status='Pending')";
	   }
	 }
	else if($sel_list==3)
	{
	   if($order_value)
	   {
		 $qry_sale.=" and order_index IN(select order_index from godown.godown_order_m where status='Delivered' and 
		            order_id='$order_value')";
				   
		 $qry.=" and order_index IN(select order_index from godown.godown_order_m where status='Delivered' and order_id='$order_value')";
	   }
	   else
	   {
	   
	      $qry_sale.=" and order_index IN(select order_index from godown.godown_order_m where status='Delivered')";
				   
		  $qry.=" and  order_index IN(select order_index from godown.godown_order_m where status='Delivered')";
	   }
	}
	if($date1 && $date2)
	{
			
			//$qry.=" and ord_date  between '$db_from' and '$db_to'";
			$qry.=" and  order_index IN(select order_index from godown.godown_order_m where ord_date  between '$db_from' and '$db_to')";
	}
	elseif($date1)
	{
			
			//$qry.=" and  ord_date='$db_from'";
			$qry.=" and  order_index IN(select order_index from godown.godown_order_m where ord_date='$db_from')";
	}
	$qry_sale.=$qry." order by order_dep_index asc";
	$qry_grid=$qry;
}/******************************************************************************************/
else if($rad_sel==2)
{
	$qry_sale="select * from godown.godown_order_m where order_index is not null";
	//echo "==================pro".$prdct_name;
	if($prdct_name!="")
	{
	   // echo "==================ok";
		$prdct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name' and comp_id='$mfgr'");
		if($prdct_index)
		{
		  $qry=" and order_index IN(select distinct order_index from godown.godown_order_d where product_index=$prdct_index)";
		}
	}
	if($sel_list==2)
	{
	  $qry.=" and status='Pending'";
	}  
	else if($sel_list==3)
	{
	  $qry.=" and status='Delivered'";
	}
	if($date1 && $date2)
	{
			$qry.=" and ord_date  between '$db_from' and '$db_to'";
			//$qry=" and order_index IN(select distinct order_index from godown.godown_order_d where product_index=$prdct_index)";
			
	}
	elseif($date1)
	{
			
			$qry.=" and  ord_date='$db_from'";
			//$qry=" and order_index IN(select distinct order_index from godown.godown_order_d where product_index=$prdct_index)";
	}
	$qry_grid=$qry;
	 $qry_sale.=$qry." and app_status=3 order by ord_date desc";
}/******************************************************************************************/
elseif($rad_sel==3)
{
	$qry_sale="select * from godown.godown_order_m where order_index is not null ";
	if($cmpany_name)
	{//echo "$cmpany_name";
	    $comp_index=getAfield($conn,"comp_index","parameter.company_m","where comp_id='$cmpany_name' ");
	   if($comp_index)
	   {//echo "haii";
	   //  $qry=" and comp_index='$comp_index'";
	   $qry="and supplier_index in (select sup_index from parameter.supplier_d where comp_index='$comp_index')";
	   }
     }
	 if($sel_list==2)
	 {
		$qry.=" and status='Pending'";
	 }
	 else if($sel_list==3)
	 {
	   $qry.=" and status='Delivered'";
	 }
	 if($date1 && $date2)
	 {
		
			$qry.=" and ord_date  between '$db_from' and '$db_to'";
	 }
	 elseif($date1)
	 {
			
			$qry.=" and  ord_date='$db_from'";
	 }
	 $qry_grid=$qry;
	 $qry_sale.=$qry." and app_status=3 order by ord_date desc";
}/*****************************************************************************************/
elseif($rad_sel==4)
{
	$qry_sale="select * from godown.godown_order_m where order_index is not null";
	if($distributor)
	{
	  //echo $distributor;
	   $sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where  sup_id ='$distributor'");
	   if($sup_index)
	   {
	     $qry=" and supplier_index='$sup_index'";
	   }
     }
	 if($sel_list==2)
	 {
		$qry.=" and status='Pending'";
	 }
	 else if($sel_list==3)
	 {
	   $qry.=" and status='Delivered'";
	 }
	 if($date1 && $date2)
	 {
		$qry.=" and ord_date  between '$db_from' and '$db_to'";
	
	 }
	 elseif($date1)
	 {
			$qry.=" and  ord_date='$db_from'";
			
	 }
	 $qry_grid=$qry;
	 $qry_sale.=$qry." and app_status=3 order by ord_date desc";
}
/******************************************************************************************/				
			$_SESSION['qry_status_grid'] =$qry_grid;
			//echo $qry_sale;
			$_SESSION['qry_status_rprt'] = $qry_sale;
			$_SESSION['prdct']=$prdct_index;
			
		}
		?>
	</form>
</body>
</html>