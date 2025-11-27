<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("mcpmsajaxaccounts.js");
	include("../System/headermaster.php");
    $conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	//echo $CurUsId;
	
	$roleid=$_SESSION['user_role'];
  if($_REQUEST['pstr'])
	{
    $encripted_menuidies=$_REQUEST['pstr'];
	$_SESSION['menuid']=$encripted_menuidies;
	}
	else $encripted_menuidies=$_SESSION['menuid'];
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	
	$date1=isset($_POST['date1']) && trim($_POST['date1'] )? test_input($_POST['date1']) :'';
	if($date1) $date1=getdbdate($date1);
	$amount=isset($_POST['amount']) && trim($_POST['amount'] )? test_input($_POST['amount']) :'';
	$particular=isset($_POST['particular']) && trim($_POST['particular'] )? test_input($_POST['particular']) :'';
	$remarks=isset($_POST['remarks']) && trim($_POST['remarks'] )? test_input($_POST['remarks']) :'';
	/*if($joindt)$db_joindt=getdbdate($joindt);else $db_joindt="";
	if($completedt)$db_completedt=getdbdate($completedt);else $db_completedt="";
	if($dob)$db_dob=getdbdate($dob);else $db_dob="";*/
	if(isset($_POST['butn_save']) || isset($_POST['butn_appruv']))
	{
	
		if($_POST['butn_save']=="Save")
		{
				$mesginset=InsertQry($conn,"accounts.petty_cash_d","edate,amount,particular,remarks,approveflg,userid,created","'$date1','$amount','$particular','$remarks',1,$CurUsId,'now()'");
				
				if($mesginset==true)
				{
					print("<script>alert('The Petty cash payment Added Sucessfully'); window.parent.location.href='pettycashpay.php';</script>");
				}
				else
				{
					print("<script>alert('The Petty cash  payment Adding Failed');</script>");
				}
			}
		
		else
		if($_POST['butn_save']=="Update" || isset($_POST['butn_appruv']))
		{ 
			$petty_pay_index=isset($_POST['petty_index']) && trim($_POST['petty_index'] )?test_input( $_POST['petty_index']) :'';
			$apprl_flg=getAfield($conn,"approveflg","accounts.petty_cash_d","where petty_cash_index='$petty_pay_index'" );

			if($_POST['butn_save']=="Update")
			{
				if($petty_pay_index && $apprl_flg==1)
				{
					$mes=UpdateQry($conn,"accounts.petty_cash_d","edate='$date1',amount='$amount',particular='$particular',remarks='$remarks',approveflg=2","where petty_cash_index=$petty_pay_index");
					if($mes==true)
						print("<script>alert('The Petty cash payment Updated Successfully');</script>");
					else
						print("<script>alert('The Petty cash payment Updation Failed!!');</script>");
				}
				else
				{
					print("<script>alert('The Petty cash payment cannot be updated!!');</script>");
				}
			}
	
			if(isset($_POST['butn_appruv'])=="Approve")
			{
				$petty_pay_index=isset($_POST['petty_index']) && trim($_POST['petty_index'] )? test_input($_POST['petty_index']) :'';
			    $apprl_flg=getAfield($conn,"approveflg","accounts.petty_cash_d","where petty_cash_index='$petty_pay_index'" );
 
				if($petty_pay_index && ($apprl_flg==1 || $apprl_flg==2))
				{
					$mes_updt=UpdateQry($conn,"accounts.petty_cash_d","approveflg=3,approve_userid=$CurUsId,approvedt='now()'","where petty_cash_index='$petty_pay_index'");
					if($mes_updt==true)
					{
						print("<script>alert('The Petty cash payment Approved Successfully');</script>");
					}
					else
					{
						print("<script>alert('The Petty cash payment Approved Failed');</script>");
					}
				}
				else
				{
					print("<script>alert('The Petty cash payment cannot be approved!!');</script>");
				}
			}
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
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script>
		function stringchknum(vlue,idv)
		{
			if (isNaN(vlue))
			{
				document.getElementById(idv).value="";
				alert("Only Numbers are Possible");
				return false;
			}
			else
			{
				return true;
			}
		}
	function fullvalid(btnid)
	{
		var btnvlue=document.getElementById(btnid).value;
		if(!document.getElementById("date1").value)
		{
			alert("Please Enter Date");
			document.getElementById("date1").focus();
			return false;
		}
		else if(!document.getElementById("amount").value)
		{
			alert("Please Enter Amount");
			document.getElementById("amount").focus();
			return false;
		}
		/*else
		if(document.getElementById("designation").value==0)
		{
			alert("Please Select Designation");
			document.getElementById("designation").focus();
			return false;
		}*/
		else var  val = show_confirm(btnvlue);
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
			var r=confirm("Do you want to Add Pettycash payment ..?");
		else if(button_name == "Update")
			var r=confirm("Do you want to Update ..?");
		else if(button_name == "Approve")
			var r=confirm("Do you want to Approve ..?");
		if (r==true)
			return true;
		else
			return false;
	}
	function clearsearch()
	{
		window.parent.location.href='pettycashpay.php';
	}

	</script>
	
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
	<style type="text/css">
	.mandatory
	{
		color:red;
	}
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
	<input type="hidden" name="txtcurdate" id="txtcurdate" value="<?php  print($curnt_date);?>">
	<input type="hidden" name="petty_index" id="petty_index" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
<?php
if($flagfunc)
{
?>
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>PETTY CASH PAYMENT</b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="104%" >
        <tr>
            <td colspan="3" ><legend>PETTY CASH PAYMENT</legend></td>
	  	  </tr>
		<tr>
		  <td width="21%" align="left"><label class="fontlabel">
		  <div align="left">Date<span class="mandatory">*</span></div>
		  </label></td>
			<td width="1%">:</td>
			<td width="31%"><input type="text" name="date1" id="date1" class="txtbox" value="<?php echo $curnt_date; ?>" onChange="checkDate(this),cmpdates(this, document.frm.txtcurdate.value);" onpaste="return false" onKeyPress="return numeric(event);" maxlength="10" />
            <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "date1",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			</script></td>
		    <td width="23%"><label class="fontlabel">
		      <div align="left">Amount<span class="mandatory">*</span></div>
		    </label></td>
		    <td width="1%">:</td>
		    <td width="23%"><input type="text" name="amount" id="amount" class="txtbox" onpaste=" return false" maxlength="10" onKeyPress="return FloatChecknew(event,this.value);" onBlur="return stringchknum(this.value,this.id);"/></td>
		</tr>
        <tr>
          <td width="21%" align="left"><label class="fontlabel">
          <div align="left">Particular<span class="mandatory"></span></div>
          </label></td>
			<td width="1%">:</td>
			<td width="31%">
		    <textarea name="particular" id="particular"  class="txtareabx" onPaste="return false" maxlength="50"></textarea></td>
		    <td width="23%"><label class="fontlabel">
		      <div align="left">Remarks</div>
		    </label></td>
            <td width="1%">:</td>
            <td width="23%"><textarea name="remarks" id="remarks" class="txtareabx" onpaste="return false" maxlength="50"></textarea></td>
        </tr>
	    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  
	  <tr>
    <td colspan="2"></td>
  	</tr>
		<tr>
			<td align="center"> 
            <input type="submit" name="butn_appruv" id="butn_appruv"  value="Approve" <?php if($approvfunc<>5) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>onClick="return fullvalid(this.id);" style="display:none;">
            <input type="submit" name="butn_save" id="butn_save"  value="Save" onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>>
            <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return clearsearch();"></td>
			<td width="1%">&nbsp;</td>
			<td width="1%"></td>
		</tr>
	  </table>
		<table width="93%" align="center">
		<tr>
		<td>
		<table id="pettycash_grid" class="display compact"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="22%" height="23" >Particular</th>
		<th width="22%" >Amount</th>
		<th width="19%" >Date</th>
		<th width="20%" >Status</th>
		<th width="17%" >Edit</th>
</tr>
	 </thead>
     
	 <tfoot>
	  <tr >
		<th >Particular</th>
		<th >Amount</th>
		<th >Date</th>
		<th >Status</th>
		<th >Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#pettycash_grid').DataTable({
					 "order": [ 4, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 4}],
					"sAjaxSource": "pettycash_grid.php"
				});
				
		  		$('#pettycash_grid thead').css(
				{
					'cursor':'pointer',
					'font-size':'small'
				}
				);
				$('#pettycash_grid tbody,tfoot').css(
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
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>
	</form>
</body>
</html>
