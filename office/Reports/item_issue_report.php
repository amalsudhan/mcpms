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
/**********************************************************************************************************/
//POST VALUES
/**********************************************************************************************************/
	
	$date1=isset($_POST['dated_from']) && htmlentities(pg_escape_string(trim($_POST['dated_from'] )))? $_POST['dated_from'] :'';
	
	if($date1)$db_from=getdbdate($date1);
	
	$date2=isset($_POST['dated_to']) && htmlentities(pg_escape_string(trim($_POST['dated_to'])))? $_POST['dated_to'] :'';
	
	if($date2)$db_to=getdbdate($date2);
	
	$search_by=isset($_POST['sel_by']) && htmlentities(pg_escape_string(trim($_POST['sel_by'] )))? $_POST['sel_by'] :1;
	$search_value=isset($_POST['txt_value']) && htmlentities(pg_escape_string( trim($_POST['txt_value'])) )? $_POST['txt_value'] :'';
	$counter_sel=isset($_POST['sel_counter']) && htmlentities(pg_escape_string(trim($_POST['sel_counter'])) )? $_POST['sel_counter'] :0;
	$ptype=isset($_POST['ptype']) && htmlentities(pg_escape_string(trim($_POST['ptype'] )))? $_POST['ptype'] :'';

/**********************************************************************************************************************/
 if(isset($_POST['butn_show']))
 {
   $title="Item Issue Report   ";
	if($counter_sel)
	{
		$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_sel");
		$title .="  Of  ".$cuntr_id;
	}
	else
		$title .="  Of  Whole Counter";
	if($date1 && $date2)
	{
		$title_cnd="  From  $date1  To   $date2 ";
	}
	else
	{
		$title_cnd.="  From ".$date1;
	}
	$title.=$title_cnd;
	if($search_value)
	{
		if($search_by==1)
			$title_cnd='   Product Id : '.$search_value   ;
		else
		if($search_by==2)
			$title_cnd='   Description :'. $search_value  ;
		else
		if($search_by==3)
			$title_cnd='   Product Type :'. $search_value ;
		else
		if($search_by==4)
			$title_cnd='  Chemical Name  : '. $search_value ;
		else
		if($search_by==5)
		 $title_cnd='   Company Id   : '. $search_value;
		 else
		if($search_by==6)
		 $title_cnd='  Distributor  Name :'. $search_value ;
		 
		 $title.=$title_cnd;
		$title_cnd_d=$title;
	}
	else
	{
	$title_cnd_d=$title;
	}
	
	//echo $title_cnd_d;
	$_SESSION['title']=$title_cnd_d;
}
?>
<!-----------------------------------------DESIGN PART -------------------------------------------------------->

