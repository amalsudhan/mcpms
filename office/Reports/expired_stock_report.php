<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	$conn=dbconnect();
/*******************************************************************/
		$curnt_date=date('d/m/Y');
		$CurUsId=getCurUserId();
		//echo $CurUsId;
		$UsrOffiId=$_SESSION['office_type'];
		if($UsrOffiId==3)
		{
			$counter_indx=$_SESSION['counter_id'];
		}
		//$counter_indx=1;
		if($counter_indx)
		$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");
/*******************************************************************/
	$date1=isset($_POST['dated_from']) && trim($_POST['dated_from'] )? $_POST['dated_from'] :'';
	$date2=isset($_POST['dated_to']) && trim($_POST['dated_to'] )? $_POST['dated_to'] :'';
	
	 $db_from=isset($_POST['dated_from']) && $_POST['dated_from'] ? getdbexpiry(test_input($_POST['dated_from'])) : 'NULL';
	 $db_to=isset($_POST['dated_to']) && $_POST['dated_to'] ? getdbexpiry(test_input($_POST['dated_to'])) : 'NULL';

/*******************************************************************/
	 $counter_sel=isset($_POST['sel_counter']) && htmlentities(pg_escape_string(trim($_POST['sel_counter'])))? $_POST['sel_counter'] :'';
	 if(isset($_POST['butn_show']))
	 {
		$mfctr=isset($_POST['sel_manfctr']) && htmlentities(pg_escape_string(trim($_POST['sel_manfctr'])))? $_POST['sel_manfctr'] :'';
		$distributor=isset($_POST['txt_distributor']) && htmlentities(pg_escape_string( trim($_POST['txt_distributor'])))? 
	    $_POST['txt_distributor'] :'';
	    $distributor=trim($distributor);
		if($counter_sel)
		{
			//echo $counter_sel;
			$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_sel");
			$title="Expired Stock Report of ".$cuntr_id;
		}
		if($mfctr)
		{
			$comp_id=getAfield($conn,"company_name","parameter.company_m","where comp_id='$mfctr'");
			$title.=" , Manufacture : ".$comp_id;
		}
		
		if($distributor)
		{
		 $title.=" ,   Distributor  : ".$distributor;
		
		}
		if($date1 && $date2)
		{
			$title .="    FROM   ".$date1."   TO   ".$date2;
		}
		if($search_by)
		$_SESSION['search_by']=$search_by;
		if($title)
		$_SESSION['title_expire']=$title;
		if($search_value)
		$_SESSION['search_value1']=$search_value;
		$_SESSION['rprt_typ']=$rprt_typ;
	}

?>
<!------------------------------------------------------------------------------->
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
	 function type_autocomplete()
	     {
				  $(function()
				   {
					 $( "#sel_manfctr" ).autocomplete({
					 source: function(request, response) {
					 $.getJSON
					 (
						"../Accounts/load_company.php",
						{ term:request.term, type:$('#txt_distributor').val() }, 
						 response
						);
					},
					minLength: 0
				});
			});
		  }
	/*******************************************************************************************************/
		function fullvalid()
		{
			var date1s=document.getElementById("dated_from").value;
			var date2s=document.getElementById("dated_to").value;
			//var date_fla=0;
			if(!document.getElementById("sel_counter").value)
			{
				alert("Please Select The Counter");
				document.getElementById("sel_counter").focus();
				return false;
			}
			if(!document.getElementById("dated_from").value)
			{
				alert("Please Enter From Date");
				document.getElementById("dated_from").focus();
				return false;
			}
			if(!document.getElementById("dated_to").value)
			{
				alert("Please Enter To Date");
				document.getElementById("dated_to").focus();
				return false;
			}
		}
       /*******************************************************************************************************/
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='expired_stock_report.php';
		}
	   /*******************************************************************************************************/
		function go_pdf(date1,date2)
		{
			
			window.open ('expired_stock_pdf.php?datep1='+date1+'&datep2='+date2);
		}
		/*******************************************************************************************************/
		function go_excel(date1,date2)
		{
			
			window.open ('expired_stock_excel.php?datep1='+date2+'&datep2='+date2);
		}
	  /*******************************************************************************************************/
		function check_cntr()
		{
			var frm_vlue=document.getElementById("sel_counter").value;
			var to_value=document.getElementById("to_counter").value;
			if(frm_vlue==to_value)
			{
				document.getElementById("to_counter").value=0;
				alert("Transfer Report Not Possible In Same Counter");
				return false;
			}
		}
     /*******************************************************************************************************/
	 function split_supplier(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_distributor").value=split_value[0];
		}
		function split_company(value)
		{
		var split_value=value.split('***');
		document.getElementById("sel_manfctr").value=split_value[0];
		}
	/*********************************************************************************************************/
	function editdate(val,id)
	{ 
	   var dtarr=val.split('/');
	   if (/^\d$/.test(dtarr[0]))
	   {
         var value="0"+dtarr[0]+"/"+dtarr[1]; 
		 document.getElementById(id).value=value;
      }
	}
	</script>
