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
	
	$date1=isset($_POST['dated_from']) && trim($_POST['dated_from'] )? $_POST['dated_from'] :'';
	if($date1)
	$db_from=getdbdate($date1);
	$date2=isset($_POST['dated_to']) && trim($_POST['dated_to'] )? $_POST['dated_to'] :'';
	if($date2)
	$db_to=getdbdate($date2);
	
	$counter_sel=isset($_POST['sel_counter']) && trim($_POST['sel_counter'] )? $_POST['sel_counter'] :'';
	
	$d_type=isset($_POST['sel_categry']) && trim($_POST['sel_categry'] )? $_POST['sel_categry'] :'';

	$select_field =  isset($_POST['cmb_search_item'] ) && $_POST['cmb_search_item'] ? trim($_POST['cmb_search_item']) : 0;
	$key_wrd =  isset($_POST['txt_keyword'] ) && $_POST['txt_keyword'] ? test_input($_POST['txt_keyword']) : "";
	$ptype =  isset($_POST['txt_type_value'] ) && $_POST['txt_type_value'] ? test_input($_POST['txt_type_value']) : "";
	$comp_id =  isset($_POST['txt_comp_value'] ) && $_POST['txt_comp_value'] ? test_input($_POST['txt_comp_value']) : "";

	if(isset($_POST['butn_show']))
	{
		
		if($d_type &&  $counter_sel)
		{
			$categoryname=getAfield($conn,"categoryname","parameter.category","where categoryshort='$d_type'");
			$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_sel");
			$title=$categoryname." Stock Report of ".$cuntr_id;
		}
		else if($d_type &&  !$counter_sel)
		{
			$categoryname=getAfield($conn,"categoryname","parameter.category","where categoryshort='$d_type'");
			$title=$categoryname." Stock Report  Of All Counter ";
		}
		else if(!$d_type && $counter_sel)
		{
			$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_sel");
			$title="  All  category  Stock Report of ".$cuntr_id;
		}
		if($date1 && $date2)
		{
		   if(!$d_type &&  !$counter_sel)
		   {
		     $title .=" Stock Report  Of All Counter   From  ".$date1." To ".$date2;
		    
		   }
		   else
		   {
		   
		   }
			$title .="  From  ".$date1." To ".$date2;
		}
		else
		{
			$title .=" From :-".$date1;
		}
		if($search_by)
		$_SESSION['search_by']=$search_by;
		if($title)
		$_SESSION['title_exp']=$title;
		if($search_value)
		$_SESSION['search_value1']=$search_value;
		$_SESSION['rprt_typ']=$rprt_typ;
	}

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

		function fullvalid()
		{
			var date1s=document.getElementById("dated_from").value;
			var date2s=document.getElementById("dated_to").value;
			/*if(document.getElementById("sel_categry").value==0)
			{
				alert("Please Select The Type");
				document.getElementById("sel_categry").focus();
				return false;
			}*/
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
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='bad_stock_exp.php';
		}
		function go_pdf(date1,date2)
		{
			
			window.open ('bad_stock_exp_pdf.php?datep1='+date1+'&datep2='+date2);
		}
		function go_excel(date1,date2)
		{
			
			window.open ('bad_stock_exp_excel.php?datep1='+date1+'&datep2='+date2);
		}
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
			<td colspan="3" align="center"><b>BAD STOCK REPORT </b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Search</legend></td>
		 		 <td></td>
		  	</tr>
			
		<!-- <tr>
			<td width="18%" align="left"></td>
			<td align="left" class="tdtr"><input type="radio" name="rad_from" id="rad_from" value="1" <?php if($rprt_typ==1 || !$rprt_typ) { ?> checked <?php }?> onClick="submit(this.form);">Counter From</td>
			<td></td>
			<td class="tdtr"><input type="radio" name="rad_from" id="rad_from" value="2" <?php if($rprt_typ==2) { ?> checked <?php }?> onClick="submit(this.form);">Counter To</td>
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr> -->
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Counter</td>
			<td width="1%">:</td>
			<td width="27%"><select name="sel_counter" id="sel_counter" >
            <option value="0"> </option>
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
			</select></td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Select Type </td>
			<td width="1%">:</td>
			<td width="27%"><select name="sel_categry" id="sel_categry">
            <option value="0"> </option>
			<option value="B" <?php if($d_type=='B') echo 'Selected';?>>Banned items</option>
			<option value="S" <?php if($d_type=='S') echo 'Selected';?>>Slow Moving items</option>
			<option value="D" <?php if($d_type=='D') echo 'Selected';?>>Damaged items</option>
			<option value="E" <?php if($d_type=='E') echo 'Selected';?>>Expired ites</option>
			<option value="V" <?php if($d_type=='V') echo 'Selected';?>>Batch variation</option>
            <option value="P" <?php if($d_type=='P') echo 'Selected';?>>Price Revision</option>
            <option value="W" <?php if($d_type=='W') echo 'Selected';?>>Without Order</option>
            
			</select></td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">From Date</td>
			<td>:</td>
			<td><input type="text" name="dated_from" id="dated_from" value="<?php if($date1) echo $date1; else  echo $curnt_date;?>" class="textboxsmall1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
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
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">To Date</td>
			<td>:</td>
			<td><input type="text" name="dated_to" id="dated_to" value="<?php if($date2) echo $date2; else  echo $curnt_date;?>" class="textboxsmall1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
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

		<tr>
			<td width="18%" align="left">&nbsp;</td>
            <td align="left">Search By</td>
            <td>:</td>
            <td>
            	<select name="cmb_search_item" class="combo_small" id="cmb_search_item">
					<option value="0" <?php if($select_field == 0) print ("selected"); ?>>Select</option>
					<option value="2" <?php if($select_field == 2) print ("selected"); ?>>Item Name</option>
					<option value="5" <?php if($select_field == 5) print ("selected"); ?>>Company</option>
				</select>
			</td>
        </tr>

        <tr>
        	<td width="18%" align="left">&nbsp;</td>
            <td align="left">Keyword to find</td>
            <td>:</td>
	        <td><input name="txt_keyword" type="search" class="txtbox" id="txt_keyword"  style="width:300px; "
	             value="<?php echo $key_wrd;?>"  onKeyPress="type_autocomplete();" onChange="split_company(this.value);"
	             onBlur="split_product(this.value);"/>
				 <input type="hidden" name="txt_type_value" id="txt_type_value" value="<?php if($ptype) echo $ptype; ?>" class="txtboxlarge1">
				 <input type="hidden" name="txt_comp_value" id="txt_comp_value" value="<?php if($comp_id) echo $comp_id; ?>" class="txtboxlarge1">
				 <input type="hidden" name="CRate_permission" id="CRate_permission" value="<?php echo $Crate_permission; ?>" class="txtboxlarge1">
			</td>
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
  <td class="labels"><fieldset class="fieldsetnew">
	<table width="100%">
		<tr>
			
			<td colspan="2" ><legend>Bad Stock Details</legend></td>
			 <td width="10%"></td>
		</tr>
		<?php
		if(isset($_POST['butn_show']))
		{
		?>
		<tr>
			<td width="71%"></td>
			<td width="19%"></td>
			<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
			onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>');">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " 
			onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>');">&nbsp;&nbsp;</td>
		</tr>
		</table>
		<table width="93%" align="center">
		<tr>
		<td>
		<table id="bad_stck_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		
		<th width="20%" align="left">Product Name</th>
		<th width="18%" align="left">Type</th>
		<th width="18%" align="left">Mfgr</th>
		<th width="15%" align="left">Batch Id</th>
		<th width="15%" align="left">Expiry Date</th>
		<th width="15%" align="left">C.Rate</th>
		<th width="15%" align="left">Quantity</th>
		<th width="15%" align="left">Cost</th>
		<th width="18%" align="left">Receipt Date</th>
		<th width="20%" align="left">Receipt Id</th>
		<th width="1%" align="right">Type</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		
		<th width="20%" align="left">Product Name</th>
		<th width="18%" align="left">Type</th>
		<th width="18%" align="left">Mfgr</th>
		<th width="15%" align="left">Batch Id</th>
		<th width="15%" align="left">Expiry Date</th>
		<th width="15%" align="left">C.Rate</th>
		<th width="15%" align="left">Quantity</th>
		<th width="15%" align="left">Cost</th>
		<th width="18%" align="left">Receipt Date</th>
		<th width="20%" align="left">Receipt Id</th>
		<th width="1%" align="right">Type</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#bad_stck_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 10 }],
					"sAjaxSource": "bad_stock_exp_grid.php"
				});
				
		  		$('#bad_stck_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#bad_stck_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
	</td>
	</tr>
	</table>
		
			<?php
				
				if($select_field==0)
				{
					$qry_sale="select * from godown.exgodown_receipt_d where xreceipt_index is not null";
					$qry_grid_new=' where ';
				}
				elseif($select_field==2)
				{
					if($ptype=='')
					{
						$qry_sale="select * from godown.exgodown_receipt_d where xreceipt_index is not null and product_index in(select product_index from parameter.product_m where lower(description) like lower('$key_wrd') and comp_id='$comp_id')";
						$qry_grid_new=" where xreceipt_index is not null and product_index in(select product_index from parameter.product_m where lower(description) like lower('$key_wrd') and comp_id='$comp_id') and ";
					}
					else
					{
						$qry_sale="select * from godown.exgodown_receipt_d where xreceipt_index is not null and product_index in(select product_index from parameter.product_m where lower(description) like lower('$key_wrd') and ptype='$ptype' and comp_id='$comp_id')";

						$qry_grid_new=" where xreceipt_index is not null and product_index in(select product_index from parameter.product_m where lower(description) like lower('$key_wrd') and ptype='$ptype' and comp_id='$comp_id') and";

					}
				}
				elseif($select_field==5)
				{
					$qry_sale="select * from godown.exgodown_receipt_d where xreceipt_index is not null and product_index in(select product_index from parameter.product_m where comp_index in
					(select comp_index from parameter.company_m where lower(comp_id) like lower('$key_wrd' ) ) )";

					$qry_grid_new=" where xreceipt_index is not null and product_index in(select product_index from parameter.product_m where comp_index in
					(select comp_index from parameter.company_m where lower(comp_id) like lower('$key_wrd' ) ) ) and ";
				}

				

				// print $qry_sale;	
				
				$qry=$qry_sale." and xreceipt_index IN (select xreceipt_index from godown.exgodown_receipt_m where ";
				
				$qry_grid="(select xreceipt_index from godown.exgodown_receipt_m where ";
				if($counter_sel && $d_type)
				{
				 $qry.=" counter_index='$counter_sel' and ptype='$d_type' and  ";
								
				 $qry_grid.=" counter_index='$counter_sel' and ptype='$d_type' and ";
				}
				else if($counter_sel && !$d_type)
				{
				  $qry.=" counter_index='$counter_sel' and  ";
								
				  $qry_grid.=" counter_index='$counter_sel' and  ";
				}
				else if(!$counter_sel && $d_type)
				if($d_type)
				{
				    $qry.=" ptype='$d_type' and ";
					$qry_grid.=" ptype='$d_type' and ";
				}
				if($date1 && $date2)
				{
					$qry.="xreceipt_date between '$db_from' and '$db_to' and status is null  order by xreceipt_date DESC)";
						
				     $qry_grid.="xreceipt_date between '$db_from' and '$db_to' and status is null)";
				}////if($date1 && $date2)
				else
				{
					$qry.=" xreceipt_date='$db_from' and status is null order by xreceipt_date DESC)";
						 
					$qry_grid.=" xreceipt_date='$db_from' and status is null )";
				}
				// print $qry_grid;
			    // print $qry;
			    // print $qry_grid_new;
				$_SESSION['qry_bad_stck']=$qry;
				$_SESSION['qry_grid'] = $qry_grid;
				$_SESSION['qry_grid_new'] = $qry_grid_new;
			}
			
				?>
		
	  </table>
		
	</form>
</body>
</html>