<html>
 <head>
  <title>MCPMS</title>
  
        <link rel="stylesheet" href="../css/jquery.css">
        <link type="text/css" rel="stylesheet" href="../css/extstyle.css">
        <link type="text/css"  rel="stylesheet" href="../css/mcpmsstyle.css">
        <link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
        <link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
        <link type="text/css"  rel="stylesheet" href="../js/jscalendar/calendar-win2k-cold-2.css">
  <!----------------------------------------------------------------------------------------------->
   
	    <script src="../js/jquery2.js"></script>
	    <script src="../js/jquery3.js"></script>
	    <script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	    <script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
        <script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	    <script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
        <script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
		<script type="text/javascript">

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
 	  /******************************************************************************/
		 function fullvalid()
		 {
			var date1s=document.getElementById("dated_from").value;
			var date2s=document.getElementById("dated_to").value;
			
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
	 /******************************************************************************/
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='item_issue_report.php';
		}
		/******************************************************************************/
		function go_pdf(date1,date2,serch_val,conutr)
		{
			
			window.open ('item_issue_pdf.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val+'&countr='+conutr);
		}
	 /******************************************************************************/
		function go_excel(date1,date2,serch_val,conutr)
		{
			
			window.open ('item_issue_excel.php?datep1='+date1+'&datep2='+date2+'&serch_val='+serch_val+'&countr='+conutr);
		}
		/******************************************************************************/
		function split_product(value)
		{
		document.getElementById("ptype").value='';
		var split_value=value.split('***');
		document.getElementById("txt_value").value=split_value[0];
		document.getElementById("ptype").value=split_value[1];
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
<!-----------------------------------------FORM START-------------------------------------------------------->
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
<!------------------------------------------------------------------------------------------------->

	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
	<input type="hidden" name="exp_trans_index" id="exp_trans_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
<!------------------------------------------------------------------------------------------------->
<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
 <tr class="headerrow">
    <td colspan="3" align="center"><b>ITEM WISE STOCK ISSUE REPORT </b></td>
 </tr>
 <tr>
   <!------------------------------------------------------------------------------------------------->

	<td class="labels"><fieldset class="fieldsetnew">
    <!------------------------------------------------------------------------------------------------->

	<table width="100%">
	<tr>
		<td colspan="5" ><legend>Search</legend></td>
	    <td></td>
	</tr>
	<!------------------------------------------------------------------------------------------------->
	<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Counter Id </td>
			<td width="1%">:</td>
			<td width="27%"><select name="sel_counter" id="sel_counter" class="txtboxlarge1">
			<option value="0" selected>--Select--</option>
			<?php  LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_sel,"where status='C' 
			order by counter_id asc"); ?>
			
			</select></td>
			<td width="10%"></td>
			<td width="25%"></td>
	</tr>
    <!------------------------------------------------------------------------------------------------->
	<tr>
			 <td width="18%" align="left">&nbsp;</td>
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
                  </script>   
              </td>
			  <td width="10%"></td>
			  <td width="25%"></td>
		</tr>
   <!------------------------------------------------------------------------------------------------->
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
   <!------------------------------------------------------------------------------------------------->
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Search By</td>
			<td>:</td>
			<td>
              <select name="sel_by" id="sel_by" class="txtboxlarge1">
              <option value="1" <?php if($search_by==1) print("selected"); ?>>Product Id</option>
              <option value="2" <?php if($search_by==2) print("selected"); ?>>Description</option>
              <option value="3" <?php if($search_by==3) print("selected"); ?>>Product Type</option>
              <option value="4" <?php if($search_by==4) print("selected"); ?>>Chemical Name</option>
              <option value="5" <?php if($search_by==5) print("selected"); ?>>Comp Id</option>
			  <option value="6" <?php if($search_by==6) print("selected"); ?>>Distributor</option>
              </select>
			  		    <input type="hidden" name="ptype" id="ptype" value="<?php if($ptype) echo $ptype; ?>" 

              </td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
	<!------------------------------------------------------------------------------------------------->
	<tr>
		<td width="18%" align="left">&nbsp;</td>
		<td align="left">Search Value</td>
		<td>:</td>
		<td><p>
		  <input type="text" name="txt_value" id="txt_value" value="<?php if($search_value) echo $search_value; ?>" 
            class="txtboxlarge1" onKeyPress="type_autocomplete();" onChange="split_product(this.value);"/>
		</p>
		 
                 
		       </td>
		<td width="10%"></td>
		<td width="25%"></td>
	</tr>
    <!------------------------------------------------------------------------------------------------->
	   </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
 <!------------------------------------------------------------------------------------------------->
  <tr>
		<td align="center">
		  <input type="submit" name="butn_show" id="butn_show" class="button1m" value="Show" onClick="return fullvalid();"> 
		   <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
		<td width="1%">&nbsp;</td>
		<td width="1%"></td>
			
	</tr>
<!------------------------------------------------------------------------------------------------->

  </table>
<!------------------------------------------------------------------------------------------------->
  <table>
<?php
if(isset($_POST['butn_show']))
{
?>
<tr>
	<td width="71%"></td>
	<td width="19%"></td>
	<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
		onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>','<?php echo $search_value ?>',<?php echo $counter_sel ?>);">&nbsp;
		<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;" 
        style="cursor:pointer " onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>','<?php echo $search_value ?>',
		<?php echo $counter_sel ?>);">&nbsp;&nbsp;</td>
</tr>
</table>
<!------------------------------------------------------------------------------------------------->
<table width="93%" align="center">
<tr>
  <td>
	<table id="item_issue_grid" class="display"  cellspacing="0" width="100%" >
	 <thead>
	   <tr>
            <th width="18%" >Product Name</th>
            <th width="20%" >Issue Date</th>
            <th width="20%" >Issue Id</th>
			 <th width="20%" >Counter</th>
            <th width="15%">Batch</th>
            <th width="15%">Expiry</th>
            <th width="15%">Qty</th>
	  </tr>
	 </thead>
	 <tfoot>
	  <tr>
            <th width="18%" >Product Name</th>
            <!-- <th width="18%" >Type</th>
            <th width="18%" >Company Id</th> -->
            <th width="20%" >Issue Date</th>
            <!-- <th width="20%" >Counter</th> -->
            <th width="20%" >Issue Id</th>
			<th width="20%" >Counter</th>
            <th width="15%">Batch</th>
            <th width="15%">Expiry</th>
            <th width="15%">Qty</th>
	</tr>
	</tfoot>
	</table>
 <!------------------------------------------------------------------------------------------------->
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#item_issue_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 6 }],
					"sAjaxSource": "item_issue_grid.php"
				});
				
		  		$('#item_issue_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#item_issue_grid tbody,tfoot').css(
				{
				'font-size':'small'
				}
				
				);
				
		});
	</script>
	</td>
	</tr>
	</table>
