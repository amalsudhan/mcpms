<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Accounts/misajaxaccounts.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmscost.js");
	include("../Counter/edit_color_change.js");
	$conn=dbconnect();
	$CurUsId=getCurUserId();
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
	$_SESSION['menuid']=$encripted_menuidies;
	}
	else $encripted_menuidies=$_SESSION['menuid'];
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc; 
        $today = date("Y-m-d H:i:s");
       
	   
	    $rslt=pg_query($conn,"select max(mis_index) as rindx from accounts.mis_details");
        $myRow=pg_fetch_object($rslt);
        $cst_indx=$myRow->rindx;
        if($cst_indx)
        {
           $ref_id=getAfield($conn,"refno","accounts.mis_details","where mis_index=$cst_indx");
           $id=explode("MIS/",$ref_id);
           $nxtid=$id[1]+1;
           $nxt_cust_id='MIS/'.$nxtid;
	    }
        else
        {
         $nxtid=1;
         $nxt_cust_id='MIS/'.$nxtid;
        }
		
		
	    $refno=isset($_POST['ref_no']) && trim($_POST['ref_no'] )? $_POST['ref_no'] :'';
	    $curnt_date=date('d/m/Y');
		$isdate=isset($_POST['idate']) && trim($_POST['idate'] )? $_POST['idate'] :$curnt_date;
		if($isdate) $isdate=getdbdate($isdate);
		$name=isset($_POST['name']) && trim($_POST['name'] )? $_POST['name'] :'';
		$amount=isset($_POST['amo']) && trim($_POST['amo'] )? $_POST['amo'] :'';
		$remarks=isset($_POST['rems']) && trim($_POST['rems'] )? $_POST['rems'] :'';
		$refno_index=$_POST['refno_indx'];
		
		if(isset($_POST['butn_save']) || isset($_POST['butn_appruv']))
	    {	
		$begtrans="BEGIN";
		$exctrans=pg_query($conn,$begtrans);
		 //LOCK TABLE films IN SHARE MODE; for lock
		  if($_POST['butn_save']=="Save")
		  {
				/*$qry=pg_query($conn,"select comp_id,comp_index from parameter.company_m where company_name='$comname'");
				if($qry)
				{
					if($rows=pg_fetch_object($qry))
					{
						$c_id=$rows->comp_id;
						$c_index=$rows->comp_index;
					}	
				}
				
				echo "<br>refno =================".$refno;
				echo "<br>name ================".$name;
				echo "<br>amount ===============".$amount;
				echo "<br>remarks ===============".$remarks;
				echo "<br>CurUsId ===============".$CurUsId;
				echo "<br>today =================".$today;
				echo "<br>isdate ===============".$isdate;
*/
				if($name && $isdate && $amount)
  				{
				$mesgmain=InsertQry($conn,"accounts.mis_details","refno,cheq_recvr,amount,remarks,userid,created,approveflg,mi_date","'$refno','$name','$amount','$remarks','$CurUsId','$today',1,'$isdate'");
				$activityflag=2;
				$activity_table_name='accounts.mis_details';
				$activity_table_index1=getmaximumvalue('mis_index',$activity_table_name,'');
				$activity_table_index=$activity_table_index1-1;
				$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
				if($mesgmain==true && $activityqry==1)
				{
				pg_query($conn,"COMMIT");
				print("<script>alert(' Added Sucessfully');window.parent.location.href='mis_details.php';</script>");
				}
				else
				{
				print("<script>alert('Adding Failed');</script>");
				}
				}
		   }
		   else
		   if($_POST['butn_save']=="Update" || isset($_POST['butn_appruv']))
			{
			if($_POST['butn_save']=="Update")
			{
				
				$mis_index=isset($_POST['refno_indx']) && trim($_POST['refno_indx'] )?test_input( $_POST['refno_indx']) :'';
				$apprl_flg=getAfield($conn,"approveflg","accounts.mis_details","where mis_index='$mis_index'" );
				
				if($mis_index && $apprl_flg==1|| $apprl_flg==2)
				{
				    $mes=UpdateQry($conn,"accounts.mis_details","cheq_recvr='$name',amount='$amount',remarks='$remarks',approveflg=2,mi_date='$isdate'","where mis_index='$mis_index'");
					$activityflag=3;
					$activity_table_name='accounts.mis_details';
					$activity_table_index1=getmaximumvalue('mis_index',$activity_table_name,'');
					$activity_table_index=$activity_table_index1-1;
					$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
					if($mes==true && $activityqry==1)
					{
					pg_query($conn,"COMMIT");
				  print("<script>alert('Details Updated Successfully');window.parent.location.href='mis_details.php';</script>");
				  }
				  else print("<script>alert('Details Updation Failed!!');</script>");
				}
				else print("<script>alert(' Details cannot be updated!!');</script>");
             }
			}
			if(isset($_POST['butn_appruv'])=="Approve")
			{
				$mis_index=isset($_POST['refno_indx']) && trim($_POST['refno_indx'] )? test_input($_POST['refno_indx']) :'';
				$apprl_flg=getAfield($conn,"approveflg","accounts.mis_details","where mis_index='$mis_index'" );
			    if($mis_index && ($apprl_flg==1 || $apprl_flg==2))
			    {
					$mes_updt=UpdateQry($conn,"accounts.mis_details","approveflg=3,approve_userid=$CurUsId,approvedate='now()'","where mis_index='$mis_index'");
					$activityflag=5;
					$activity_table_name='accounts.mis_details';
					$activity_table_index1=getmaximumvalue('mis_index',$activity_table_name,'');
					$activity_table_index=$activity_table_index1-1;
					$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
					if($mes_updt==true && $activityqry==1) 
					{
					pg_query($conn,"COMMIT");
					print("<script>alert('Details Approved Successfully');</script>");
					}
					else print("<script>alert('Details Approved Failed');</script>");
			    }
			}
			else
			{
			print("<script>alert(Details cannot be approved!!');</script>");
			}
	}


