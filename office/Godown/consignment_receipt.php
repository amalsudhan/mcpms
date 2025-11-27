<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
include("../js/snccjsfns.js");
include("../Godown/mcpms_godown_ajax.js");
include("../System/headermaster.php");
include("../Counter/edit_color_change.js");
$conn=dbconnect();
$curnt_date=date('d/m/Y');
$cur_userid=getCurUserId();
$curnt_datedb=date('Y-m-d');
$activitytime=date('H:i:s');
$client_ip=$_SERVER['REMOTE_ADDR'];
$sel_officeid=$_SESSION['office_id'];
$counter_index = $_SESSION['counter_id'];
$UsrOffiId=$_SESSION['office_type'];
if($counter_index=="") $counter_index =0;
///////////////////////////////////////////////////////for privilage/////////////////////////
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_Consign'];
	$_SESSION['pster_Consign']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$cur_userid,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,3);//update 
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$cur_userid."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
if($_SERVER["REQUEST_METHOD"]=="POST")
{
		$consignment_index=isset($_POST["txt_consignment_index"]) && $_POST["txt_consignment_index"] ? test_input($_POST["txt_consignment_index"]) : '0';
		$consignment_no=isset($_POST["txt_consignment_no"]) && $_POST["txt_consignment_no"] ? test_input($_POST["txt_consignment_no"]) : '';
		$comp_index=isset($_POST["cmb_company"]) && $_POST["cmb_company"] ? test_input($_POST["cmb_company"]) : 'null';
		$comp_id=getAfield($conn,"comp_id","parameter.company_m","where  comp_index=$comp_index");
		$carrier=isset($_POST["txt_carrier"]) && $_POST["txt_carrier"] ? test_input(trim($_POST["txt_carrier"])) : '';
		$address=isset($_POST["txt_address"]) && $_POST["txt_address"] ? test_input(trim($_POST["txt_address"])) : '';
		$city=isset($_POST["txt_city"]) && $_POST["txt_city"] ? test_input($_POST["txt_city"]) : '';
		$state_id=isset($_POST["cmb_state"]) && $_POST["cmb_state"] ? test_input($_POST["cmb_state"]) : 'null';
		$state=getAfield($conn,"statename","parameter.state_details","where  state_id=$state_id");
		$freight=isset($_POST["txt_freight"]) && $_POST["txt_freight"] ? test_input($_POST["txt_freight"]) : '0.00';
		$despatch_date=isset($_POST["txt_despatch_date"]) && $_POST["txt_despatch_date"] ? test_input($_POST["txt_despatch_date"]) : null;
		if($despatch_date)
		$despatch_date="'".getdbdate($despatch_date)."'";
		else
		$despatch_date='NULL';
		$received_date=isset($_POST["txt_receive_date"]) && $_POST["txt_receive_date"] ? test_input($_POST["txt_receive_date"]) : null;
		if($received_date)
		$received_date="'".getdbdate($received_date)."'";
		else
		$received_date='NULL';
		$billno=isset($_POST["txt_billno"]) && $_POST["txt_billno"] ? test_input($_POST["txt_billno"]) : '';
		$value=isset($_POST["txt_value"]) && $_POST["txt_value"] ? test_input($_POST["txt_value"]) : '0.00';
		$packages=isset($_POST["txt_package"]) && $_POST["txt_package"] ? test_input($_POST["txt_package"]) : '';
		//$user_id=getAfield($conn,"statename","parameter.state_details","where  state_id='$state_id'");
		$topay=isset($_POST["txt_pay"]) && $_POST["txt_pay"] ? test_input($_POST["txt_pay"]) : '0';
		$userid=$cur_userid;
		
		if(isset($_POST['btn_save']) && $_POST['btn_save']=="Save" )
		{
		$beg_wrk="BEGIN";
				$exctrans=pg_query($conn,$beg_wrk);
				$fields=	"consignment_no, comp_index, comp_id, carrier, 
								address, city, state, freight, despatch_date, received_date, 
								billno, value, packages, topay, userid, state_id";
				$values=  "'$consignment_no', $comp_index, '$comp_id', '$carrier', 
								'$address', '$city', '$state', '$freight', $despatch_date, $received_date, 
								'$billno', '$value', '$packages', '$topay', $userid, $state_id";
				$mes=InsertQry($conn,"godown.consignment_m",$fields,$values);
				$activityflag=2;
				$activity_table_name='godown.consignment_m';
				$activity_table_index1=getmaximumvalue('consignment_index',$activity_table_name,'');
				$activity_table_index=$activity_table_index1-1;
				$activityqry=activity_log_keeping($cur_userid,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
				if($mes && $activityqry==1)
				{
				pg_query($conn,"COMMIT");
				//$mes="New Consignment added successfully !!!";
				/*print("<script>alert('New Consignment added successfully');</script>");*/
				/*print("<script> window.parent.location.href='consignment_receipt.php?pastr='$encripted_menuidies;</script>");*/
				print("<script>alert('New Consignment added successfully !!!'); window.parent.location.href='consignment_receipt.php';</script>");
				}
				else 
				{
				pg_query($conn,"ROLLBACK");
				$mes="Some error occur!!! Please Try again!!!!!";
				}
		}
		else if(isset($_POST['btn_save']) && $_POST['btn_save']=="Update" && $consignment_index !=0 )
		{
				$beg_wrk="BEGIN";
				$exctrans=pg_query($conn,$beg_wrk);
				$FieldValList=	"consignment_no='$consignment_no', comp_index=$comp_index, comp_id='$comp_id', carrier='$carrier', 
								address='$address', city='$city', state='$state', freight='$freight', despatch_date=$despatch_date, received_date=$received_date, 
								billno='$billno', value='$value', packages='$packages', topay='$topay', state_id=$state_id";
				
				$mes=UpdateQry($conn,"godown.consignment_m",$FieldValList,"where consignment_index=$consignment_index" );
				$activityflag=3;
				$activity_table_name='godown.consignment_m';
				$activity_table_index1=getmaximumvalue('consignment_index',$activity_table_name,'');
				$activity_table_index=$activity_table_index1-1;
				$activityqry=activity_log_keeping($cur_userid,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
				if($mes && $activityqry==1)
				{
				pg_query($conn,"COMMIT");
				//$mes="Consignment Updated successfully !!!";
				/*print("<script>alert('Consignment Updated successfully');</script>");*/
			/*	print("<script> window.parent.location.href='consignment_receipt.php?pastr='$encripted_menuidies;</script>");*/
			print("<script>alert('Consignment Updated successfully !!!'); window.parent.location.href='consignment_receipt.php';</script>");
				}
				else 
				{
				pg_query($conn,"ROLLBACK");
				$mes="Some error occur!!! Please Try again!!!!!";
				}
		}
		
		
}

?>
<html>

<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	
	<!--Calender setup-->
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<link type="text/css" rel="stylesheet" href="../js/jscalendar/calendar-win2k-cold-2.css">
	
	<!--/////////////////For Grid System//////////////-->
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" href="../DataTables/media/css/jquery.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
	<link type="text/css" rel="stylesheet" href="../css/default_style.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<style></style>
	
	<script type="text/javascript">
	function resetall()
	{
			document.frm.btn_save.value="Save";
			return true;
	}
	function validateForm()
	{
	        var btnvalue=document.getElementById("btn_save").value;
			if(!document.frm.txt_consignment_no.value.trim())
			{
					alert("Please Enter a Consignment No!!");
					document.frm.txt_consignment_no.focus();
					return false;
			}
			else if(document.frm.cmb_company.value==0)
			{
					alert("Please Choose a Company!!");
					document.frm.cmb_company.focus();
					return false;
			}
			else if(!document.frm.txt_carrier.value.trim())
			{
					alert("Please Enter a Carrier!!");
					document.frm.txt_carrier.focus();
					return false;
			}
			else if(!document.frm.txt_despatch_date.value.trim())
			{
					alert("Please Choose a Despatch Date!!");
					document.frm.txt_despatch_date.focus();
					return false;
			}
			else if(!document.frm.txt_address.value.trim())
			{
					alert("Please Enter Address of Carrier!!");
					document.frm.txt_address.focus();
					return false;
			}
			else if(!document.frm.txt_billno.value.trim())
			{
					alert("Please Enter Bill No.!!");
					document.frm.txt_billno.focus();
					return false;
			}
			else if(!document.frm.txt_value.value.trim())
			{
					alert("Please Enter Value !!");
					document.frm.txt_value.focus();
					return false;
			}
			else if(!document.frm.txt_package.value.trim())
			{
					alert("Please Enter No. of packages !!");
					document.frm.txt_package.focus();
					return false;
			}
			else
			{
			if(btnvalue=='Save')
			var r=confirm("Do you want to Save ..?");
			else 
			var r=confirm("Do you want to Update ..?");
			if (r==true)
				return true;
			else
				return false;
			}
	}
	</script>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
</head>
<body>
	<?php MasterPageHeader("../"); ?>
	<?php
	if($flagfunc)
	{
	?>
	<form id="frm" name="frm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onSubmit="return validateForm()">
	<br/><br/><br/><br/>
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<table width="90%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="6" align="center"><b>CONSIGNMENT DETAILS</b></td>
		</tr>
		<tr>
		<td colspan="4" class="labels">
		<fieldset >
		
		<table align="center" >
		
			<tr>
				
	  		  <td colspan="6" >	<legend>CONSIGNMENT DETAILS</legend>
  		      <input type="hidden" name="txt_consignment_index" id="txt_consignment_index"></td>
	        </tr>
			
			<tr>
			<td width="139" align="left"><label class="fontlabel">Consignment No. <span class="mandatory">*</span></label> </td>
			  <td width="15">:</td>
			<td width="191" ><input type="text" name="txt_consignment_no" id="txt_consignment_no" class="txtbox" value=""  maxlength="20" autofocus="autofocus"  ></td>
			<td width="130" align="left"><label class="fontlabel"> Company Name <span class="mandatory">*</span></label></td>
			<td width="11" >:</td>
			<td width="189" ><select name="cmb_company" id="cmb_company" class="combo_small"  style="width:200px " >
				<option value="0">--Select Company--</option>
				<?php  LoadCombo($conn,"parameter.company_m","comp_index","company_name",'',"where active=1 order by company_name asc"); ?>
			</select></td>
		
		</tr>
		<tr>
			<td  align="left"><label class="fontlabel">Carrier <span class="mandatory">*</span></label></td>
			<td >:</td>
			<td ><input type="text" name="txt_carrier" id="txt_carrier" value="" class="txtbox" maxlength="50"  ></td>
			<td  align="left"><label class="fontlabel"> Despatched on <span class="mandatory">*</span></label></td>
			<td >:</td>
			<td ><input type="text" name="txt_despatch_date" id="txt_despatch_date" value="" onBlur="checkDate(this);" class="txtbox"  maxlength="10">
			<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "txt_despatch_date",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			</script></td>
		</tr>
		<tr>
			<td  align="left"><label class="fontlabel"> Address <span class="mandatory">*</span></label></td>
			<td >:</td>
			<td ><textarea name="txt_address" id="txt_address" rows="2" cols="16" maxlength="50"  ></textarea></td>
			<td  align="left"><label class="fontlabel"> Bill No (s) <span class="mandatory">*</span></label></td>
			<td >:</td>
			<td ><input type="text" name="txt_billno" id="txt_billno" value="" class="txtbox" maxlength="100" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);"></td>
		</tr>
		
		<tr>
			<td align="left"><label class="fontlabel"> City </label></td>
			<td >:</td>
			<td ><input type="text" name="txt_city" id="txt_city" value="" class="txtbox" maxlength="50"  ></td>
			<td align="left"> <label class="fontlabel">Value <span class="mandatory">*</span></label></td>
			<td >:</td>
			<td ><input type="text" name="txt_value" id="txt_value" value="" class="txtbox" maxlength="14" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);"></td>
		</tr>
		<tr>
			<td  align="left"><label class="fontlabel"> State </label> </td>
			<td >:</td>
			<td ><select name="cmb_state" id="cmb_state" class="combo_small" >
				<option value="0">--Select State--</option>
				<?php  LoadCombo($conn,"parameter.state_details","state_id","statename",''," where active=1 order by statename asc"); ?>
			</select></td>
			<td align="left"><label class="fontlabel"> No. of Packages <span class="mandatory">*</span></label></td>
			<td >:</td>
			<td ><input type="text" name="txt_package" id="txt_package" value="" class="txtbox" maxlength="60"  onKeyPress="return numeric(event);"></td>
		</tr>
		<tr>
			<td  align="left"><label class="fontlabel"> Received on </label> </td>
			<td >:</td>
			<td  nowrap><input type="text" name="txt_receive_date" id="txt_receive_date" value="<?php echo $curnt_date; ?>" class="txtbox" onBlur="checkDate(this);" maxlength="10">
			<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "txt_receive_date",
				ifFormat : "%d/%m/%Y",
				button : "cal2"
				}); 
			</script></td>
			<td  align="left"><label class="fontlabel"> Freight </label></td>
			<td>:</td>
			<td ><input type="text" name="txt_freight" id="txt_freight" value="" class="txtbox" maxlength="14" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);"  ></td>
		</tr>
		<tr>
          <td align="left"><input type="hidden" name="img_id" id="img_id" value=""></td>
          <td>&nbsp;</td>
          <td></td>
		   <td align="left"><label class="fontlabel"> To pay </label></td>
          <td>:</td>
          <td><input name="txt_pay" id="txt_pay" type="checkbox" value="1"></td>
		  </tr>
		<tr>
		  <td>&nbsp;</td>
		  <td></td>
		  <td align="right">&nbsp;</td>
		  <td align="left">&nbsp;</td>
		  <td>&nbsp;</td>
		  <td></td>
		  </tr>
		<tr>
			<td >&nbsp;</td>
			<td ></td>
			<td  align="right"><input type="submit" name="btn_save" id="btn_save" value="Save" onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>> </td>
			<td  align="left"><input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
			<td >&nbsp;</td>
			<td ></td>
		</tr>
		</table>
    </fieldset></td>
    <td colspan="2"></td>
  	</tr>
	</table>
	<table align="center" width="90%">
	<tr>
	<td align="right"><?php print("<img src='../images/pdf.png' height='30' width='30' onClick=\"window.open('consign_receipt_pdf.php');\">");?>						  <!-- <input type="reset" name="clear_search" id="clear_search" value="Clear" onClick="return clearsearch();"> -->
	<?php print("<img src='../images/excel_icon1.png' height='30' width='30' onClick=\"window.open('consign_receipt_excel.php');\">");?></td>
	<td></tr>
	<tr>
	<td>
	<table id="consign_grid" class="display compact"  width="100%" cellspacing="0" >
	<thead>
	  <tr >
		<th > Consignment No </th>
		<th >Company Name</th>
		<th >Carrier</th>
		<th>Address</th>
		<th >Despatch Date</th>
		<th >Received.Date</th>
		<th >Bill No</th>
		<th >Packages</th>
		<th>Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th >Consignment No</th>
		<th >Company Name</th>
		<th >Carrier</th>
		<th>Address</th>
		<th >Despatch Date</th>
		<th >Received.Date</th>
		<th >Bill No</th>
		<th >Packages</th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table>
	</td>
	</tr>
	</table>
	</div>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#consign_grid').DataTable({
					 "order": [ 5, 'desc' ],
					
					"jQueryUI": true,
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 8 }],
					"sAjaxSource": "consign_receipt_grid.php"
				});
				
				$('#consign_grid thead, tbody,tfoot,#consign_grid').css(
						{
						'font-size':'small'
						}
				
				);
				
				
				
		});
	</script>
	</form>
	
	<?php  msgalert($mes);?>
	<?php 
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>
</body>
</html>