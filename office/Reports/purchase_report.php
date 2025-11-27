<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	$conn=dbconnect();
	/******************************************************************************************/
	  $curnt_date=date('d/m/Y');
	  $curnt_date1 = explode('/', $curnt_date);
	  $day = $curnt_date1[0];
	  $month = ($curnt_date1[1])-1;
	  $year = $curnt_date1[2];

	   $modfy_date=$day."/".$month."/".$year;
       $CurUsId=getCurUserId();
	//echo $CurUsId;

	$UsrOffiId=$_SESSION['office_type'];
	$UsrOffiId=$_SESSION['office_type'];
	$CurUsId=getCurUserId();
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];

	}
	//$counter_indx=8;
/******************************************************************************************/

	$mode_sel=isset($_POST['sel_mode']) && htmlentities(pg_escape_string( trim($_POST['sel_mode'] )))? $_POST['sel_mode'] :1;
	$date1=isset($_POST['dated_from']) && htmlentities(pg_escape_string( trim($_POST['dated_from'])) )? $_POST['dated_from'] :'';
	if($date1)
	$db_from=getdbdate($date1);
	$date2=isset($_POST['dated_to']) && htmlentities(pg_escape_string(trim($_POST['dated_to'] )))? $_POST['dated_to'] :'';
	if($date2)
    $db_to=getdbdate($date2);