///////////////////for pagination////////////////////////////////////////////////////////////////////////////////////////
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
	$(function() {
	$( "#com_name" ).autocomplete({
		source: 'auto_cmpny.php',
		minLength: 1
		});
		
	});
</script>
<script>
		function resetall()
		{
			
			window.parent.location.href='debitnote.php';
		}
		function fullvalid(btnid)
		{
			var btnvlue=document.getElementById(btnid).value;
                        if(!document.getElementById("idate").value)
			{
				alert("Please Enter The Date");
				document.getElementById("idate").focus();
				return false;
			}
                       else if(!document.getElementById("com_name").value)
			{
				alert("Please Enter Company Name");
				document.getElementById("com_name").focus();
				return false;
			}
			else if(document.getElementById("amo").value==0)
			{
				alert("Please Enter The Amount");
				document.getElementById("amo").focus();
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
			else if(button_name == "Update")
				var r=confirm("Do you want to Update ..?");
			else if(button_name == "Approve")
				var r=confirm("Do you want to Approve ..?");		
			if (r==true)
				return true;
			else
				return false;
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
	.style25 {font-family: Verdana, Arial, Helvetica, sans-serif}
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
	<input type="hidden" name="refno_indx" id="refno_indx" value="">
    <input type="hidden" name="img_id" id="img_id" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
<?php
$flagfunc=1;
if($flagfunc)
{
?>

	<table width="80%" cellpadding="3" cellspacing="3"border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
		<td colspan="3" align="center"><strong>Miscellaneous Details</strong></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
		<tr>
	    <td colspan="5" ><legend>MIS Details</legend>
		  		  <p>&nbsp;</p></td>
		 		 <td>
		 		   <p>&nbsp;</p>
		 		   <p>&nbsp;</p></td>
		  	</tr>
			<tr>
			<td width="22%" height="38" align="left"><label class="fontlabel">
			<div align="left">Ref.No</div>
			</label></td>
			 <td width="1%">:</td>
			 <td width="15%"><input name="ref_no" type="text" id="ref_no" readonly="yes" class="txtboxreadonly" value="<?php print($nxt_cust_id)?>"></td>
            <td width="10%" align="left" rowspan="1"><label class="fontlabel"> 
			<div align="left">Date <span class="mandatory">*</span></div>
			</label></td>
			<td width="1%">:</td>
			<td width="51%">	<input type="text" name="idate" id="idate"  class="textboxsmall1" onChange="checkDate(this),cmpdates(this, document.frm.txtcurdate.value);"  value="<?php echo $curnt_date; ?>"  autofocus="autofocus" maxlength="10">
			 <img src="../images/cal.gif" name="cal1" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
             <script type="text/javascript">
             Calendar.setup({
             inputField : "idate",
             ifFormat : "%d/%m/%Y",
             button : "cal1"
			 }); 
             </script>		  </td>
		  </tr>
		     <tr>
			<td width="22%" align="left"><label class="fontlabel"> 
			<div align="left">Name of Cheque receiver  <span class="mandatory">*</span></div>
			</label></td>
			<td width="1%">:</td>
			<td width="15%"><input name="name" type="text" class="txtbox" id="name" onBlur="return ajaxpagemcpms('Load_product');" ></td>
		     <td width="10%" align="left"><label class="fontlabel">
			 <div align="left">Amount <span class="mandatory">*</span></div>
			</label></td>
			<td width="1%">:</td>
			<td width="51%"><input name="amo" type="text" id="amo"  onpaste=" return false" onKeyPress="return FloatChecknew(event,this.value);" onBlur="return stringchknum(this.value,this.id);"  maxlength="10">		</td>
		</tr>
		<tr>
		  <td height="32" align="left"><label class="fontlabel">
		  <div align="left"></div>
		  </label></td>
		  <td>&nbsp;</td>
		  <td>&nbsp;</td>
		  <td align="left"><label class="fontlabel">
		    <div align="left">Remarks<span class="mandatory"></span></div>
		  </label></td>
		  <td>:</td>
		  <td><textarea name="rems" maxlength="100" cols="15" id="rems"></textarea></td>
		</tr>
	    </table>
              <tr> <td align="center"><input type="submit" name="butn_appruv" id="butn_appruv"  <?php if($approvfunc<>5) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?> value="Approve" onClick="return fullvalid(this.id);"  style="display:none; "> 
			 <input type="submit" name="butn_save" id="butn_save" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?> value="Save" onClick="return fullvalid(this.id);">
		      <input type="submit" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
			<td width="1%">&nbsp;</td>
			<td width="1%"></td>
			</tr>
	   <table width="93%" align="center">
		<tr>
		<td>
		<table id="debit_grid" class="display compact"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="10%" >Ref.No</th>
		<th width="20%" >Name of Cheque receiver</th>
		<th width="16%" >Amount</th>
		<th width="12%" >Date</th>
		<th width="12%" >Status</th>
 		 <th width="35%">Remark</th>
  	     <th width="10%">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th width="10%" >Ref.No</th>
		<th width="20%" >Name of Cheque receiver</th>
		<th width="16%" >Amount</th>
		<th width="12%" >Date</th>
		<th width="12%" >Status</th>
 		 <th width="35%">Remark</th>
  	     <th width="10%">Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#debit_grid').DataTable({
					 "order": [ 5, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 5 }],
					"sAjaxSource": "mis_grid.php"
				});
				
		  		$('#debit_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#debit_grid tbody,tfoot').css(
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