<!------------------------------------------------------------------------------------------------->
<?php
/**************************************************************************************************/
//QUERY FOR PDF,EXCEL AND GRID
/**************************************************************************************************/

	$qry_sale="select * from godown.counter_issue_d  where product_index IN";
	$qry="select product_index from parameter.product_m where product_index is not null";
	//echo "==========".$search_by;
	if($search_by==1)
	{
		if($search_value)
		{
			$strup = strtoupper($search_value);
			$strlw = strtolower($search_value);
			$strfir = ucfirst($search_value);
			$qry .=" and product_id like '$strup%' or product_id like '$strlw%' or product_id like '$strfir%'";
		}
	}
	elseif($search_by==2)
	{
		if( $search_value)
		{
			$strup = strtoupper($search_value);
			$strlw = strtolower($search_value);
			$strfir = ucfirst($search_value);
			if($ptype)
			$qry .=" and description ='$strup' or description='$strlw' or description='$strfir' and ptype='$ptype'";
			else
			$qry .=" and description ='$strup' or description ='$strlw' or description ='$strfir' ";
		}
	}
	elseif($search_by==3)
	{
		if($search_value)
		{
			$strup = strtoupper($search_value);
			$strlw = strtolower($search_value);
			$strfir = ucfirst($search_value);
			$qry .=" and ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%'";
		}
	}
	elseif($search_by==4)
	{
		if($search_value)
		{
			$strup = strtoupper($search_value);
			$strlw = strtolower($search_value);
			$strfir = ucfirst($search_value);
			$qry .=" and chemical_name like '$strup%' or chemical_name like '$strlw%' or chemical_name like '$strfir%'";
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
			$qry .=" and comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%'";
		}
	}
	elseif($search_by==6)
	{
		if($search_value)
		{
			$strup = strtoupper($search_value);
			$strlw = strtolower($search_value);
			$strfir = ucfirst($search_value);
			
		    $qry.=" and comp_id IN(select comp_id from  parameter.supplier_d  
		             where sup_id IN (SELECT sup_id  from  parameter.supplier_m 
					 where sup_id like '$strup%'or sup_id like '$strlw%' 
					 or  sup_id like '$strfir%'))";
		}
	}
					
	if($date1)
	{
		if($counter_sel)
		{
			$qry_sale=$qry_sale."($qry) and issue_index IN(select issue_index from godown.counter_issue_m
								 where counter_index='$counter_sel' and app_status=3";
			$qry_grid="($qry) and issue_index IN(select issue_index from godown.counter_issue_m 
		                 where counter_index='$counter_sel' and app_status=3";
		}
		else
		{
			$qry_sale=$qry_sale."($qry) and issue_index IN(select issue_index from godown.counter_issue_m 
			           where issue_index is not null and app_status=3";
			$qry_grid="($qry) and issue_index IN(select issue_index from godown.counter_issue_m
			           where issue_index is not null and app_status=3";
	    }
		if($date1 && $date2)
		{
			$qry_sale.=" and issue_date between '$db_from' and '$db_to')";
			$qry_grid.=" and issue_date between '$db_from' and '$db_to')";
		}
		elseif($date1)
		{
			$qry_sale.=" and issue_date='$db_from')";
			$qry_grid.=" and issue_date='$db_from')";
		}
	 }
	$qry_sale.=" order by issue_dep_index desc";
	
	$_SESSION['qry_grid'] = $qry_grid;
	$_SESSION['qry_item_issu'] = $qry_sale;
	if($search_by)
	$_SESSION['search_by']=$search_by;
	if($title_cnd_d)
	$_SESSION['title_issue_item']=$title_cnd_d;
	if($search_value)
	$_SESSION['search_value1']=$search_value;
	$_SESSION['rprt_typ']=$rprt_typ;
}
?>
</form>	
</body>
</html>       

		
