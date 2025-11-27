<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	$conn=dbconnect();
/************************************************************************/
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	//echo $CurUsId;
	
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	
	//$counter_indx=8;
/************************************************************************/
	
	$date1=isset($_POST['dated_from']) &&  htmlentities(pg_escape_string(  trim($_POST['dated_from'] )))? $_POST['dated_from'] :'';
	if($date1)
	$db_from=getdbdate($date1);
	$date2=isset($_POST['dated_to']) &&  htmlentities(pg_escape_string( trim($_POST['dated_to'] )))? $_POST['dated_to'] :'';
	if($date2)
	$db_to=getdbdate($date2);
	
	if(isset($_POST['butn_show']))
	{
	   $search_value=isset($_POST['txt_value']) &&  htmlentities(pg_escape_string( trim($_POST['txt_value'])))? $_POST['txt_value'] :'';
	   $search_value=trim($search_value);
	   $distributor=isset($_POST['txt_distributor']) && htmlentities(pg_escape_string( trim($_POST['txt_distributor'])))? 
	     $_POST['txt_distributor'] :'';
	   $distributor=trim($distributor);
	   $distributor_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_id='$distributor'");
	   
	   $title=" Raw Meterial Receipt Report ";
	   if($date1 && $date2)
	   {
		 $title .=" From :  ".$date1."  To : ".$date2;
	   }
	   else
	   {
		  $title .=" On ".$date1;
       }
	   if($distributor)
	   { 
	   		 $title.="  Distributor Name :  ".$distributor_name;
	   }
	   if($search_value)
	   {
		 $title.="  Product Name :".trim($search_value);
	   }
	   else
	   {
		 $title.="  Of Whole Product";
	   }
	  
	//echo $title;
/************************************************************************/
	
		if($search_by)
		$_SESSION['search_by']=$search_by;
		if($title)
		$_SESSION['rawitem']=$title;
		if($search_value)
		$_SESSION['search_value1']=$search_value;
		$_SESSION['rprt_typ']=$rprt_typ;
	}
