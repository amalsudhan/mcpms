<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
/***************************************************************************************/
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
/********************************************************************************************************/
// post Data
/********************************************************************************************************/
	$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");
	
	$date1=isset($_POST['dated_from']) &&htmlentities(pg_escape_string( trim($_POST['dated_from'])))? $_POST['dated_from'] :'';
	if($date1)$db_from=getdbdate($date1);
	$date2=isset($_POST['dated_to']) && htmlentities(pg_escape_string(trim($_POST['dated_to'] )))? $_POST['dated_to'] :'';
	if($date2)$db_to=getdbdate($date2);
	
	$counter_sel=isset($_POST['sel_counter']) && htmlentities(pg_escape_string(trim($_POST['sel_counter'] )))? $_POST['sel_counter'] :0;
	$distributor=isset($_POST['txt_distributor']) && htmlentities(pg_escape_string( trim($_POST['txt_distributor'])))? $_POST[ 
	 'txt_distributor'] :'';
	$distributor=trim($distributor);
	$distributor_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_id='$distributor'");
	
/********************************************************************************************************/
	$title.="Unsaved Issue Stock Report On : ";
	if($date1 && $date2)
	{
		$title.= $date1."   TO   ".$date2;
	}
	else
	{
		$title.="   ".$date1;
	}
	if($counter_sel)
	{
		$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_sel");
		$title.="  For  ".$cuntr_id;
		
	}
	else
	{
	 $title.="  For  Whole Counter ";
	}
	if($distributor)
	{
		 $title.="   And  Distributor Name : ".$distributor_name;
	}
	//$title.=$title_cnd_d;
	
/********************************************************************************************************/

	//echo $title_cnd_d;
	if(isset($_POST['butn_show']))
	{
		if($search_by)
		$_SESSION['search_by']=$search_by;
		if($title)
		$_SESSION['title_issue_item']=$title;
		
	}
?>
<!------------------------------------------------------------------------------------------------------>
<html>
<head>
	<title>Govt.Medical College Hospital</title>
    
     <link rel="stylesheet" href="../css/jquery.css">
     <link type="text/css" rel="stylesheet" href="../css/extstyle.css">
     <link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
     <link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
<!------------------------------------------------------------------------------------------------------>

	 <script src="../js/jquery2.js"></script>
	 <script src="../js/jquery3.js"></script>
     <script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	 <script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	 <script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	 <script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	 <script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
<!------------------------------------------------------------------------------------------------------>

	<script type="text/javascript">
	$(function() {

		$( ".txtboxlarge1" ).autocomplete({
		source: 'searchmeterial.php',
		minLength: 1
		});
		
		$( ".txtboxavrg12" ).autocomplete({
		source: 'searchmunit.php',
		minLength: 1
		});
		
		$( "#txt_distributor" ).autocomplete({
			source: 'searchdistributor.php',
			minLength:0
			});
		
	});
	/****************************************************************************/	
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
	/****************************************************************************/	
		
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='unsaved_issue_report.php';
		}
	/****************************************************************************/	
	
		function go_pdf(date1,date2,conutr)
		{
			
			window.open ('unsaved_issue_pdf.php?datep1='+date1+'&datep2='+date2+'&countr='+conutr);
		}
	/****************************************************************************/	

		function go_excel(date1,date2,conutr)
		{
			
			window.open ('unsaved_issue_excel.php?datep1='+date1+'&datep2='+date2+'&countr='+conutr);
		}
		function split_supplier(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_distributor").value=split_value[0];
		}
	</script>
