<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../MainCash/daily_expense_ajax.js");
    include("../MainCash/shift_status_ajax.js");
	include("../System/headermaster.php");
	include("../Counter/edit_color_change.js");

	$conn=dbconnect();
	$today=date("Y-m-d H:i:s");
	$cur_userid=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	$roleid=$_SESSION['user_role'];
   if($_REQUEST['pstr'])
	{
    $encripted_menuidies=$_REQUEST['pstr'];
	$_SESSION['menuidclose']=$encripted_menuidies;
	}
	else $encripted_menuidies=$_SESSION['menuidclose'];
	$flagfunc=check_permission($encripted_menuidies,$conn,$cur_userid,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,3);//update
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$cur_userid."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc; 
		$curnt_date=date('d/m/Y');
		$beg_wrk="BEGIN WORK";
		$ret_wrk="ROLLBACK WORK";
		$com_wrk="COMMIT WORK";
		
		
	
	?>
<html>
	<link rel="stylesheet" href="../css/jquery.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
	<link type="text/css" rel="stylesheet" href="../css/default_style.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
    <head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script>
		function resetall()
		{
			window.parent.location.href='dailyclose1.php';
		}
		function fullvalid(btnid)
		{
            var btnvlue=document.getElementById(btnid).value;
			 if(!document.getElementById("txt_date2").value)
			{
				alert("Please Select a Date");
				document.getElementById("txt_date2").focus();
				return false;
			}
			else
			var  val = show_confirm(btnvlue);
			if(val==true)
			{
				return true;
			}
			else
			return false;
		}
		function show_confirm(button_name)
		{
			if(button_name == "Save")
				var r=confirm("Do you want to Save ..?");
			if(button_name == "Update")
				var r=confirm("Do you want to Update ..?");
			if (r==true)
				return true;
			else
				return false;
		}
		
		function go_print()
			{
					var collection_date=document.getElementById("txt_date2").value;
					if(collection_date)
					window.open ('dailyclose1pdf.php?collection_date='+collection_date);
			}
	</script>
	<style type="text/css">
	.mandatory
	{
		color:red;
	}
	</style>
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
    </head>
    <body>
    <?php
	MasterPageHeader("../");
	?>
	<br><br><br><br>
	<form id="frm" name="frm" method="post" action="" >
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
	 <input type="hidden" name="txtcurdate" id="txtcurdate" value="<?php  print($curnt_date);?>">
	<input type="hidden" name="txt_collection_index" id="txt_collection_index" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
    <input type="hidden" name="img_id" id="img_id" value="">
	<?php
if($flagfunc)
{
?>
	<table width="89%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
		<td align="center"><b>Shift Status </b></td>
		</tr>
		<tr>
    	<td >
			<fieldset class="fieldsetnew">
			<table width="772" height="205" >
				<tr>
				   <td colspan="6" ><legend><b>Shift Status </b></legend>                        </td>
				</tr>
				<tr>
				   <td width="154" align="left">Date <span class="mandatory">*</span></td>
				   <td width="17">:</td>
				   <td width="206" >
				<input type="text" name="txt_date2" id="txt_date2"  class="textboxsmall1" onChange="checkDate(this),cmpdates(this, document.frm.txtcurdate.value),loadClose_details(this,'Load_close_Det');" 
				value="<?php echo $curnt_date; ?>"  autofocus="autofocus" maxlength="10" >
				
				<img src="../images/cal.gif" name="cal1" width="27" height="16" border="0" align="absmiddle" id="cal1"/>
				<script type="text/javascript">
					Calendar.setup({

					inputField : "txt_date2",
					ifFormat : "%d/%m/%Y",
					button : "cal1"
					}); 
				</script></td>
				   <td width="128" align="left"><!--<input type="submit" onClick="loadClose_details(document.frm.txt_date2.value,'Load_close_Det')">--></td>
				   <td width="3" ></td>
				   <td width="224" >&nbsp;</td>
				</tr>
				<tr>
				<td colspan="6"  align="left"><input type="hidden" name="order_no" id="order_no">
                    <div id="close_det_box" style="display:block; 
					padding: 8px 20px 5px 
					border: 1px #dadada solid;
					background-color:#FFFFFF;
					overflow: auto;
					height:200px;  
					width: 102%;'" ></div>					  </td>
                  </tr>
                  <tr>
                    <td align="left">&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td  align="left">&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    </tr>
                    <tr>
                    <td>&nbsp;</td>
                  </tr></table>
			</fieldset></td></tr><tr>
			  <td align="center">&nbsp;</td>
			  <td>&nbsp;</td>
			<td >&nbsp;</td>
			</tr>
	      </table>
		  		<?php 
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>

</form>
	</form>
</body>
</html>
