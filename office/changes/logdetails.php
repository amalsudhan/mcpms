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
	$CurUsId=getCurUserId();
	//echo $CurUsId;
	
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	$roleid=$_SESSION['user_role']; 
	$CurUsId=getCurUserId();
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_log'];
	$_SESSION['pster_log']=$encripted_menuidies;
    $flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);
    $editfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);
	$deletefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);
	
	
	$cbouser=isset($_POST['cbouser']) && $_POST['cbouser'] ? $_POST['cbouser'] : 0;
	$date1=isset($_POST['dated_from']) && trim($_POST['dated_from'] )? $_POST['dated_from'] :'';
	if($date1)
		$db_from=getdbdate($date1);
	$date2=isset($_POST['dated_to']) && trim($_POST['dated_to'] )? $_POST['dated_to'] :'';
	if($date2)
		$db_to=getdbdate($date2);
	$counter_sel=isset($_POST['sel_counter']) && trim($_POST['sel_counter'] )? $_POST['sel_counter'] :'';
	$shift_sel=isset($_POST['sel_shift']) && trim($_POST['sel_shift'] )? $_POST['sel_shift'] :''; 
	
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
			var date1s=document.getElementById("dated_from").value;
			var date2s=document.getElementById("dated_to").value;
			var date_fla=0;
			if(document.getElementById("sel_counter").value==0)
			{
				alert("Please Select Counter");
				document.getElementById("sel_counter").focus();
				return false;
			}
			else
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
			window.parent.location.href='logdetails.php';
		}
		function go_pdf(date1,date2,user)
		{
			
			window.open ('user_log_pdf.php?datep1='+date1+'&datep2='+date2+'&user='+user);
		}
		function go_excel(date1,date2,user)
		{
			
			window.open ('user_log_excel.php?datep1='+date1+'&datep2='+date2+'&user='+user);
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
	if($flagfunc)
	{
	?>
	<br><br><br><br>
	<input type="hidden" name="exp_trans_index" id="exp_trans_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>USER LOG DETAILS</b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>User Log</legend></td>
		 		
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
			
			
			
		</tr>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">User Name</td>
			<td>:</td>
			<td><select tabindex="6" name="cbouser" id="cbouser" class="combo_small">
	<option value="0">Select User</option>
	<?php
	 /// LoadCombo($conn,"security.officedetails" ,"officeid" ,"officename",$cbooffice,"order by officeid");
		   //LoadOfficeCombo($conn,$cbooffice,"");
LoadCombo($conn,"security.userdetails" ,"userid" ,"employeename",$cbouser,"","order by employeename");
	?>

    </select>
            </td>
			
			
			
		</tr>
	    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  <tr>
		<td align="center">
		  <input type="submit" name="butn_show" id="butn_show" class="button1m" value="Show"  <?php if($savefunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> onClick="return fullvalid();"> 
		   <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
		<td width="1%">&nbsp;</td>
		<td width="1%"></td>
			
	</tr>


  <td class="labels"><fieldset class="fieldsetnew">
	<table width="100%">
		<tr>
			
			<td colspan="2" ><legend>User Log Details</legend></td>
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
			onClick="go_pdf('<?php echo $date1 ?>','<?php echo $date2 ?>',<?php echo $cbouser ?>);">&nbsp;
			<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel('<?php echo $date1 ?>','<?php echo $date2 ?>',<?php echo $cbouser ?>);">&nbsp;&nbsp;</td>
		</tr>
		</table>
		
		
		<table id="sales_ledger_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="18%" >User Name</th>
		<th width="20%" >Date</th>
		<th width="20%" >Time</th>
		<th width="15%">Action</th>
		<th width="15%">Module</th>
		<th width="15%">Menu</th>
		<th width="15%">Sub Menu</th>
        <th width="15%">Remarks</th>
		
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th width="18%" >User Name</th>
		<th width="20%" >Date</th>
		<th width="20%" >Time</th>
		<th width="15%">Action</th>
		<th width="15%">Module</th>
		<th width="15%">Menu</th>
		<th width="15%">Sub Menu</th>
        <th width="15%">Remarks</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#sales_ledger_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": true, "targets": 3 }],
					"sAjaxSource": "logdetails_grid.php"
				});
				
		  		$('#sales_ledger_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#sales_ledger_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
	
			<?php
			//$qry_grid="";
			if($date1 && $date2 && $cbouser)
			{
				//$qry="select * from counter.sales_m where counter_index=$counter_sel and bill_date between '$db_from' and '$db_to' and shift='$shift_sel' order by bill_index";
					$table_qry="select employeename,activitydate,activitytime,activityflag,modulename,mainmenuname,submenuname from security.user_activity_log_details join security.userdetails on userdetails.userid=user_activity_log_details.userid
join system.modulemaster on modulemaster.id=user_activity_log_details.moduleid
join system.mainmenu on mainmenu.mainmenuid=user_activity_log_details.mainmenuid
join system.submenu on submenu.submenuid=user_activity_log_details.submenuid where logactivityid is not null and activitydate between '$db_from' and '$db_to' and user_activity_log_details.userid=$cbouser order by created desc";
					$qry_grid=" and activitydate between '$db_from' and '$db_to' and user_activity_log_details.userid=$cbouser ";
				
			}
			else if($date1 && $cbouser)
			{
				$table_qry="select employeename,activitydate,activitytime,activityflag,modulename,mainmenuname,submenuname from security.user_activity_log_details join security.userdetails on userdetails.userid=user_activity_log_details.userid
join system.modulemaster on modulemaster.id=user_activity_log_details.moduleid
join system.mainmenu on mainmenu.mainmenuid=user_activity_log_details.mainmenuid
join system.submenu on submenu.submenuid=user_activity_log_details.submenuid where logactivityid is not null and activitydate='$db_from' and user_activity_log_details.userid=$cbouser order by created desc";
					$qry_grid=" and activitydate='$db_from' and user_activity_log_details.userid=$cbouser ";
				
			}
			else if($date1 && $date2)
			{
				$table_qry="select employeename,activitydate,activitytime,activityflag,modulename,mainmenuname,submenuname from security.user_activity_log_details join security.userdetails on userdetails.userid=user_activity_log_details.userid
join system.modulemaster on modulemaster.id=user_activity_log_details.moduleid
join system.mainmenu on mainmenu.mainmenuid=user_activity_log_details.mainmenuid
join system.submenu on submenu.submenuid=user_activity_log_details.submenuid where logactivityid is not null and activitydate between '$db_from' and '$db_to'  order by created desc";
					$qry_grid=" and activitydate between '$db_from' and '$db_to' ";
				
			}
			else if($date1)
			{
				$table_qry="select employeename,activitydate,activitytime,activityflag,modulename,mainmenuname,submenuname from security.user_activity_log_details join security.userdetails on userdetails.userid=user_activity_log_details.userid
join system.modulemaster on modulemaster.id=user_activity_log_details.moduleid
join system.mainmenu on mainmenu.mainmenuid=user_activity_log_details.mainmenuid
join system.submenu on submenu.submenuid=user_activity_log_details.submenuid where logactivityid is not null and activitydate='$db_from'  order by created desc"; 
					$qry_grid=" and activitydate='$db_from' ";
				
			}
			
			
				//echo $table_qry;
			$_SESSION['table_qry'] =$table_qry;
			$_SESSION['qry_grid']=$qry_grid;
			//$numrows=pg_num_rows($table_qry);
			}
				?>
		
	</form>
	<?php
	}
else
{

print("<script>alert('Not Sufficient Previlege!!');</script>");
}
?>
</body>
</html>