<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	include("../Counter/salesajax.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
    $Curentdate_hi=date('d-m-Y');
	$CurUsId=getCurUserId();
	//echo $CurUsId;
	
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	/*if($counter_indx)
	$counter_indx=$counter_indx;
	else
	$counter_indx=8;*/
	//$counter_indx=8;
	if($counter_indx)
	$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");
	//function BeDateToTimeStamp($dDate)
	$date1=$curnt_date;//isset($_POST['dated_from']) && trim($_POST['dated_from'] )? $_POST['dated_from'] :'';//$Curentdate_hi;//
	if($date1)
		 $db_from=getdbdate($date1);


	$date2_TimeStamp=BeDateToTimeStamp($Curentdate_hi);//isset($_POST['dated_to']) && trim($_POST['dated_to'] )? $_POST['dated_to'] :'';
    if($date2_TimeStamp)
    {
       $date2=dateadd($date2_TimeStamp,"M","3");

    }
	if($date2)
     $db_to=getdbdate($date2);
	$counter_sel=isset($_POST['sel_counter']) && trim($_POST['sel_counter'] )? $_POST['sel_counter'] :'';
    $companyid=isset($_POST['sel_company']) && trim($_POST['sel_company'] )? $_POST['sel_company'] :0;
	$_SESSION['sel_company']=$companyid;

	//echo "<br>COMPANY".$companyid;

	$shift_sel=isset($_POST['sel_shift']) && trim($_POST['sel_shift'] )? $_POST['sel_shift'] :''; 
	$cost=isset($_POST['txt_cost']) && trim($_POST['txt_cost'] )? $_POST['txt_cost'] :'';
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
			
			if(!document.getElementById("sel_company").value)
			{
				alert("Please Select Company");
				document.getElementById("sel_company").focus();
				return false;
			}
			
		}
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='nearing_exp_counter_3.php';
		}
		function go_pdf(date1,date2,counter)
		{
			var company=document.getElementById("sel_company").value;
			window.open ('nearing_exp_counter_pdf_exp3.php?datep1='+date1+'&datep2='+date2+'&counter='+counter+'&company='+company);
		}
		function go_excel(date1,date2,counter)
		{
			var company=document.getElementById("sel_company").value;
			window.open ('nearing_exp_counter_excel_exp3.php?datep1='+date1+'&datep2='+date2+'&counter='+counter+'&company='+company);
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

	function LoadCombomultiple4c($conn,$TName ,$FiledCodeName ,$FieldDescName,$FieldDescName1,$SelectCode,$Cond,$ordby)
{
	$sql="select ". $FiledCodeName. "," .$FieldDescName. "," .$FieldDescName1 ." from ". $TName . " ". $Cond." ".$ordby ;
	//print $sql.$SelectCode;
	$sql1=pg_query($sql);
	while($row=pg_fetch_array($sql1))
	{
	$dispdata=$row[$FieldDescName].'*** '.$row[$FieldDescName1];
		if($row[$FiledCodeName]==$SelectCode)
			print("<option value=\"$row[$FiledCodeName]\" selected=\"selected\">$dispdata</option>");
		else
			print("<option value=\"$row[$FiledCodeName]\">$dispdata</option>");
	}
}

	?>
	<br><br><br><br>
	<input type="hidden" name="exp_trans_index" id="exp_trans_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>NEARING EXPIRY WITHIN THREE MONTHS</b></td>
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
			<td width="19%" align="left">Company </td>
			<td width="1%">:</td>
			<td width="27%"><select name="sel_company" id="sel_company"   >
			<option value=0>select</option>
			<?php
			//LoadCombomultiple4c($conn,"parameter.company_m","comp_index","comp_id","company_name",$companyid,"where  comp_index in(select comp_index from parameter.product_m where product_index in (select product_index from godown.stock_godown_m where expiry_date between '$db_from' and '$db_to' ))"," order by comp_id ");
             //select comp_index,company_name from parameter.company_m where comp_index!=0 
			 LoadCombomultiple4c($conn,"parameter.company_m","comp_index","comp_id","company_name",$companyid,"where  comp_index in(select comp_index from parameter.product_m where product_index in (select product_index from godown.stock_godown_m where expiry_date between '$db_from' and '$db_to'   and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where (counter_quantity-sales_quantity)>0) ))"," order by comp_id ");



               ?>
			</select>
			</td>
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


  <td class="labels"><fieldset class="fieldsetnew">
	<table width="100%">
		<tr>
			
			<td colspan="2" ><legend>Details</legend></td>
			 <td width="10%"></td>
		</tr>
		<?php
		if($date1)
		{
		?>
		<tr>
			<td width="71%"></td>
			<td width="19%"></td>
			<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
			onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>',<?php echo $counter_sel ?>);">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>',<?php echo $counter_sel ?>);">&nbsp;&nbsp;</td>
		</tr>
		</table>
		
		
		<table id="neraing_exp_counter_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		
		<th width="18%" align="left">Product name</th>
		<th width="20%" align="left">Type</th>
		<th width="15%" align="left">Batch</th>
		<th width="15%" align="left">Expiry</th>
		<th width="15%" align="left">Company</th>
		<th width="15%" align="left">Quantity</th>
		<th width="15%" align="left">C.Rate</th>
		<th width="15%" align="left">T.Amount</th>

		
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		
		<th width="18%" align="left">Product name</th>
		<th width="20%" align="left">Type</th>
		<th width="15%" align="left">Batch</th>
		<th width="15%" align="left">Expiry</th>
		<th width="15%" align="left">Company</th>
		<th width="15%" align="left">Quantity</th>
		<th width="15%" align="left">C.Rate</th>
		<th width="15%" align="left">T.Amount</th>
	
	</tr>
	</tfoot>
	</table>
	
	<script type="text/javascript">
		$(document).ready(
		function(){

			var company=$('#sel_company').val();
				$('#neraing_exp_counter_grid').DataTable({
					 "order": [ 3, 'asc' ],
                     "pageLength": 1000,

					"processing": true,
					"serverSide": true,
					"columnDefs": [{ "orderable": false, "searchable": false, "targets": 7 }],
					"sAjaxSource": "nearing_exp_counter_grid_TT.php?company="+company
					
										
				});
				
		  		$('#neraing_exp_counter_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#neraing_exp_counter_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
			<?php
			if($counter_index)
			$counter_index=$counter_index;
			else
			$counter_index=$counter_sel;
			if($date1 && $date2)
			{
				
				
                    $counter_sel=0;
					if($counter_sel==0)
					{
						$c_str='';
					}
					
					
                    if($companyid)
                    $comp_cond="  and product_index in  (select product_index	from parameter.product_m where comp_index=$companyid )";
					else $comp_cond="";
					$qry="select * from  godown.stock_godown_m where expiry_date between '$db_from' and '$db_to' and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where $c_str (counter_quantity-sales_quantity)>0) $comp_cond order by expiry_date asc";
					$table_qry=pg_query($conn,"select * from  godown.stock_godown_m where expiry_date between '$db_from' and '$db_to' $cost and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where $c_str (counter_quantity-sales_quantity)>0) $comp_cond order by expiry_date asc");
					$qry_grid=" and expiry_date between '$db_from' and '$db_to' and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where $c_str (counter_quantity-sales_quantity)>0) $comp_cond";
					$qry_2="select * from  godown.stock_godown_m where expiry_date between '$db_from' and '$db_to' and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_d where $c_str (counter_quantity-sales_quantity)>0) $comp_cond ";
				
			}
//	echo "QRY>>>>>>>>>>..".$qry;
     //  echo "QRY2>>>>>>>>>>..". $qry_grid;
			$_SESSION['table_qry_exp_counter'] = $qry;
			$_SESSION['table_qry_exp_counter2'] = $qry_2;

			$_SESSION['qry_grid']=$qry_grid;
			$_SESSION['counter_sel'] = $counter_sel;
			$_SESSION['counter_index']=$counter_index;
			$numrows=pg_num_rows($table_qry);
			}
				?>
		
	</form>
</body>
</html>