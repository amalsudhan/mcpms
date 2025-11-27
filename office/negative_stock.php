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
	
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	
	//$counter_indx=8;
	if($counter_indx)
	$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");	
	$counter_sel=isset($_POST['sel_counter']) && trim($_POST['sel_counter'] )? $_POST['sel_counter'] :'';
	$title="Stock Transfer Reports From ";
	if($counter_sel)
	{
		$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_sel");
		$title .=$cuntr_id;
	}
	echo ">>>>>>>>>>".$counter_indx;
	
	if(isset($_POST['butn_show']))
	{
		if($search_by)
		$_SESSION['search_by']=$search_by;
		if($title_cnd_d)
		$_SESSION['title_blnz']=$title_cnd_d;
		if($search_value)
		$_SESSION['search_value1']=$search_value;
		$_SESSION['rprt_typ']=$rprt_typ;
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
		function fullvalid()
		{
			var counterid=document.getElementById("counterid").value;
			window.open ('negative_stock_pdf.php?counterid='+counterid);		
			
			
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
	
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>NEGATIVE STOCK REPORT </b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Search</legend></td>
		 		 <td></td>
		  	</tr>
			
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Counter From </td>
			<td width="1%">:</td>
			<td width="27%"><select name="counterid" id="counterid" onChange="return check_cntr();">
				<option value='0'>All</option>
			<?php
			
			
			 LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_sel,"where status='C' order by counter_id asc"); ?>
		
			</select></td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		
	
	    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  <tr>
		<td align="center">
		  <input type="submit" name="butn_show" id="butn_show" class="button1m" value="Show" onClick="return fullvalid();"> 
		 </td>
		<td width="1%">&nbsp;</td>
		<td width="1%"></td>
			
	</tr>
  </table>
  <table width="90%" align="center">
		<?php
		if(isset($_POST['butn_show']))
		{
		?>
		<tr>
			<td width="71%"></td>
			<td width="19%"></td>
			<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
			onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>','<?php echo $search_value ?>');">&nbsp;</tr>
		
		<tr>
		<td colspan="5">
		<table id="stck_trnsfr_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		
		<th width="18%" align="left">Product Name</th>
		<th width="20%" align="left">Type</th>
		<th width="15%" align="left">Company Id</th>
		<th width="15%" align="left">Batch Id</th>
		<th width="15%" align="left">Counter To</th>
		<th width="15%" align="left">Transfer Quantity</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		
		<th width="18%" align="left">Product Name</th>
		<th width="20%" align="left">Type</th>
		<th width="15%" align="left">Company Id</th>
		<th width="15%" align="left">Batch Id</th>
		<th width="15%" align="left">Counter To</th>
		<th width="15%" align="left">Transfer Quantity</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#stck_trnsfr_grid').DataTable({
					 "order": [0, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 5 }],
					"sAjaxSource": "negative_stock_grid.php"
				});
				
		  		$('#stck_trnsfr_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#stck_trnsfr_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
			<?php
				if(isset($_POST['butn_show']))
				{
				?>
			<?php
			
				$qry_sale="select product_index,batch_id,qty_transferred,transfer_index,transfer_id from godown.stock_godown_d where product_index IN";
				
					$qry="select product_index from parameter.product_m where product_index is not null";
					if($search_by==1)
					{
						if($search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and product_id like '$strup%' or product_id like '$strlw%' or product_id like '$strfir%'";
							//else
							//if($search_type==2)
							//$qry .=" and product_id like '%$strup%' or product_id like '%$strlw%' or product_id like '%$strfir%'";
						}
					}
					else
					if($search_by==2)
					{
						if($search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and description like '$strup%' or description like '$strlw%' or description like '$strfir%'";
							//else
							//if($search_type==2)
							//$qry .=" and description like '%$strup%' or description like '%$strlw%' or description like '%$strfir%'";
						}
					}
					else
					if($search_by==3)
					{
						if($search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%'";
							//else
							//if($search_type==2)
							//$qry .=" and ptype like '%$strup%' or ptype like '%$strlw%' or ptype like '%$strfir%'";
						}
					}
					else
					if($search_by==4)
					{
						if($search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and chemical_name like '$strup%' or chemical_name like '$strlw%' or chemical_name like '$strfir%'";
							//else
							//if($search_type==2)
							//$qry .=" and chemical_name like '%$strup%' or chemical_name like '%$strlw%' or chemical_name like '%$strfir%'";
						}
					}
					else
					if($search_by==5)
					{
						if($search_value)
						{
							$strup = strtoupper($search_value);
							$strlw = strtolower($search_value);
							$strfir = ucfirst($search_value);
							//if($search_type==1)
							$qry .=" and comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%'";
							//else
							//if($search_type==2)
							//$qry .=" and comp_id like '%$strup%' or comp_id like '%$strlw%' or comp_id like '%$strfir%'";
						}
					}
					if($date1)
					{
						if($counter_indx)
						{
							$qry_sale=$qry_sale."($qry) and transfer_index IN";
							$qry_grid="($qry) and transfer_index IN";
						}
						else
						{
							$qry_sale=$qry_sale."($qry) and transfer_index IN";
							$qry_grid="($qry) and transfer_index IN";
						}
						if($date1 && $date2)
						{
							if($counter_to)
							{
								$qry_sale.="(select transfer_index from counter.counter_transfer_m where cfrom_index='$counter_sel' and cto_index='$counter_to' and transfer_date between '$db_from' and '$db_to' and app_status=3)";
								$qry_grid.="(select transfer_index from counter.counter_transfer_m where cfrom_index='$counter_sel' and cto_index='$counter_to' and transfer_date between '$db_from' and '$db_to' and app_status=3)";
							}
							else
							{
								$qry_sale.="(select transfer_index from counter.counter_transfer_m where cfrom_index='$counter_sel' and transfer_date between '$db_from' and '$db_to' and app_status=3)";
								$qry_grid.="(select transfer_index from counter.counter_transfer_m where cfrom_index='$counter_sel' and transfer_date between '$db_from' and '$db_to' and app_status=3)";
							}
						
						}
						else
						{
							$qry_sale.="(select transfer_index from counter.counter_transfer_m where transfer_date='$db_from' and app_status=3)";
							$qry_grid.="(select transfer_index from counter.counter_transfer_m where transfer_date='$db_from' and app_status=3)";
						}
					}
			
				
				
				//echo $qry_grid;
				$_SESSION['qry_stck_tra'] = $qry_sale;
				$_SESSION['qry_grid'] = $qry_grid;
				$sql_pro=pg_query($conn,$qry_sale);
				$numrows=pg_num_rows($sql_pro);
			}
		}
				?>
		
	  </table>
		
	</form>
</body>
</html>