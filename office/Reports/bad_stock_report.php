<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	include("../Accounts/mcpmscheque.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
/*********************************************************************/
	//echo $CurUsId;
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	
	//$counter_indx=8;
	if($counter_indx)
	$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");
/****************************************************************************************************************/
    if(isset($_POST['butn_show']))
	{
	$date1=isset($_POST['dated_from']) && htmlentities(pg_escape_string( trim($_POST['dated_from'])))? $_POST['dated_from'] :'';
	if($date1)
	$db_from=getdbdate($date1);
	$date2=isset($_POST['dated_to']) && htmlentities(pg_escape_string(trim($_POST['dated_to'] )))? $_POST['dated_to'] :'';
	if($date2)
	$db_to=getdbdate($date2);
	$counter_sel=isset($_POST['sel_counter']) && htmlentities(pg_escape_string(trim($_POST['sel_counter'] )))? $_POST['sel_counter'] :'';
	$distributor=isset($_POST['txt_distributor']) && htmlentities(pg_escape_string( trim($_POST['txt_distributor'])))? $_POST[
	   'txt_distributor'] :'';
	$distributor=trim($distributor);
	$distributor_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_id='$distributor'");
	$comp_id= isset($_POST["cmb_cmpny1"]) &&  htmlentities(pg_escape_string($_POST["cmb_cmpny1"])) ? $_POST["cmb_cmpny1"] : 0 ;
	//$comp_id=getAfield($conn,"comp_id","parameter.company_m","where comp_index='$comp_index'");
/****************************************************************************************************************/
	
	
		$d_type=isset($_POST['sel_categry']) && trim($_POST['sel_categry'] )? $_POST['sel_categry'] :0;
		if($d_type && !$counter_sel)
		{
			$categoryname=getAfield($conn,"categoryname","parameter.category","where categoryshort='$d_type'");
			
			$title=$categoryname." Stock Report of All Counters ";
		}
		if($counter_sel && $d_type)
		{
			$categoryname=getAfield($conn,"categoryname","parameter.category","where categoryshort='$d_type'");
			$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_sel");
			$title=$categoryname." Stock Report of ".$cuntr_id;
		  
		}
		if(!$d_type && $counter_sel)
		{
			$categoryname=getAfield($conn,"categoryname","parameter.category","where categoryshort='$d_type'");
			
			$title=$categoryname." Stock Report of ".$cuntr_id;
		}
		if($date1 && $date2)
		{
			$title .="  From  ".$date1."  To ".$date2;
		}
		else
		{
			$title .="  From  ".$date1;
		}
		if($search_by)
		$_SESSION['search_by']=$search_by;
		if($title)
		$_SESSION['title_exp']=$title;
		if($search_value)
		$_SESSION['search_value1']=$search_value;
		$_SESSION['rprt_typ']=$rprt_typ;
	}
/****************************************************************************************************************/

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
	
<!---------------------------------------------------------------------------------------------------------->
   <script  type="text/javascript"s>
	/*   $(function() {
		
		$( "#txt_distributor" ).autocomplete({
			source: 'searchdistributor.php',
			minLength:0
			});
		
	   });
	   */
	   
	     $(function() {
			$( "#txt_distributor" ).autocomplete({
			  source: '../Reports/searchdistributor.php',
			  minLength:0
			  });
	       });
		   function pdtauto()
		   {
		    $(function() {
			var sup_id=document.getElementById("txt_distributor").value;
			$( "#cmb_cmpny1" ).autocomplete({
			  source: '../Reports/searchcompany.php?funct='+sup_id,
			  minLength:0
			  });
	       });
	   		}
	  /*********************************************************/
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
	  /*********************************************************/
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='bad_stock_report.php';
		}
	  /*********************************************************/

		function go_pdf(date1,date2)
		{
			
			window.open ('bad_stock_pdf.php?datep1='+date1+'&datep2='+date2);
		}
	  /*********************************************************/

		function go_excel(date1,date2)
		{
			
			window.open ('bad_stock_excel.php?datep1='+date1+'&datep2='+date2);
		}
	  /*********************************************************/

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
	  /*********************************************************/
	  function split_supplier(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_distributor").value=split_value[0];
		}
		 function split_company(value)
		{
		var split_value=value.split('***');
		document.getElementById("cmb_cmpny1").value=split_value[0];
		}
	</script>
<!---------------------------------------------------------------------------------------------------------->
	
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
<!---------------------------------------------------------------------------------------------------------->

</head>
<body>
<!---------------------------------------------------------------------------------------------------------->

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
<!---------------------------------------------------------------------------------------------------------->

	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