/******************************************************************************************/

	if(isset($_POST['butn_show']))
	{
	  $search_by=isset($_POST['sel_by']) && htmlentities(pg_escape_string(trim($_POST['sel_by'] )))? $_POST['sel_by'] :1;
	  $search_value=isset($_POST['txt_value']) && htmlentities(pg_escape_string( trim($_POST['txt_value'])) )? $_POST['txt_value'] :'';
	  $mnfactre=isset($_POST['txt_mnfctr']) && htmlentities(pg_escape_string(trim($_POST['txt_mnfctr'] )))? $_POST['txt_mnfctr'] :'';
	  $distributor=isset($_POST['txt_distributor']) && trim($_POST['txt_distributor'])? $_POST['txt_distributor'] :'';
	//$distributor=trim($distributor);
/******************************************************************************************/

	$search_value=trim($search_value);
    $mnfactre=trim($mnfactre);
	$title="Purchase Report For ";

	if($mode_sel==1)
	{
	    if($search_value)
		{
		  if($search_by==1)
		  $title .="Product Id : ".$search_value;
		  if($search_by==2)
		  $title .="Description : ".$search_value;
		  if($search_by==3)
		  $title .="Product Type : ".$search_value;
		  if($search_by==4)
		  $title .="Chemical Name : ".$search_value;
		}
		else
		$title .=" Product Wise Selection";
	}
	elseif($mode_sel==2)
	{
	    if($mnfactre)
		$title .="Manufacture : ".$mnfactre;
		else
		$title .=" Manufacture Wise Selection ";
	}
	elseif($mode_sel==3)
	{
	    if($distributor)
		$title .="Distributor : ".$distributor;
		else
		$title .=" Distributor Wise Selection ";
	}
	$title_cnd_d=$title;
	if($date1 && $date2)
	{
		$title_cnd_d .="   From  ".$date1."  To  ".$date2;
	}
	else
	{
		$title_cnd_d .="  From  ".$date1;
	}
	//echo $title_cnd_d;
		if($mode_sel)
		$_SESSION['mode_sel']=$mode_sel;
		if($search_by)
		$_SESSION['search_by']=$search_by;
		if($title_cnd_d)
		$_SESSION['title_purchse_item']=$title_cnd_d;
		if($search_value)
		$_SESSION['search_value1']=$search_value;
		$_SESSION['rprt_typ']=$rprt_typ;
	}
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
	<script type="text/javascript">
	 /******************************************************************************************************/
	    $(function() {

		$( "#txt_mnfctr" ).autocomplete({
		source: 'search_mnfctr.php',
		minLength: 1
		});

		$( "#txt_distributor" ).autocomplete({
			source: 'searchdistributor.php',
			minLength:0
			});

	   });
  /******************************************************************************/
      function type_autocomplete()
	     {

				  $(function()
				   {
					 $( "#txt_value" ).autocomplete({
					 source: function(request, response) {
					 $.getJSON
					 (
						"Select_type.php",
						{ term:request.term, type:$('#sel_by').val() },
						 response
						);
					},
					minLength: 0
				});
			});
		  }
 /******************************************************************************************************/
		function fullvalid()
		{
			var date1s=document.getElementById("dated_from").value;
			var date2s=document.getElementById("dated_to").value;
			var modsel=document.getElementById("selmode").value;
			if(modsel==1)
			{
				var avlu=document.getElementById("txt_value").value;
				avlu=trim(avlu);
			}
			else
			{
				var avlu=document.getElementById("txt_mnfctr").value;
				avlu=trim(avlu);
			}

			if(!document.getElementById("dated_from").value)
			{
				alert("Please Select The Date");
				document.getElementById("dated_from").focus();
				return false;
			}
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
 /******************************************************************************************************/

		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='purchase_report.php';
		}
 /******************************************************************************************************/

		function go_pdf(date1,date2,serch_val,mode)
		{
			if(mode==1)
			{
			  window.open ('purchase_report_product_pdf.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val);
			}
			else
			{
				window.open ('purchase_rport_pdf.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val);
			}

		}
		function go_pdf1(date1,date2,serch_val,mode)
		{
			  window.open ('purchase_rport_pdf_log.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val);

			// if(mode==1)
			// {
			//   window.open ('purchase_report_product_pdf.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val);
			// }
			// else
			// {
			// 	window.open ('purchase_rport_pdf.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val);
			// }

		}
 /******************************************************************************************************/

		function go_excel(date1,date2,serch_val,mode)
		{
			if(mode==1)
			{
			  window.open('purchase_report_product_excel.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val);
			}
			else
			{
				window.open ('purchase_rport_excel.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val);
			}

		}
 /******************************************************************************************************/
		function split_product(value)
		{
		var split_value=value.split('**');
		document.getElementById("txt_value").value=split_value[0];
		}
		function split_supplier(value)
		{

		var split_value=value.split('***');
		document.getElementById("txt_distributor").value=split_value[0];
		}
		function split_company(value)
		{

		var split_value=value.split('***');
		document.getElementById("txt_mnfctr").value=split_value[0];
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
<!--------------------------------------FORM DESIGN----------------------------------------------------->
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
  <!----------------------------------------------------------------------------->
	<input type="hidden" name="exp_trans_index" id="exp_trans_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
  <!----------------------------------------------------------------------------->

	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>PURCHASE REPORT </b></td>
		</tr>
		<tr>
		  <td class="labels"><fieldset class="fieldsetnew">
		  <table width="100%">
		  <tr>
		  	<td colspan="5" ><legend>Search</legend></td>
		    <td></td>
		  </tr>
<!----------------------------------------------------------------------------->
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Mode</td>
			<td>:</td>
			<td>
            <select name="sel_mode" id="sel_mode" onChange="submit(this.form);" class="txtboxlarge1" >
            <option value="1" <?php if($mode_sel==1) print("selected"); ?>>Product</option>
			<option value="2" <?php if($mode_sel==2) print("selected"); ?>>Manufacture</option>
            <option value="3" <?php if($mode_sel==3) print("selected"); ?>>Distributor</option>
			</select>            </td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
      <!--------------------------------------------------------------------------->
		<?php
		if($mode_sel==1)
		{
		?>
        <!------------------------------------------------------------------------------------------------->
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Search By</td>
			<td>:</td>
			<td>
              <select name="sel_by" id="sel_by" class="txtboxlarge1" >
              <option value="1" <?php if($search_by==1) print("selected"); ?>>Product Id</option>
              <option value="2" <?php if($search_by==2) print("selected"); ?>>Description</option>
              <option value="3" <?php if($search_by==3) print("selected"); ?>>Product Type</option>
              <option value="4" <?php if($search_by==4) print("selected"); ?>>Chemical Name</option>
              </select>
              </td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
	<!------------------------------------------------------------------------------------------------->
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Search value</td>
			<td>:</td>
			<td><input type="text" name="txt_value" id="txt_value" value="<?php if($search_value) echo $search_value; ?>"
            class="txtboxlarge1" onKeyPress="type_autocomplete();" onChange="split_product(this.value);"/></td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>

		<?php
		}
/*****************************************************************************************************/
		elseif($mode_sel==2)
		{
		?>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Manufacture</td>
			<td>:</td>
			<td><input type="text" name="txt_mnfctr" id="txt_mnfctr" value="<?php if($mnfactre) echo $mnfactre; ?>" class="txtboxlarge1" onChange="split_company(this.value);">            </td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		<?php
		}
		else
		{
		?>
        <tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Distributor</td>
			<td>:</td>
			<td><input type="text" name="txt_distributor" id="txt_distributor"
                 value="<?php if($distributor) echo $distributor; ?>" class="txtboxlarge1" onChange="split_supplier(value);">            </td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
        <?php
        }
        ?>
  <!-------------------------------------------------------------------------------------->
		  <tr><td></td>
            <td>From Date </td>
             <td>:</td>
             <td><input type="text" name="dated_from" id="dated_from" value="<?php if($date1) print($date1); else echo $curnt_date;?>"
              class="txtboxlarge1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
               <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
            <script type="text/javascript">
		      Calendar.setup({ inputField : "dated_from",ifFormat : "%d/%m/%Y",button : "cal1"});
		      </script></td>
              <td width="10%"></td>
			  <td width="25%"></td>
              </tr>
 <!-------------------------------------------------------------------------------------->
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">To Date</td>
			<td>:</td>
			<td><input type="text" name="dated_to" id="dated_to" value="<?php if($date2) echo $date2; else  echo $curnt_date;?>" class="txtboxlarge1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
                <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal12"/>
                <script type="text/javascript">
				Calendar.setup({
				inputField : "dated_to",
				ifFormat : "%d/%m/%Y",
				button : "cal12"
				});
			  </script>            </td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
 <!-------------------------------------------------------------------------------------->
	    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  <tr>
		<td align="center">
		  <input type="submit" name="butn_show" id="butn_show" class="button1m" value="Show" onClick="return fullvalid();">
		   <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
		<td width="1%">&nbsp;</td>
		<td width="1%"></td>

	</tr>
  </table>
  <table>
<!------------------------------------------------------------------------------------------------------->
<?php
if(isset($_POST['butn_show']))
{
?>
<!------------------------------------------------------------------------------------------------------->
<tr>
	<td width="71%"></td>
	<td width="19%"></td>
	<td>

		<?php //if($CurUsId==3) { ?><br>
<img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
			onClick="go_pdf1('<?php echo $date1 ?>','<?php echo $date2 ?>','<?php echo $search_value ?>','<?php echo $mode_sel ?>');">Invoice Log &nbsp;
<br>
		<?php //} ?>

		<img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
			onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>','<?php echo $search_value ?>','<?php echo $mode_sel ?>');">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer "
			onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>','<?php echo $search_value ?>','<?php echo $mode_sel ?>');">&nbsp;&nbsp;</td>
</tr>
<!------------------------------------------------------------------------------------------------------->
</table>
<table width="93%" align="center">
<tr>
<td>
<?php
if($mode_sel==1)
{
?>
<table id="purchase_rprt_grid1" class="display"  cellspacing="0" width="100%" >
<thead>
<tr>
		<th align="left" >Invoice No</th>
		<th align="left" >Invoice Date</th>
		<th align="left">Receipt Date</th>
        <th align="left">Product Name</th>
		<th align="left">Batch</th>
        <th align="left">Expiry Date</th>
        <th align="left">Quty</th>
		<th align="left">SR</th>
		<th align="left">MRP</th>
		<th align="left">CR</th>
        <th align="left">Free </th>
        <th align="left">Replaced</th>
		<th align="left">Amount</th>
</tr>
</thead>
<tfoot>
<tr>
		<th align="left" >Invoice No</th>
		<th align="left" >Invoice Date</th>
		<th align="left">Receipt Date</th>
        <th align="left">Product Name</th>
		<th align="left">Batch</th>
        <th align="left">Expiry Date</th>
        <th align="left">Quty</th>
		<th align="left">SR</th>
		<th align="left">MRP</th>
		<th align="left">CR</th>
        <th align="left">Free </th>
        <th align="left">Replaced</th>
		<th align="left">Amount</th>
</tr>
</tfoot>
</table>
<!------------------------------------------------------------------------------------------------------->

	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#purchase_rprt_grid1').DataTable({
					 "order": [ 0, 'desc' ],

					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 12 }],
					"sAjaxSource": "purchase_report_product.php"
				});

		  		$('#purchase_rprt_grid1 thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#purchase_rprt_grid1 tbody,tfoot').css(
				{

				'font-size':'small'
				}

				);

		});
	</script>
    <br>
<?php
}
else
{
?>
<table id="purchase_rprt_grid" class="display"  cellspacing="0" width="100%" >
<thead>
<tr>
		<th width="18%" >Invoice No</th>
		<th width="20%" >Invoice Date</th>
		<th width="15%">Receipt Date</th>
		<th width="15%">LR No</th>
		<th width="15%">Amount</th>
</tr>
</thead>
<tfoot>
<tr>
		<th width="18%" >Invoice No</th>
		<th width="20%" >Invoice Date</th>
		<th width="15%">Receipt Date</th>
		<th width="15%">LR No</th>
		<th width="15%">Amount</th>
</tr>
</tfoot>
</table>
<!------------------------------------------------------------------------------------------------------->

	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#purchase_rprt_grid').DataTable({
					 "order": [ 0, 'desc' ],

					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 4 }],
					"sAjaxSource": "purchase_rprt_grid.php"
				});

		  		$('#purchase_rprt_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#purchase_rprt_grid tbody,tfoot').css(
				{

				'font-size':'small'
				}

				);

		});
	</script>
    <?php
	}
	?>
	</td>
	</tr>
	</table>

