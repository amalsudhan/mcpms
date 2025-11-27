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
	$today =  date('d/m/Y');
$frm_date_dflt=date("d/m/Y", strtotime("-1 month"));
$rad_sel=isset($_POST['rad_wise']) && trim($_POST['rad_wise'] )? $_POST['rad_wise'] :1; 

$frm_date  = isset($_POST["frm_date"]) && $_POST["frm_date"] ? test_input($_POST["frm_date"]) : '';

$to_date  = isset($_POST["to_date"]) && $_POST["to_date"] ? test_input($_POST["to_date"]) : '' ;

$product_index = isset($_POST["cmb_prdct"]) && $_POST["cmb_prdct"] ? $_POST["cmb_prdct"] : 0 ;
	//$counter_indx=8;
	$rad_sel=isset($_POST['rad_wise']) && trim($_POST['rad_wise'] )? $_POST['rad_wise'] :1;
	$sel_list=isset($_POST['sel_list']) && trim($_POST['sel_list'] )? $_POST['sel_list'] :1;
	
	if(isset($_POST['butn_show']))
	{
	$_SESSION['frm_date'] = $frm_date;
$_SESSION['to_date'] = $to_date;
$_SESSION['comp_index'] = $comp_index;
$_SESSION['sup_index'] = $sup_index; 
$_SESSION['prod_index'] = $product_index;
$_SESSION['show_type'] = $show_type;
$_SESSION['rad_sel'] = $rad_sel;
		$order_value=isset($_POST['txt_order']) && trim($_POST['txt_order'] )? $_POST['txt_order'] :'';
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
			<input type="radio" name="rad_wise" id="order" <?php if($rad_sel==1) { ?>checked <?php } ?> onClick="submit(this.form);" value="1">Slow Moving
			<input type="radio" name="rad_wise" id="prdct" <?php if($rad_sel==2) { ?>checked <?php } ?> onClick="submit(this.form);" value="2">Fast Moving
			<input type="radio" name="rad_wise" id="cmpany" <?php if($rad_sel==3) { ?>checked <?php } ?> onClick="submit(this.form);" value="3">No Sale		</td>
           </td>
            <td></td>
			<td></td>
			<td width="10%"></td>
		</tr>
		 <tr>
        <td class="fontlabel">From Date </td>
        <td> <input type="text" name="frm_date" id="frm_date" value="<?php if($frm_date ) print($frm_date); else echo $frm_date_dflt;?>" onBlur="checkDate(this);">
		  <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
                        <script type="text/javascript">
				Calendar.setup({
				inputField : "frm_date",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			    </script></td>
      </tr>
      <tr>
        <td width="29%" class="fontlabel">To Date </td>
        <td width="71%">          <input type="text" name="to_date" id="to_date" value="<?php  if($to_date ) print($to_date); else echo $today;?>" onBlur="checkDate(this);">
		 <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
                        <script type="text/javascript">
				Calendar.setup({
				inputField : "to_date",
				ifFormat : "%d/%m/%Y",
				button : "cal2"
				}); 
			    </script></td>
      </tr>
     <tr>
        <td>&nbsp;</td>
        <td><input name="show_report" type="submit" class="button" id="show_report" value="Show">
		<input name="btn_clear" id="btn_clear"  type="reset" class="button" i value="Clear" onClick ="window.parent.location.href='slow_fast_reg.php';" ></td>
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
		if(isset($_POST['show_report']))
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
		<table id="slow_fast_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		
		<th scope="col">Product Name</th>
		 <th scope="col">Batch ID</th>
		<th scope="col">Selling Rate</th>
		<th scope="col">Sales Quantity</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		
		<th scope="col">Product Name</th>
		 <th scope="col">Batch ID</th>
		<th scope="col">Selling Rate</th>
		<th scope="col">Sales Quantity</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#slow_grid').DataTable({
					 "order": [ 2, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": true, "targets": 3}],
					"sAjaxSource": "slow_grid.php"
				});
				
		  		$('#slow_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#slow_grid tbody,tfoot').css(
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
		
		?>
		<table id="fast_grid" class="display"  cellspacing="0" width="100%" >
		<thead>
		  <tr >
			
		<th scope="col">Product Name</th>
		 <th scope="col">Batch ID</th>
		<th scope="col">Selling Rate</th>
		<th scope="col">Sales Quantity</th>
		</tr>
		 </thead>
		 <tfoot>
		  <tr >

		<th scope="col">Product Name</th>
		 <th scope="col">Batch ID</th>
		<th scope="col">Selling Rate</th>
		<th scope="col">Sales Quantity</th>
			
		</tr>
		</tfoot>
		</table>
		<script type="text/javascript">
			$(document).ready(
			function(){
					$('#fast_grid').DataTable({
						 "order": [ 1, 'asc' ],
						
						 "processing": true,
						"serverSide": true,
						 "columnDefs": [{ "orderable": true, "searchable": true, "targets": 3 }],
						"sAjaxSource": "fast_grid.php"
					});
					
					$('#fast_grid thead').css(
					{
					'cursor':'pointer',
					'font-size':'small'
					}
					);
					$('#fast_grid tbody,tfoot').css(
					{
					
					'font-size':'small'
					}
					
					);
					
			});
		</script>
		<?php
		
	}
	else
	if($rad_sel==3)
	{
	?>
	<table id="nosale_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		
		<th scope="col">Product Name</th>
		 <th scope="col">Batch ID</th>
		<th scope="col">Selling Rate</th>
		<th scope="col">Sales Quantity</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		
		<th scope="col">Product Name</th>
		 <th scope="col">Batch ID</th>
		<th scope="col">Selling Rate</th>
		<th scope="col">Sales Quantity</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#nosale_grid').DataTable({
					 "order": [ 0, 'asc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": true, "targets": 3 }],
					"sAjaxSource": "nosale_grid.php"
				});
				
		  		$('#nosale_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#nosale_grid tbody,tfoot').css(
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
				$qry_sale="select product_index,batch_id,mrp,sum(quantity) as total from counter.sales_d where product_index is not null ";
				if($frm_date && $to_date)
				{
				$dbfrmdate = getdbdate($frm_date); 
				$dbtodate = getdbdate($to_date);
				$qry_sale.=$qry_sale."and product_index IN(select product_index from counter.sales_d where DATE(created) >'$dbfrmdate' and 
					  DATE(created) < '$dbtodate' )";
				$qry_grid.=$qry_sale."and product_index IN(select product_index from counter.sales_d where DATE(created) >'$dbfrmdate' and 
					  DATE(created) < '$dbtodate' )";
				}
			}
			else
			if($rad_sel==2)
			{
				$qry_sale="select product_index,batch_id,mrp,sum(quantity) as total from counter.sales_d where product_index is not null group by product_index,batch_id,mrp order by  total desc";
				if($dbfrmdate && $dbtodate)
				{
				$qry_sale.=$qry_sale."and product_index IN(select product_index from counter.sales_d where DATE(created) >'$dbfrmdate' and 
					  DATE(created) < '$dbtodate' )";
				$qry_grid.=$qry_sale."and product_index IN(select product_index from counter.sales_d where DATE(created) >'$dbfrmdate' and 
					  DATE(created) < '$dbtodate' )";
				}
				
			}
			else
			if($rad_sel==3)
			{
			$qry_sale="select product_index,batch_id,mrp,sum(quantity) as total from counter.sales_d where product_index is not null";
				$qry_sale="SELECT product_index,stock_godown_m_index,sel_price as mrp,batch_id FROM godown.stock_godown_m WHERE product_index NOT IN (SELECT product_index FROM counter.sales_d where DATE(created) >'$dbfrmdate' and 
					  DATE(created) < '$dbtodate') and stock_godown_m_index in(select stock_godown_m_index from godown.stock_godown_d
					  where (counter_quantity-sales_quantity>0)group by stock_godown_m_index)";
			   $qry_grid="SELECT product_index,stock_godown_m_index,sel_price as mrp,batch_id FROM godown.stock_godown_m WHERE product_index NOT IN (SELECT product_index FROM counter.sales_d where DATE(created) >'$dbfrmdate' and 
			   DATE(created) < '$dbtodate') and stock_godown_m_index in(select stock_godown_m_index from godown.stock_godown_d
			   where (counter_quantity-sales_quantity>0)group by stock_godown_m_index)";
			}
				
			$_SESSION['qry_status_grid'] = $qry_grid;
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