<!---------------------------------------------------------------------------------------------------------->
	
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		 <tr class="headerrow">
			<td colspan="3" align="center">Stock Transfer To Expiry</td>
	  </tr>
        <!---------------------------------------------------------------------------------------------------------->
		<tr>
		  <td class="labels"><fieldset class="fieldsetnew">
		  <table width="100%">
			 <tr>
		  		 <td colspan="5" ><legend>Search</legend></td>
		 		 <td></td>
		   	</tr>
			<!---------------------------------------------------------------------------------------------------------->

		<!-- <tr>
			<td width="18%" align="left"></td>
			<td align="left" class="tdtr"><input type="radio" name="rad_from" id="rad_from" value="1" <?php if($rprt_typ==1 || !$rprt_typ) { ?> checked <?php }?> onClick="submit(this.form);">Counter From</td>
			<td></td>
			<td class="tdtr"><input type="radio" name="rad_from" id="rad_from" value="2" <?php if($rprt_typ==2) { ?> checked <?php }?> onClick="submit(this.form);">Counter To</td>
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr> -->
        <!---------------------------------------------------------------------------------------------------------->

		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Counter</td>
			<td width="1%">:</td>
			<td width="27%"><select name="sel_counter" id="sel_counter" class="txtboxlarge1">
			<option value="0" selected>--Select--</option>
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
        <!---------------------------------------------------------------------------------------------------------->

		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Select Type </td>
			<td width="1%">:</td>
			<td width="27%"><select name="sel_categry" id="sel_categry" class="txtboxlarge1">
            <option value="0" selected>---select---</option>
			<?php
				LoadCombo($conn,"parameter.category","categoryshort","categoryname",$d_type,"order by categoryname"); 
			?>
			</select></td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
        <!---------------------------------------------------------------------------------------------------------->
        <tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Distributor</td>
			<td>:</td>
			<td><input type="text" name="txt_distributor" id="txt_distributor" 
                 value="<?php if($distributor) echo $distributor; ?>" class="txtboxlarge1"  onClick="loadProduct(this.value,'Distributor');" onChange="split_supplier(this.value);"> 
            </td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		 <tr id='cmb_cmpny_dis'>
		 <td width="18%" align="left">&nbsp;</td>
			<td align="left">Company</td>
			<td>:</td>
             <td>
           <input type="text" name="cmb_cmpny1" id="cmb_cmpny1" 
                 value="<?php if($comp_id) echo $comp_id; ?>" class="txtboxlarge1" onKeyPress="pdtauto();" onChange="split_company(this.value);"/>
         
           <!-- <select name="cmb_cmpny1" class="combo_small" id="cmb_cmpny1"  onBlur="load_product(this.value);">
		     <option value="0">--Select--</option>
             </select>-->
        </td>
        
       </tr>
    <!---------------------------------------------------------------------------------------------------------->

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
        <!---------------------------------------------------------------------------------------------------------->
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
	  <!---------------------------------------------------------------------------------------------------------->
	    </table>
        </fieldset></td>
        <td colspan="2"></td>
        </tr>
      <!---------------------------------------------------------------------------------------------------------->
       <tr>
		 <td align="center">
		   <input type="submit" name="butn_show" id="butn_show" class="button1m" value="Show" onClick="return fullvalid();"> 
		   <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
		 <td width="1%">&nbsp;</td>
		 <td width="1%"></td>
	  </tr>
      <!---------------------------------------------------------------------------------------------------------->

      <td class="labels"><fieldset class="fieldsetnew">
	   <table width="100%">
		 <tr>
			 <td colspan="2" ><legend>Bad Stock Details</legend></td>
			 <td width="10%"></td>
		</tr>
<!---------------------------------------------------------------------------------------------------------------------------->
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
<!---------------------------------------------------------------------------------------------------------->

		<table width="93%" align="center">
		 <tr>
		 <td>
		  <table id="bad_stck_grid" class="display"  cellspacing="0" width="100%" >
	       <thead>
	        <tr>
                <th width="18%" align="left">Date</th>
                <th width="20%" align="left">Product Name</th>
                <th width="18%" align="left">Type</th>
                <th width="15%" align="left">Batch Id</th>
                <th width="15%" align="left">Expiry Date</th>
                <th width="18%" align="left">Company Id</th>
                <th width="15%" align="left">Quantity</th>
                <th width="15%" align="left">Cost</th>
	      </tr>
	     </thead>
	     <tfoot>
	     <tr>
                <th width="18%" align="left">Date</th>
                <th width="20%" align="left">Product Name</th>
                <th width="18%" align="left">Type</th>
                <th width="15%" align="left">Batch Id</th>
                <th width="15%" align="left">Expiry Date</th>
                <th width="18%" align="left">Company Id</th>
                <th width="15%" align="left">Quantity</th>
                <th width="15%" align="left">Cost</th>
	   </tr>
	   </tfoot>
	  </table>
<!---------------------------------------------------------------------------------------------------------->
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#bad_stck_grid').DataTable({
					 "order": [ 6, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 7 }],
					"sAjaxSource": "bad_stck_grid.php"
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
<!---------------------------------------------------------------------------------------------------------->
	</td>
	</tr>
	</table>
