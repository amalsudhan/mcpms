<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	$conn=dbconnect();
/*****************************************************************************************************/
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
	}
	if($counter_indx)
	$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");
/*******************************************************************************************************/
	
	$date1=isset($_POST['start_dt']) && trim($_POST['start_dt'] )? $_POST['start_dt'] :'';
	if($date1)
	$db_from=getdbdate($date1);
	$date2=isset($_POST['end_dt']) && trim($_POST['end_dt'] )? $_POST['end_dt'] :'';
	if($date2)
	$db_to=getdbdate($date2);
	
	$sel_schedule=isset($_POST['sel_schedule']) && trim($_POST['sel_schedule'] )? $_POST['sel_schedule'] :'';
	$counter_sel=isset($_POST['sel_counter']) && trim($_POST['sel_counter'] )? $_POST['sel_counter'] :'';
	$search_by=isset($_POST['sel_by']) && trim($_POST['sel_by'] )? $_POST['sel_by'] :'';
	$search_value=isset($_POST['txt_value']) && trim($_POST['txt_value'] )? $_POST['txt_value'] :'';
		
	if($sel_schedule==1)
	{
	 $sel_schedule_name='H1';
	}
	else if($sel_schedule==2)
	{
	 $sel_schedule_name='H2';
	}
	
	if($counter_sel)
	{
	 $counter_name=getAfield($conn,"counter_name","parameter.counter_m","where counter_index=$counter_sel");
	}
/*********************************************************************************************************/
	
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
	/**************************************************************************/
	 function type_autocomplete()
	     {
				  
				  $(function()
				   {
					 $( "#txt_value" ).autocomplete({
					 source: function(request, response) {
					 $.getJSON
					 (

						"schedule_type.php",
						{ term:request.term, type:$('#sel_by').val() }, 
						 response
						);
					},
					minLength: 0
				});
			});
		  }
	/**************************************************************************/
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
	   /**************************************************************************/
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='product_schedule_rpt.php';
		}
		/**************************************************************************/

		function go_pdf()
		{
			window.open ('product_schedule_pdf.php');
		}
		/**************************************************************************/
		function go_excel()
		{
		window.open ('product_schedule_excel.php');
		}
		 function split_company(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_value").value=split_value[0];
		}
		
		function split_product(value)
		{
		var split_value=value.split('**');
		document.getElementById("txt_value").value=split_value[0];
		}
	   /*************************************************************************/
	</script>
<!---------------------------------------------------------------------------------------->	
<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
<!---------------------------------------------------------------------------------------->	