/*********************************************************************************************/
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
	<script>
	$(function() {
		
		$( "#txt_distributor" ).autocomplete({
			source: 'searchdistributor.php',
			minLength:0
			});
		
	});
	/*****************************************************************/
		function  loadproduct()
		{
		   var dis=$( "#txt_distributor" ).val();
		   if(dis)
		 {
				$( "#txt_value" ).autocomplete({
				source: function(request, response) {
				$.getJSON
				( "search_product.php",
				{ term:request.term, type:$('#txt_distributor').val() }, 
				  response);},
				  minLength: 0
				});
		  }
		  else
		   {
			$( "#txt_value" ).autocomplete({
				source: function(request, response) {
				$.getJSON
				( "search_product.php",
				{ term:request.term, type:$('#txt_distributor').val() }, 
				  response);},
				  minLength: 0
				});
		   }
		  }
	
	/***********************************************************************************/
		function fullvalid()
		{
			var date1s=document.getElementById("dated_from").value;
			var date2s=document.getElementById("dated_to").value;
			var avlu=document.getElementById("txt_value").value;
			avlu=trim(avlu);
			
			if(!document.getElementById("dated_from").value)
			{
				alert("Please Select The Date");
				document.getElementById("dated_from").focus();
				return false;
			}
			else
			/*if(!document.getElementById("txt_value").value || avlu=="")
			{
				alert("Please Select Product");

				document.getElementById("txt_value").focus();
				return false;
			}*/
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
	/***********************************************************************************/

		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='raw_receipt_rprt.php';
		}
	/***********************************************************************************/

		function go_pdf(date1,date2,serch_val)
		{
			
			window.open ('raw_recept_pdf.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val);
		}
	/***********************************************************************************/

		function go_excel(date1,date2,serch_val)
		{
			
			window.open ('raw_recept_excel.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val);
		}
	/***********************************************************************************/
	function split_supplier(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_distributor").value=split_value[0];
		}
		function split_product(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_value").value=split_value[0];
		}
	</script>
<!-------------------------------------------------------------------------------------------------->	
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
<!-------------------------------------------------------------------------------------------------->	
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
 <!-------------------------------------------------------------------------------------------------->	

	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
	<input type="hidden" name="exp_trans_index" id="exp_trans_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
<!-------------------------------------------------------------------------------------------------->	
<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
 <tr class="headerrow">
   <td colspan="3" align="center"><b>RAW METERIAL RECEIPT REPORT </b></td>
 </tr>
<!-------------------------------------------------------------------------------------------------->	
<tr>
  <td class="labels"><fieldset class="fieldsetnew">
  <table width="100%">
<!-------------------------------------------------------------------------------------------------->	

  <tr>
	<td colspan="5" ><legend>Search</legend></td>
    <td></td>
  </tr>
<!-------------------------------------------------------------------------------------------------->	
  <tr>
	<td width="18%" align="left">&nbsp;</td>
	<td align="left">From Date</td>
	<td>:</td>
	<td><input type="text" name="dated_from" id="dated_from" value="<?php if($date1) echo $date1; else  echo $curnt_date;?>"
         class="txtboxlarge1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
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
<!-------------------------------------------------------------------------------------------------->	
  <tr>
	<td width="18%" align="left">&nbsp;</td>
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
			  </script>
    </td>
	<td width="10%"></td>
	<td width="25%"></td>
   </tr>
<!-------------------------------------------------------------------------------------------------->	
   <tr>
			     <td width="17%" align="left">&nbsp;</td>
		      <td align="left">Distributor</td>
			     <td>:</td>
			     <td><input type="text" name="txt_distributor" id="txt_distributor" 
                    value="<?php if($distributor) echo $distributor; ?>" class="txtboxlarge1" onChange="split_supplier(this.value);">
                 </td>
		    </tr>
        <!----------------------------------------------------------------------->
		<tr>
                <td width="17%" align="left">&nbsp;</td>
            <td align="left">Product Name</td>
                <td>:</td>
                <td><input type="text" name="txt_value" id="txt_value" value="<?php if($search_value) echo $search_value; ?>" 
                    class="txtboxlarge1"  onClick="return loadproduct();" onChange="split_product(this.value);">
                </td>
                <td width="10%"></td>
                <td width="25%"></td>
		</tr>
     
<!---------------------------------------------------------------------------------------->
	</table>
    </fieldset></td>
    <td colspan="2"></td>
   </tr>
<!----------------------------------------------------------------------------------------->	

   <tr>
		<td align="center">
		  <input type="submit" name="butn_show" id="butn_show" class="button1m" value="Show" onClick="return fullvalid();"> 
		   <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
		<td width="1%">&nbsp;</td>
		<td width="1%"></td>
	</tr>
  </table>
<!-------------------------------------------------------------------------------------------->	
<table>
<?php
if(isset($_POST['butn_show']))
{
?>
<tr>
  <td width="71%"></td>
  <td width="19%"></td>
  <td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
	 onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>','<?php echo $search_value ?>');">&nbsp;
	<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " 
	onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>','<?php echo $search_value ?>');">&nbsp;&nbsp;</td>
</tr>
</table>
<!-------------------------------------------------------------------------------------------------->	
<table width="93%" align="center">
  <tr>
   <td>
   <table id="raw_receipt_rprt_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr>
		<th width="18%" >Receipt Date</th>
		<th width="20%" >Receipt Id</th>
		<th width="15%">Batch</th>
		<th width="15%">Expiry</th>
		<th width="15%">Qty</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr>
		<th width="18%" >Receipt Date</th>
		<th width="20%" >Receipt Id</th>
		<th width="15%">Batch</th>
		<th width="15%">Expiry</th>
		<th width="15%">Qty</th>
	</tr>
	</tfoot>
	</table>
<!-------------------------------------------------------------------------------------------------->	
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#raw_receipt_rprt_grid').DataTable({
					 "order": [ 0, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 4 }],
					"sAjaxSource": "raw_receipt_rprt_grid.php"
				});
				
		  		$('#raw_receipt_rprt_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#raw_receipt_rprt_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
<!-------------------------------------------------------------------------------------------------->	
	</td>
	</tr>
	</table>
<!-------------------------------------------------------------------------------------------------->	

		<?php
			
		$qry_sale="select * from godown.solution_receipt_d where product_index is not null";
		if($search_value && $distributor=="")
	    {
	       $qry_sale.=" AND product_index IN(select product_index FROM parameter.product_m WHERE description='$search_value')";
		   
		   $qry_grid=" AND product_index IN(select product_index FROM parameter.product_m WHERE description='$search_value')";
	    }
	    if($search_value && $distributor)
	    {
	     $qry_sale.=" AND product_index IN(select product_index FROM parameter.product_m WHERE description='$search_value' 
		        AND comp_id IN (select comp_id from parameter.supplier_d WHERE sup_id='$distributor'))";
				
		  $qry_grid=" AND product_index IN(select product_index FROM parameter.product_m WHERE description='$search_value' 
		        AND comp_id IN (select comp_id from parameter.supplier_d WHERE sup_id='$distributor'))";
	    }	
		if($search_value =="" && $distributor)
	    {
	     $qry_sale.=" AND product_index IN(select product_index FROM parameter.product_m WHERE  comp_id IN (select comp_id from parameter.supplier_d WHERE sup_id='$distributor'))";
				
		  $qry_grid=" AND product_index IN(select product_index FROM parameter.product_m WHERE  comp_id IN (select comp_id from parameter.supplier_d WHERE sup_id='$distributor'))";
	    }		
		if($date1)
		{
			if($date1 && $date2)
			{
				$qry_sale.=" and sreceipt_index IN(select sreceipt_index from godown.solution_receipt_m
				           where sreceipt_date between '$db_from' and '$db_to' and app_status=3)";
				$qry_grid.=" and sreceipt_index IN(select sreceipt_index from godown.solution_receipt_m 
				           where sreceipt_date between '$db_from' and '$db_to' and app_status=3)";
			}
			elseif($date1)
			{
				$qry_sale.=" and sreceipt_index IN(select sreceipt_index from godown.solution_receipt_m 
				             where sreceipt_date='$db_from' and app_status=3)";
				$qry_grid.=" and sreceipt_index IN(select sreceipt_index from godown.solution_receipt_m
				             where sreceipt_date='$db_from' and app_status=3)";
			}
		}
		$qry_sale.=" order by sreceipt_dep_index desc";
				
		$_SESSION['qry_rrcpt_grid'] = $qry_grid;
		//echo $qry_sale;
		$_SESSION['qry_rrcpt_rprt'] = $qry_sale;
		$sql_pro=pg_query($conn,$qry_sale);
		$numrows=pg_num_rows($sql_pro);
	}
?>
<!-------------------------------------------------------------------------------------------------->	
</form>
</body>
</html>