<!---------------------------------------------------------------------------------------------------------->
<?php
				
	$qry_sale="select * from counter.counter_damaged_stock_d where cdamage_dep_index is not null";
	if($date1)
	{
		$qry=$qry_sale." and cdamage_index IN";
		$qry_grid.=" where cdamage_index IN ";
		if($date1 && $date2)
		{
			if($counter_sel  && $d_type)
			{
			  $qry.="(select cdamage_index from counter.counter_damaged_stock_m where counter_index='$counter_sel'  and
			       cdamage_date between '$db_from' and '$db_to' and dtype='$d_type' and app_status=3 and status='C')";
				   
			  $qry_grid.="(select cdamage_index from counter.counter_damaged_stock_m where counter_index='$counter_sel' 
			       and cdamage_date between '$db_from' and '$db_to' and dtype='$d_type' and app_status=3 and status='C')";
			}
			else if(!$counter_sel  && $d_type)
			{
			   $qry.="(select cdamage_index from counter.counter_damaged_stock_m where 
			       cdamage_date between '$db_from' and '$db_to' and dtype='$d_type' and app_status=3 and status='C')";
				   
			  $qry_grid.="(select cdamage_index from counter.counter_damaged_stock_m where cdamage_date between '$db_from' and '$db_to' 
			            and dtype='$d_type' and app_status=3 and status='C')";
			}
			else if( $counter_sel  && !$d_type)
			{
				$qry.="(select cdamage_index from counter.counter_damaged_stock_m where counter_index='$counter_sel' and
			       cdamage_date between '$db_from' and '$db_to'  and app_status=3 and status='C')";
				   
			   $qry_grid.="(select cdamage_index from counter.counter_damaged_stock_m where  counter_index='$counter_sel' 
			            and  cdamage_date between '$db_from' and '$db_to' and app_status=3 and status='C')";
			}
			else if( !$counter_sel  && !$d_type)
			{
			
					$qry.="(select cdamage_index from counter.counter_damaged_stock_m where 
			         cdamage_date between '$db_from' and '$db_to'  and app_status=3 and status='C')";
				   
			       $qry_grid.="(select cdamage_index from counter.counter_damaged_stock_m where 
				          cdamage_date between '$db_from' and '$db_to' and app_status=3 and status='C')";
			}
		}
		else
		{
			$qry.="(select cdamage_index from counter.counter_damaged_stock_m where counter_index='$counter_sel' and 
			        cdamage_date='$db_from' and dtype='$d_type' and app_status=3 and status='C')";
					
			$qry_grid.="(select cdamage_index from counter.counter_damaged_stock_m where counter_index='$counter_sel' and 
			            cdamage_date='$db_from' and dtype='$d_type' and app_status=3 and status='C')";
		}
	}
	if($distributor && $comp_id)
	{
	        $strup = strtoupper($distributor);
			$strlw = strtolower($distributor);
			$strfir = ucfirst($distributor);
			
		    $qry.="and  product_index IN (select product_index from  parameter.product_m where  comp_id 
			       IN(select comp_id from  parameter.supplier_d  where sup_id IN (SELECT sup_id  from  parameter.supplier_m 
					 where sup_id like '$strup%'or sup_id like '$strlw%' or  sup_id like '$strfir%')) and comp_id='$comp_id')";
					 
		   $qry_grid.="and  product_index IN (select product_index from  parameter.product_m where  comp_id 
			          IN(select comp_id from  parameter.supplier_d  where sup_id IN (SELECT sup_id  from  parameter.supplier_m 
					 where sup_id like '$strup%'or sup_id like '$strlw%' or  sup_id like '$strfir%')) and comp_id='$comp_id')";   
	}
	else if($distributor && !$comp_id)
	{
	        $strup = strtoupper($distributor);
			$strlw = strtolower($distributor);
			$strfir = ucfirst($distributor);
			
		    $qry.="and  product_index IN (select product_index from  parameter.product_m where  comp_id 
			       IN(select comp_id from  parameter.supplier_d  where sup_id IN (SELECT sup_id  from  parameter.supplier_m 
					 where sup_id like '$strup%'or sup_id like '$strlw%' or  sup_id like '$strfir%')))";
					 
		   $qry_grid.="and  product_index IN (select product_index from  parameter.product_m where  comp_id 
			          IN(select comp_id from  parameter.supplier_d  where sup_id IN (SELECT sup_id  from  parameter.supplier_m 
					 where sup_id like '$strup%'or sup_id like '$strlw%' or  sup_id like '$strfir%')))";   
	}
	else if(!$distributor && $comp_id)
	{
	        $strup = strtoupper($distributor);
			$strlw = strtolower($distributor);
			$strfir = ucfirst($distributor);
			
		    $qry.="and  product_index IN (select product_index from  parameter.product_m where  comp_id='$comp_id')";
					 
		   $qry_grid.="and  product_index IN (select product_index from  parameter.product_m where comp_id='$comp_id')";   
	}
	
	/****************************************************************************************/
			    //echo $qry;
				//echo $qry_grid;
  			    $_SESSION['qry_bad_stc'] =$qry;
				$_SESSION['qry_grid'] = $qry_grid;
}
?>
<!---------------------------------------------------------------------------------------------------------->
	  </table>
	</form>
</body>
</html>