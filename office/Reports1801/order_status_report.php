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
	 $rad_sel=isset($_POST['rad_wise']) && trim($_POST['rad_wise'] )? $_POST['rad_wise'] :1;
	 $sel_list=isset($_POST['sel_list']) && trim($_POST['sel_list'] )? $_POST['sel_list'] :1;
	
	if(isset($_POST['butn_show']))
	{
		echo $order_value=isset($_POST['txt_order']) && trim($_POST['txt_order'] )? $_POST['txt_order'] :'';
		$prdct_name=isset($_POST['txt_prdct']) && trim($_POST['txt_prdct'] )? $_POST['txt_prdct'] :'';
		$cmpany_name=isset($_POST['txt_cmpany_nam']) && trim($_POST['txt_cmpany_nam'] )? $_POST['txt_cmpany_nam'] :'';
	 	$order_value=trim($order_value);
	 	$prdct_name=trim($prdct_name);
		$cmpany_name=trim($cmpany_name);
		if($rad_sel==1)
		{
			$title="Order Wise Report Of ".$order_value;
			//if($sel_list==1)
			//$title.="Listing All Orders"
		}
		else
		if($rad_sel==2)
		{
			$title="Product Wise Report Of ".$prdct_name;
			if($sel_list==1)
			$title.=" Listing All Orders";
			else
			if($sel_list==2)
			$title.=" Listing Pending Orders";
			else
			if($sel_list==3)
			$title.=" Listing Delivered Orders";
		}
		else
		if($rad_sel==3)
		{
			$title="Company Wise Report Of ".$cmpany_name;
			if($sel_list==1)
			$title.=" Listing All Orders";
			else
			if($sel_list==2)
			$title.=" Listing Pending Orders";
			else
			if($sel_list==3)
			$title.=" Listing Delivered Orders";
		}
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
		
	});
	</script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script>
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
			else
			if(modsel==1 && (!document.getElementById("txt_value").value || avlu==""))
			{
				alert("Please Select Product");

				document.getElementById("txt_value").focus();
				return false;
			}
			else
			if(modsel==2 && (!document.getElementById("txt_mnfctr").value || avlu==""))
			{
				alert("Please Select A Manufacturer");

				document.getElementById("txt_mnfctr").focus();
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
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='purchase_report.php';
		}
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
			else
			if(radiosel==3)
			{
				window.open ('company_wise_pdf.php');
			}
		}
		function go_excel(radiosel)
		{
			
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
			if(radiosel==3)
			{
				window.open ('company_wise_excel.php');
			}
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
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>ORDER STATUS REPORT </b></td>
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
			<td colspan="3">
			<input type="radio" name="rad_wise" id="order" <?php if($rad_sel==1) { ?>checked <?php } ?> onClick="submit(this.form);" value="1">Order Wise
			<input type="radio" name="rad_wise" id="prdct" <?php if($rad_sel==2) { ?>checked <?php } ?> onClick="submit(this.form);" value="2">Product Wise
			<input type="radio" name="rad_wise" id="cmpany" <?php if($rad_sel==3) { ?>checked <?php } ?> onClick="submit(this.form);" value="3">Company Wise			</td>
            <td></td>
			<td width="10%"></td>
		</tr>
		<?php
		if($rad_sel==1)
		{
		?>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Enter Order Id</td>
			<td>:</td>
			<td><input type="text" name="txt_order" id="txt_order" value="<?php if($order_value) echo $order_value; ?>" class="txtboxlarge1">            </td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		<?php
		}
		else
		if($rad_sel==2)
		{
		?>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Product Name</td>
			<td>:</td>
			<td><input type="text" name="txt_prdct" id="txt_prdct" value="<?php if($prdct_name) echo $prdct_name; ?>" class="txtboxlarge1">            </td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		<?php
		}
		else
		if($rad_sel==3)
		{
		?>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Company Name</td>
			<td>:</td>
			<td><input type="text" name="txt_cmpany_nam" id="txt_cmpany_nam" value="<?php if($cmpany_name) echo $cmpany_name; ?>" class="txtboxlarge1"></td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		<?php
		}
		?>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Company Id</td>
			<td>:</td>
			<td><input type="text" name="txt_cmpany" id="txt_cmpany" value="<?php if($mnfactre) echo $mnfactre; ?>" class="txtboxreadonly" readonly="readonly">            </td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">List Type</td>
			<td>:</td>
			<td><select name="sel_list" id="sel_list" onChange="" class="txtboxmedium">
			<?php
			if($sel_list==1)
			{
			?>
			<option value="1" selected>All Orders</option>
			<option value="2">Pending Orders</option>
			<option value="3">Delivered Orders</option>
			<?php
			}
			else
			if($sel_list==2)
			{
			?>
			<option value="1">All Orders</option>
			<option value="2" selected>Pending Orders</option>
			<option value="3">Delivered Orders</option>
			<?php
			}
			else
			if($sel_list==3)
			{
			?>
			<option value="1">All Orders</option>
			<option value="2">Pending Orders</option>
			<option value="3" selected>Delivered Orders</option>
			<?php
			}
			?>
			</select>            </td>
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
		   <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
		<td width="1%">&nbsp;</td>
		<td width="1%"></td>
			
	</tr>
  </table>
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
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " 
			onClick="go_excel(<?php echo $rad_sel  ?>);">&nbsp;&nbsp;</td>
		</tr>
		
		</table>
		<table width="93%" align="center">
		<tr>
		<td>
		<?php
		if($rad_sel==1)
		{
		?>
		<table id="order_status_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		
		<th width="18%" >Type</th>
		<th width="20%" >Description</th>
		<th width="15%">Ordered Qty</th>
		<th width="15%">Received Qty</th>
		<th width="15%">Balance</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		
		<th width="18%" >Type</th>
		<th width="20%" >Description</th>
		<th width="15%">Ordered Qty</th>
		<th width="15%">Received Qty</th>
		<th width="15%">Balance</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#order_status_grid').DataTable({
					 "order": [ 2, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": true, "targets": 4 }],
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
	<?php
	}
	else
	if($rad_sel==2)  
	{
		if($prdct_name)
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
						 "columnDefs": [{ "orderable": true, "searchable": true, "targets": 4 }],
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
		else
		echo "<script> alert('choose product name');</script>";
	}
	else
	if($rad_sel==3)
	{
	?>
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
					 "order": [ 0, 'asc' ],
					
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
	<?php
	}
	?>
	</td>
	</tr>
	</table>
		<?php
				
			if($rad_sel==1)
			{
				$qry_sale="select * from godown.godown_order_d where product_index is not null";
				if($order_value)
				$qry=" and order_id='$order_value'";
				
				if($sel_list==2)
				{
					$qry_sale.=" and order_index IN(select order_index from godown.godown_order_m where status='Pending' and order_id='$order_value')";
					$qry.=" and order_index IN(select order_index from godown.godown_order_m where status='Pending' and order_id='$order_value')";
				}
				else
				if($sel_list==3)
				{
					$qry_sale.=" and order_index IN(select order_index from godown.godown_order_m where status='Delivered' and order_id='$order_value')";
					$qry.=" and order_index IN(select order_index from godown.godown_order_m where status='Delivered' and order_id='$order_value')";
				}
				$qry_sale.=$qry." order by order_dep_index desc";
				
			}
			else
			if($rad_sel==2)
			{
				$qry_sale="select * from godown.godown_order_m where order_index is not null";
				if($prdct_name)
				{
					$prdct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name'");
					if($prdct_index)
					$qry=" and order_index IN(select distinct order_index from godown.godown_order_d where product_index=$prdct_index)";
				
				}
				if($sel_list==2)
					$qry.=" and status='Pending'";
				else
				if($sel_list==3)
					$qry.=" and status='Delivered'";
				$qry_sale.=$qry." and app_status=3 order by ord_date";
			}
			else
			if($rad_sel==3)
			{
				$qry_sale="select * from godown.godown_order_m where order_index is not null";
				if($cmpany_name)
				{
					$comp_index=getAfield($conn,"comp_index","parameter.company_m","where company_name='$cmpany_name'");
					if($comp_index)
					$qry=" and comp_index='$comp_index'";
				}
				if($sel_list==2)
					$qry.=" and status='Pending'";
				else
				if($sel_list==3)
					$qry.=" and status='Delivered'";
				$qry_sale.=$qry." and app_status=3 order by ord_date";
			}
				
			$_SESSION['qry_status_grid'] = $qry;
			//echo $qry_sale;
			$_SESSION['qry_status_rprt'] = $qry_sale;
			$_SESSION['prdct']=$prdct_index;
			$sql_pro=pg_query($conn,$qry_sale);
			$numrows=pg_num_rows($sql_pro);
		}
		?>
		
	</form>
</body>
</html>