</head>
<body>
 <!---------------------------------------------------------------------------------------->	
 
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
   <!---------------------------------------------------------------------------------------->	

	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
	<!---------------------------------------------------------------------------------------->	

	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>Scheduled Drugs Report</b></td>
		</tr>
        <!---------------------------------------------------------------------------------------->	
		<tr>
		 <td class="labels"><fieldset class="fieldsetnew">
		  <table width="100%">
			<tr>
		  		<td colspan="5" ><legend>Search</legend></td>
		 		 <td></td>
		  	</tr>
		<!---------------------------------------------------------------------------------------->	
		
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Schedule</td>
			<td width="1%">:</td>
			<td width="27%"><select name="sel_schedule" id="sel_schedule">
							<option value="0">!-select-!</option>
							<option value="1"  <?php if($sel_schedule==1) print("selected"); ?>>H1</option>
							<option value="2"  <?php if($sel_schedule==2) print("selected"); ?>>H2</option>
							
			</select></td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Counter</td>
			<td width="1%">:</td>
			<td width="27%"><select name="sel_counter" id="sel_counter">
							<option value="0">!-select-!</option>
			<?php
			if($counter_indx)
			{ 
			?>
			<option value="<?php echo $counter_indx ?>" selected><?php echo $counter_id ?></option>
			<?php
			}
			else
			{
			 LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_sel,"where status='C' order by counter_id asc"); ?>
			<?php
			}
			?>
			</select></td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>

		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Search By</td>
			<td>:</td>
			<td>
              <select name="sel_by" id="sel_by">
			  <option value="0">!-select-!</option>
              <option value="1" <?php if($search_by==1) print("selected"); ?>>Description</option>
			  </select>
              </td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
	<!------------------------------------------------------------------------------------------------->
	<tr>
		<td width="18%" align="left">&nbsp;</td>
		<td align="left">Description</td>
		<td>:</td>
		<td><input type="text" name="txt_value" id="txt_value" value="<?php if($search_value) echo $search_value; ?>" 
            class="txtboxlarge1" onKeyPress="type_autocomplete();" onChange="split_product(this.value);" onBlur="split_company(this.value);"/>     
        </td>
		<td width="10%"></td>
		<td width="25%"></td>
	</tr>
	
	 <tr>
			<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">From</td>
			<td>:</td>
			<td><input name="start_dt" type="text" id="start_dt" value="<?Php  if($date1) echo $date1; else   echo $curnt_date ?>"size="12" maxlength="10" onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);">
						  <img src="../images/cal.gif" alt="" width="20" height="18" border="0" align="absmiddle" id="cal1"/> 
							<script type="text/javascript">
								Calendar.setup({
								inputField : "start_dt",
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
			<td align="left">To</td>
			<td>:</td>
			<td><input name="end_dt" type="text" id="end_dt" value="<?Php  if($date2) echo $date2; else   echo $curnt_date ?>" size="12" maxlength="10" onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);">
                        <img src="../images/cal.gif" alt="" width="20" height="18" border="0" align="absmiddle" id="cal12"/> 
                      <script type="text/javascript">
				Calendar.setup({
				inputField : "end_dt",
				ifFormat : "%d/%m/%Y",
				button : "cal12"
				}); 
			  </script></td>
			<td width="10%"></td>
			<td width="25%"></td>
			</tr>
					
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
  <td class="labels"><fieldset class="fieldsetnew">
	<table width="100%">
		<tr>
			<td colspan="2" ><legend>Stock Details</legend></td>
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
			onClick="go_pdf();">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;" 
             style="cursor:pointer " onClick="go_excel();">&nbsp;&nbsp;</td>
		</tr>
		</table>
		
<!------------------------------------------------------------------------------------------------->
	</td>
	</tr>
	</table>
<!------------------------------------------------------------------------------------------------->
<?php

$title="Scheduled Drugs Report ";

$sql="SELECT billno,product_id,product_index,billno,batch_id,quantity,
case when product_index is not null then (select description from parameter.product_m where product_index=counter.sales_d.product_index) end as product_name,
case when counter_index is not null then (select counter_name from parameter.counter_m where counter_index=counter.sales_d.counter_index) end as counter_name,
case when bill_index is not null then (select bill_date from counter.sales_m where bill_index=counter.sales_d.bill_index) end as bill_date,
case when bill_index is not null then (select doctor from counter.sales_m where bill_index=counter.sales_d.bill_index) end as doctor, 
case when bill_index is not null then (select patient from counter.sales_m where bill_index=counter.sales_d.bill_index) end as patient, 
case when bill_index is not null then (select userid from counter.sales_m where bill_index=counter.sales_d.bill_index) end as pharmacistid,
case when bill_index is not null then (select expiry_date from godown.stock_godown_m where batch_id=counter.sales_d.batch_id) end as expiry_date
FROM counter.sales_d where product_index is not null ";

if($counter_sel)
{
	$sql.=" and counter_index=$counter_sel ";
	$title.=" of ".$counter_name;
}

if($db_from && $db_to)
{
	$sql.="  and bill_index in(select bill_index from counter.sales_m where bill_date between '$db_from' and '$db_to')  "; 
	$title.=" From ".$date1." to ".$date2;
}

if($sel_schedule && !$search_value)
{
	$sql.="  and 
	product_index in
	(select product_index from parameter.product_m where schedule=$sel_schedule) ";
	$title.=" of ".$sel_schedule_name." Drugs ";
}

if(!$sel_schedule && $search_value)
{
	$sql.="  and 
	product_index in
	(select product_index from parameter.product_m where schedule!=0 and description='$search_value') ";
	$title.=" of product ".$search_value;
}

if(!$sel_schedule && !$search_value)
{
	$sql.="  and 
	product_index in
	(select product_index from parameter.product_m where schedule!=0) ";
}

if($sel_schedule && $search_value)
{
	$sql.="  and 
	product_index in
	(select product_index from parameter.product_m where schedule=$sel_schedule and description='$search_value') ";
	$title.=" of ".$sel_schedule_name." Drugs of product ".$search_value;
}


$_SESSION['sql'] = $sql;
$_SESSION['title'] = $title;
//echo $sql;
//echo $title;
				
}
?>
<!------------------------------------------------------------------------------------------------->
</table>
</form>
</body>
</html>