<!------------------------------------------------------------------------------------------------>
<?php
        if($mode_sel==1)
	    {
		  //$qry_sale="select   from godown.purchase_invoice_d where product_index is not null";
		 $qry_sale="select * from godown.purchase_invoice_d where product_index is not null";
		  if($search_value)
		  {
		  	$strup = strtoupper($search_value);
			$strlw = strtolower($search_value);
			$strfir = ucfirst($search_value);
			$qry=" and product_index IN(select distinct product_index from parameter.product_m where product_index is not null ";
		  	 if($search_by==1)
	         {
				$qry.=" and product_id like '$strup%' or product_id like '$strlw%' or product_id like '$strfir%'";
			 }
			 elseif($search_by==2)
			 {
					//$qry .=" and description like '%$strup%' or description like '$strlw%' or description like '$strfir%'";
					$qry .=" and description='$strup' or description='$strlw' or description='$strfir'";
			 }
			 elseif($search_by==3)
			 {
			 	$qry .=" and ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%'";
			 }
			 elseif($search_by==4)
			 {
			 	$qry .=" and chemical_name like '$strup%' or chemical_name like '$strlw%' or chemical_name like '$strfir%'";
			 }
		   $qry .=")";
		  }

		  if($date1)
		  {

			 if($date1 && $date2)
			 {
				  $qry_sale.=$qry." and invoice_index IN(select invoice_index from godown.purchase_invoice_m
						   where rec_date between '$db_from' and '$db_to' and app_status=3)";
				  $qry_grid.=$qry." and invoice_index IN(select invoice_index from godown.purchase_invoice_m
							where rec_date between '$db_from' and '$db_to' and app_status=3)";
			 }
			 elseif($date1)
			 {
			  $qry_sale.=" and invoice_index IN(select invoice_index from godown.purchase_invoice_m
							  where rec_date='$db_from' and app_status=3)";
			  $qry_grid.=" and invoice_index IN(select invoice_index from godown.purchase_invoice_m
							  where rec_date='$db_from' and app_status=3)";
			 }
		  }
		   $qry_sale.="order by invoice_index desc";
		}/**********************************************************************************************/
		elseif($mode_sel==2)
		{
			$qry_sale="select  invoice_index, invoiceno, invoice_date,comp_index,comp_id,
                       lrno, amount, sup_index, supplier,rec_date
                       from godown.purchase_invoice_m where invoice_index is not null";
			if($mnfactre)
			{
				$comp_index=getAfield($conn,"comp_index","parameter.company_m","where company_name='$mnfactre'");
				$qry=" and invoiceno  IN (select invoiceno from godown.purchase_invoice_d where product_index
				 IN(select product_index from parameter.product_m where  comp_id='$mnfactre'))";
			}
			if($date1)
			{
			  if($date1 && $date2)
			  {
				 $qry_sale.=$qry." and rec_date between '$db_from' and '$db_to'";
				 $qry_grid=$qry." and rec_date between '$db_from' and '$db_to'";
			  }
			  elseif($date1)
			  {
				$qry_sale.=$qry." and rec_date='$db_from'";
				$qry_grid=$qry." and rec_date='$db_from'";
			  }

		    }
			$qry_sale.=" and app_status=3 order by invoice_index";
			$qry_grid.=" and app_status=3";
		}/**********************************************************************************************/
		elseif($mode_sel==3)
	    {
		  $qry_sale="select distinct on (invoice_index) invoice_index ,invoiceno, product_index, batch_id,expiry_date,amount
                    from godown.purchase_invoice_d where product_index is not null";

		  if($distributor)
		  {
			$qry=" AND product_index IN(select product_index FROM parameter.product_m WHERE
			      comp_id IN (select comp_id from parameter.supplier_d WHERE sup_id='$distributor'))";
		  }
		  if($date1)
		  {

			 if($date1 && $date2)
			 {
				  $qry_sale.=$qry." and invoice_index IN(select invoice_index from godown.purchase_invoice_m
						   where rec_date between '$db_from' and '$db_to' and app_status=3)";
				  $qry_grid.=$qry." and invoice_index IN(select invoice_index from godown.purchase_invoice_m
							where rec_date between '$db_from' and '$db_to' and app_status=3)";
			 }
			 elseif($date1)
			 {
			  $qry_sale.=" and invoice_index IN(select invoice_index from godown.purchase_invoice_m
							  where rec_date='$db_from' and app_status=3)";
			  $qry_grid.=" and invoice_index IN(select invoice_index from godown.purchase_invoice_m
							  where rec_date='$db_from' and app_status=3)";
			 }
		  }
		   $qry_sale.="order by invoice_index desc";
		}

		$_SESSION['qry_purcha_grid'] = $qry_grid;
		//echo $qry_sale;
		// echo $qry_grid;
		$_SESSION['qry_purcha_rprt'] = $qry_sale;
		//$sql_pro=pg_query($conn,$qry_sale);
		//$numrows=pg_num_rows($sql_pro);
	}
?>
	</form>
</body>
</html>