<!--------------------------------------------------------------------------------------------->
	
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
</head>
<!--------------------------------------------------------------------------------------------->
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
<!--------------------------------------------------------------------------------------------->

	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
	<input type="hidden" name="exp_trans_index" id="exp_trans_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
   <!--------------------------------------------------------------------------------------------->

	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>UNSAVED ISSUE STOCK REPORT </b></td>
		</tr>
  <!--------------------------------------------------------------------------------------------->
		<tr>
		  <td class="labels"><fieldset class="fieldsetnew">
		  <table width="100%">
			<tr>
		  		<td colspan="5" ><legend>Search</legend></td>
		 		 <td></td>
		  	</tr>
		   <!--------------------------------------------------------------------------------------------->
		    <tr>
			   <td width="15%" align="left">&nbsp;</td>
			   <td width="14%" align="left">Counter Id </td>
			   <td width="2%">:</td>
			   <td width="37%">
                <select name="sel_counter" id="sel_counter"  class="txtboxlarge1">
			     <option value="0" selected>--Select--</option>
			     <?php  LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_sel,"where status='C'
			     order by counter_id asc"); ?>
			   </select>               </td>
		      <td width="7%"> </td>
		      <td width="25%"></td>
		   </tr>
       <!--------------------------------------------------------------------------------------------->
           <tr>
			 <td align="left">&nbsp;</td>
			 <td>Distributor</td>
			 <td>:</td>
			 <td width="37%">
             <input type="text" name="txt_distributor" id="txt_distributor" 
                 value="<?php if($distributor) echo $distributor; ?>" class="txtboxlarge1" onChange="return split_supplier(this.value);">             </td>
			<td width="7%"></td>
		</tr>
      <!--------------------------------------------------------------------------------------------->
		<tr>
			<td width="15%" align="left">&nbsp;</td>
			<td align="left">From Date</td>
			<td>:</td>
			<td>
            <input type="text" name="dated_from" id="dated_from" value="<?php if($date1) echo $date1; else  echo $curnt_date;?>"
            onBlur="checkDate(this);" autofocus="autofocus" maxlength="10" class="txtboxlarge1"><img src="../images/cal.gif" width="26" 
            height="18" border="0" align="absmiddle" id="cal1"/>
             <script type="text/javascript">
				Calendar.setup({
				inputField : "dated_from",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			 </script>            </td>
			<td width="7%"></td>
			<td width="25%"></td>
		</tr>
     <!--------------------------------------------------------------------------------------------->
	    <tr>
			<td width="15%" align="left">&nbsp;</td>
			<td align="left">To Date</td>
			<td>:</td>
			<td>
            <input type="text" name="dated_to" id="dated_to" value="<?php if($date2) echo $date2; else  echo $curnt_date;?>" 
            onBlur="checkDate(this);" autofocus="autofocus" maxlength="10" class="txtboxlarge1"><img src="../images/cal.gif"
             width="26" height="18" border="0" align="absmiddle" id="cal12"/>
            <script type="text/javascript">
				Calendar.setup({
				inputField : "dated_to",
				ifFormat : "%d/%m/%Y",
				button : "cal12"
				}); 
			  </script>            </td>
			<td width="7%"></td>
			<td width="25%"></td>
		</tr>
     <!--------------------------------------------------------------------------------------------->
	 </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
<!--------------------------------------------------------------------------------------------->
  <tr>
		<td align="center">
		  <input type="submit" name="butn_show" id="butn_show" class="button1m" value="Show" onClick="return fullvalid();"> 
		   <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
		<td width="1%">&nbsp;</td>
		<td width="1%"></td>
	</tr>
  </table>
  <table>
<!------------------------------------------------------------------------------------------>
<?php
if(isset($_POST['butn_show']))
{
?>
<tr>
  <td width="71%"></td>
  <td width="19%"></td>
  <td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
	  onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>',<?php echo $counter_sel ?>);">&nbsp;
	  <img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " 
      onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>',<?php echo $counter_sel ?>);">&nbsp;&nbsp;</td>
</tr>
<!------------------------------------------------------------------------------------------>
</table>
<table width="93%" align="center">
<tr>
 <td>
  <table id="unsave_issue_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr>
		<th width="18%" >Issue Id</th>
		<th width="20%" >Issue Date</th>
		<th width="20%" >Counter</th>
		<th width="15%">Order Id</th>
  	 </tr>
	 </thead>
	 <tfoot>
	  <tr>
		<th width="18%" >Issue Id</th>
		<th width="20%" >Issue Date</th>
		<th width="20%" >Counter</th>
		<th width="15%">Order Id</th>
	 </tr>
	</tfoot>
	</table>
<!------------------------------------------------------------------------------------------>

	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#unsave_issue_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": true, "targets": 3 }],
					"sAjaxSource": "unsave_issue_grid.php"
				});
				
		  		$('#unsave_issue_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#unsave_issue_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
	</td>
	</tr>
	</table>
<!--------------------------------------------------------------------------------------------->
<?php
	$qry_sale="select * FROM godown.counter_issue_m where status='P'";
	
	
     $qry=" AND issue_index IN(SELECT issue_index  FROM godown.counter_issue_d 
	        WHERE product_index IN(select product_index FROM godown.counter_issue_d 
			WHERE product_index IN(select product_index FROM parameter.product_m 
			WHERE product_index is not null AND comp_id IN(select a.comp_id FROM
			parameter.product_m  as a, parameter.supplier_d as b
		    ,parameter.supplier_m as c
		    WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id like '$strup%' ))";	
		   	
	if($date1)
	{
	  if($counter_sel)
	  {
		$qry_sale=$qry_sale."and counter_index='$counter_sel'";
		$qry_grid="and counter_index='$counter_sel'";
	  }
	  if($date1 && $date2)
	  {
		$qry_sale.=" and issue_date between '$db_from' and '$db_to'";
		$qry_grid.=" and issue_date between '$db_from' and '$db_to'";
	  }
	  elseif($date1)
	  {
		$qry_sale.=" and issue_date='$db_from'";
		$qry_grid.=" and issue_date='$db_from'";
	  }
	  if($distributor)
	  {
	  		$strup = strtoupper($distributor);
			$strlw = strtolower($distributor);
			$strfir = ucfirst($distributor);
	  
	  
	  	$qry_sale.=" AND issue_index IN(SELECT issue_index  FROM godown.counter_issue_d 
	                 WHERE product_index IN(select product_index FROM godown.counter_issue_d 
			         WHERE product_index IN(select product_index FROM parameter.product_m 
			         WHERE product_index is not null AND comp_id IN(select a.comp_id FROM
			         parameter.product_m  as a, parameter.supplier_d as b
		             ,parameter.supplier_m as c
		             WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id like '$strup%' )))) ";
					 
        $qry_grid.=" AND issue_index IN(SELECT issue_index  FROM godown.counter_issue_d 
	                 WHERE product_index IN(select product_index FROM godown.counter_issue_d 
			         WHERE product_index IN(select product_index FROM parameter.product_m 
			         WHERE product_index is not null AND comp_id IN(select a.comp_id FROM
			         parameter.product_m  as a, parameter.supplier_d as b
		             ,parameter.supplier_m as c
		             WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id like '$strup%' )))) ";

	  }
	}//	if($date1)

	$qry_sale.=" order by issue_index desc";
				
	$_SESSION['qryu_grid'] = $qry_grid;
   // echo $qry_sale;
	$_SESSION['qry_unsav_issu'] = $qry_sale;
	$sql_pro=pg_query($conn,$qry_sale);
	$numrows=pg_num_rows($sql_pro);
 }//if(isset($_POST['butn_show']))

?>
<!--------------------------------------------------------------------------------------------->
</form>
</body>
</html>