<!------------------------------------------------------------------------------------------>
    
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
<!------------------------------------------------------------------------------------------>
</head>
<body>
 <!------------------------------------------------------------------------------------------>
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
<!------------------------------------------------------------------------------------------>

	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
    
	<input type="hidden" name="txt_hid_f" id="txt_hid_f" value="<?php if($db_from) echo $db_from; ?>">
	<input type="hidden" name="txt_hid_t" id="txt_hid_t" value="<?php if($db_to) echo $db_to; ?>">
<!------------------------------------------------------------------------------------------>
<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>EXPIRED STOCK REPORT </b></td>
		</tr>
        <!------------------------------------------------------------------------------------------>

		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Search</legend></td>
		 		 <td></td>
		  	</tr>
        <!------------------------------------------------------------------------------------------>

		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Counter</td>
			<td width="1%">:</td>
			<td width="27%">
            <select name="sel_counter" id="sel_counter"  class="txtboxlarge1">
			<?php
				if($counter_indx)
				{ 
				?>
				<option value="<?php echo $counter_indx ?>" selected><?php echo $counter_id ?></option>
				<?php
				}
				else
				{
				
				 LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_sel," order by counter_id asc"); ?>
				<?php
				}
			?>
			</select>
            </td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
      
		<!------------------------------------------------------------------------------------------>
        	 <tr>
			     <td width="17%" align="left">&nbsp;</td>
		      <td align="left">Distributor</td>
			     <td>:</td>
			     <td><input type="text" name="txt_distributor" id="txt_distributor" 
                    value="<?php if($distributor) echo $distributor; ?>" class="txtboxlarge1" onChange="split_supplier(this.value);" onBlur="loadmanufacture(this.value);">
                 </td>
		    </tr>
        <!------------------------------------------------------------------------------------------->
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Manufacturer </td>
			<td width="1%">:</td>
			<td width="27%"><input type="text" name="sel_manfctr" id="sel_manfctr" 
                 value="<?php if($mfctr) echo $mfctr; ?>" class="txtboxlarge1" 
                     onClick="type_autocomplete();" onChange="split_company(this.value);"/>
            </td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
      <!------------------------------------------------------------------------------------------>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">From Date</td>
			<td>:</td>
			<td><input type="text" name="dated_from" id="dated_from" value="<?php if($date1) echo $date1; ?>" 
             class="txtboxlarge1"  maxlength="7" placeholder="mm/yy"  onChange="editdate(this.value,'dated_from');">
           <!--   <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
				
                <script type="text/javascript">
				Calendar.setup({
				inputField : "dated_from",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			  </script>  -->
            </td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
        <!------------------------------------------------------------------------------------------>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">To Date</td>
			<td>:</td>
			<td><input type="text" name="dated_to" id="dated_to" value="<?php if($date2) echo $date2; ?>"
              class="txtboxlarge1" maxlength="7" placeholder="mm/yy"  onChange="editdate(this.value,'dated_to');">
         <!--   <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
				
                <script type="text/javascript">
				Calendar.setup({
				inputField : "dated_to",
				ifFormat : "%d/%m/%Y",
				button : "cal2"
				}); 
			  </script>-->
		    </td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
	<!------------------------------------------------------------------------------------------>
	    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  <!------------------------------------------------------------------------------------------>

  <tr>
		<td align="center">
		  <input type="submit" name="butn_show" id="butn_show" class="button1m" value="Show" onClick="return fullvalid();"> 
		   <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
		<td width="1%">&nbsp;</td>
		<td width="1%"></td>
	</tr>
 <!------------------------------------------------------------------------------------------>

  <td class="labels"><fieldset class="fieldsetnew">
	<table width="100%">
		<tr>
			
			<td colspan="2" ><legend>Expired Stock Details</legend></td>
			 <td width="10%"></td>
		</tr>
 <!------------------------------------------------------------------------------------------>
<?php
if(isset($_POST['butn_show']))
{
?>
<!------------------------------------------------------------------------------------------>
<tr>
	<td width="71%"></td>
	<td width="19%"></td>
	<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
		onClick="go_pdf('<?php echo $db_from ?>','<?php echo $db_to ?>');">&nbsp;
		<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " 
		onClick="go_excel('<?php echo $db_to ?>','<?php echo $db_to ?>');">&nbsp;&nbsp;</td>
</tr>
<!------------------------------------------------------------------------------------------>
</table>
<table width="93%" align="center">
<tr>
 <td>
   <table id="expire_stck_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr>
		<th width="20%" align="left">Product Name</th>
		<th width="18%" align="left">Type</th>
		<th width="15%" align="left">Batch Id</th>
		<th width="15%" align="left">Expiry Date</th>
		<th width="18%" align="left">Company Id</th>
		<th width="15%" align="left">Quantity</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr>
		<th width="20%" align="left">Product Name</th>
		<th width="18%" align="left">Type</th>
		<th width="15%" align="left">Batch Id</th>
		<th width="15%" align="left">Expiry Date</th>
		<th width="18%" align="left">Company Id</th>
		<th width="15%" align="left">Quantity</th>
	</tr>
	</tfoot>
	</table>
<!------------------------------------------------------------------------------------------>

	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#expire_stck_grid').DataTable({
					 "order": [ 5, 'desc' ],
					
					"processing": true,
					"serverSide": true,
					"columnDefs": [{ "orderable": true, "searchable": true, "targets": 5 }],
					"sAjaxSource": "expire_stck_grid.php"
				});
				
		  		$('#expire_stck_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#expire_stck_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
<!------------------------------------------------------------------------------------------>
	</td>
	</tr>
	</table>
<!------------------------------------------------------------------------------------------>
<?php
	$qry_sale="select * from godown.stock_godown_m where stock_godown_m_index is not null";
	if($db_from)
    {
		
		if($db_from && $db_to)
		{
			if($counter_sel==1)
			{
				$qry=$qry_sale." and quantity>0 and expiry_date between '$db_from' and '$db_to'";
				
				$qry_grd=" and quantity>0 and expiry_date between '$db_from' and '$db_to'";
			}
			else
			{
				$qry=$qry_sale." and stock_godown_m_index IN";
				
				$qry.="(select stock_godown_m_index from godown.stock_godown_d where counter_index='$counter_sel' and (counter_quantity-sales_quantity)>0) 
				       and expiry_date between '$db_from' and '$db_to'";
					   
				$qry_grd=" and stock_godown_m_index IN(select stock_godown_m_index from godown.stock_godown_d where 
				           counter_index='$counter_sel' and (counter_quantity-sales_quantity)>0) and expiry_date between '$db_from' and '$db_to'";
			}
		}
		elseif($counter_sel!=1)
		{
			$qry.="(select stock_godown_m_index from godown.stock_godown_d where counter_index='$counter_sel' and (counter_quantity-sales_quantity)>0)
			        and expiry_date='$db_from'";
					
			$qry_grd="(select stock_godown_m_index from godown.stock_godown_d where counter_index='$counter_sel' and (counter_quantity-sales_quantity)>0) 
			           and expiry_date='$db_from'";
		}
	}
	if($mfctr!="" && $distributor=="")
	{
		$qry.=" and product_index IN(select product_index from parameter.product_m where comp_id='$mfctr')";
		$qry_grd.=" and product_index IN(select product_index from parameter.product_m where comp_id='$mfctr')";
	}
	if($distributor!="" && $mfctr =="")
	{
		$qry.=" and product_index IN(select product_index from parameter.product_m where comp_id IN (select comp_id from 
		      parameter.supplier_d WHERE sup_id='$distributor'))";
			  
		$qry_grd.=" and product_index IN(select product_index from parameter.product_m where comp_id IN (select comp_id from 
		            parameter.supplier_d WHERE sup_id='$distributor'))";
	}
	if($distributor && $mfctr )
	{
		$qry.=" and product_index IN(select product_index from parameter.product_m where comp_id IN (select comp_id from 
		      parameter.supplier_d WHERE sup_id='$distributor') AND comp_id='$mfctr')";
			  
		$qry_grd.=" and product_index IN(select product_index from parameter.product_m where comp_id IN (select comp_id from 
		            parameter.supplier_d WHERE sup_id='$distributor') AND comp_id='$mfctr')";
	}
	$qry.=" order by expiry_date asc";
	//echo $qry_grd;
	$_SESSION['qry_expire_stc'] = $qry;
    //echo $qry;
	$_SESSION['qry_grid'] = $qry_grd;
	$_SESSION['counter_sel'] = $counter_sel;
	$sql_pro=pg_query($conn,$qry);
	$numrows=pg_num_rows($sql_pro);
}
?>
<!------------------------------------------------------------------------------------------>
 </table>
</form>
</body>
</html>