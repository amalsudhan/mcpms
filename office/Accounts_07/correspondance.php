<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Accounts/mcpmsajaxaccounts.js");
	include("../System/headermaster.php");
	include("../Accounts/mcpmsajaxaccounts.js");
	include("../Counter/edit_color_change.js");
	
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
    $today = date("Y-m-d H:i:s");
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
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
	
	
	function getnextcustomr($conn)
	{
		$rslt=pg_query($conn,"select max(correspondence_index) as cindx from godown.correspondence_m");
		$myRow=pg_fetch_object($rslt);
		$cst_indx=$myRow->cindx;
		if($cst_indx)
		{
			$corres_id=getAfield($conn,"correspondence_id","godown.correspondence_m","where correspondence_index=$cst_indx");
			$id=explode("COR",$corres_id);
			
			$nxtid=$id[1]+1;
			$nxt_cust_id='COR'.$nxtid;
		}
		else
		{
			$nxtid=1;
			$nxt_cust_id='COR'.$nxtid;
		}
		
		return($nxt_cust_id);
	}
	
	   $corres_id=getnextcustomr($conn);
		if(isset($_POST['butn_save']))
	       {
           $corrs_id=isset($_POST['corr_id']) && trim($_POST['corr_id'] )?pg_escape_string(trim( $_POST['corr_id'])) :'';
	       $date_cor=isset($_POST['cor_date']) && trim($_POST['cor_date'] )? $_POST['cor_date'] :'';
		   if($date_cor) $date_cor=getdbdate($date_cor);
		   $fromto=isset($_POST['frm_to']) && trim($_POST['frm_to'] )? $_POST['frm_to'] :'';
           $pur=isset($_POST['purpose']) && trim($_POST['purpose'] )? $_POST['purpose'] :'';
           $medium=isset($_POST['med']) && trim($_POST['med'] )? $_POST['med'] :'';
		   $type=isset($_POST['txttype']) &&  pg_escape_string(htmlentities(trim($_POST['txttype'])) )? test_input($_POST['txttype']) :0;
			//LOCK TABLE films IN SHARE MODE; for lock
				if($_POST['butn_save']=="Save")
				{
					$begtrans="BEGIN ";
					$exctrans=pg_query($conn,$begtrans);
					$mesgmain=InsertQry($conn,"godown.correspondence_m","correspondence_id,corr_date,userid,created,updateflg","'$corrs_id','$date_cor','$CurUsId','$today',1");
					 $qry=pg_query($conn,"select correspondence_index from godown.correspondence_m where correspondence_id='$corrs_id'");
				    if($qry)
				    {
					    if($rows=pg_fetch_object($qry))
					    {
						    $c_index=$rows->correspondence_index;
					     }	
			         }
				
					$mesgmain=InsertQry($conn,"godown.correspondence_d","correspondence_id,towhom,medium,purpose,created,correspondence_index,updateflg,c_type","'$corrs_id','$fromto','$medium','$pur','$today','$c_index',1,$type");
					$activityflag=2;
					$activity_table_name='godown.correspondence_m';
					$activity_table_index1=getmaximumvalue('correspondence_index',$activity_table_name,'');
					$activity_table_index=$activity_table_index1-1;
					$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
					if($mesgmain==true && $activityqry==1)
					{
						pg_query($conn,"COMMIT");
						print("<script>alert(' Added Sucessfully');window.parent.location.href='correspondance.php';</script>");
					
					}
					else
					{
						print("<script>alert('Adding Failed');</script>");
					}
				}
		
	        else    if($_POST['butn_save']=="Update")
				{
					$begtrans="BEGIN ";
					$exctrans=pg_query($conn,$begtrans);
					$cor_d_index=$_POST['correspondence_dep_index'];
					$cor_index=getAfield($conn,"correspondence_index","godown.correspondence_d","where correspondence_dep_index=$cor_d_index");
					$FieldValList="correspondence_id='$corrs_id',corr_date='$date_cor',updateflg=2";
					$mes=UpdateQry($conn,"godown.correspondence_m",$FieldValList,"where correspondence_index='$cor_index'");
					$cor_d_index=$_POST['correspondence_dep_index'];
					$FieldValList="correspondence_id='$corrs_id',towhom='$fromto',medium='$medium',purpose='$pur',updateflg=2,c_type=$type";
					$mes=UpdateQry($conn,"godown.correspondence_d",$FieldValList,"where correspondence_dep_index='$cor_d_index'" );
					$activityflag=3;
					$activity_table_name='godown.correspondence_m';
					$activity_table_index1=getmaximumvalue('correspondence_index',$activity_table_name,'');
					$activity_table_index=$activity_table_index1-1;
					$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
					if($mes==true && $activityqry==1)
					{
					pg_query($conn,"COMMIT");
					 print("<script>alert(' Updated Sucessfully');window.parent.location.href='correspondance.php';</script>");
					}
					else print("<script>alert('Adding Failed');</script>");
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
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css"><head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
    <script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	    <script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
        <script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	    <script>
		function resetall()
		{
			window.parent.location.href='correspondance.php';
		}
		function fullvalid(btnid)
		{
			var btnvlue=document.getElementById(btnid).value;
			if(document.getElementById("cor_date").value==0)
			{
				alert("Please Enter The Date");
				document.getElementById("cor_date").focus();
				return false;
			}
			else if(document.getElementById("frm_to").value==0)
			{
				alert("Please Enter From/To ");
				document.getElementById("frm_to").focus();
				return false;
			}
			else if(!document.getElementById("purpose").value)
			{
				alert("Please Enter The Purpose");
				document.getElementById("purpose").focus();
				return false;
			}
			else if(document.getElementById("txttype").value=="")
		    {
			  alert("Please select Type ");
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
	<input type="hidden" name="correspondence_index" id="correspondence_index" value="">
    <input type="hidden" name="img_id" id="img_id" value="">
	
	<input type="hidden" name="correspondence_dep_index" id="correspondence_dep_index" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<?php
if($flagfunc)
{
?>
<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><strong>CORRESPONDENCE DETAILS</strong></td>
	  </tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew" >
		  <table width="100%">
			<tr>
			<td colspan="5" ><legend>Correspondence Details</legend></td>
		 	<td></td>
		  	</tr>
			<tr>
			<td width="20%" align="left"><label class="fontlabel">
			<div align="left">Correspondence Number</div>
			</label></td>
			  <td width="1%">:</td>
			  <td width="14%"><input name="corr_id" type="text" id="corr_id" readonly="yes" class="txtboxreadonly" value="<?php print($corres_id)?>" maxlength="20"></td>
			  <td width="32%" align="left" rowspan="1">&nbsp;</td>
			<td width="1%">&nbsp;</td>
			<td width="32%">&nbsp;</td>
			</tr>
		     <tr>
			<td width="20%" align="left"><label class="fontlabel">
			<div align="left">Date<span class="mandatory">*</span></div>
			</label></td>
			<td width="1%">:</td>
			<td width="14%"><input type="text" name="cor_date" id="cor_date"  autofocus="autofocus" maxlength="10" class="textboxsmall1" value="<?php echo $curnt_date; ?>" onChange="checkDate(this),cmpdates(this, document.frm.txtcurdate.value);" onpaste="return false">
			  <img src="../images/cal.gif" alt=" " name="cal1" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
              <script type="text/javascript">
				Calendar.setup({
				inputField : "cor_date",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			</script>			 </td><td width="32%" align="left"><label class="fontlabel">From/To<span class="mandatory">*</span>
			  </label>
			  <div align="left"></div></td>
			<td width="1%">:</td>
			<td width="32%"><input name="frm_to" type="text" id="frm_to" maxlength="50"></td>
		     </tr>
		    <tr>
		  <td height="32" align="left"><label class="fontlabel">
		    <div align="left">Medium</div>
		  </label>
		  <td>: </td>
		  <td><select name="med" id="med">
            <option value="0">Select</option>
            <option>Courier</option>
            <option>Post</option>
          </select></td>
		 
		        
		  <td align="left"><label class="fontlabel">Purpose<span class="mandatory">*</span>
		    </label>
		    <div align="left"></div></td>
		  <td>:</td>
		  <td>
            <div align="left">
             <textarea name="purpose" id="purpose" maxlength="100"></textarea>
            </div>
            </td>
		    </tr>
			<tr>
			  <td height="32" align="left"><label class="fontlabel">
		    <div align="left">Type</div>
		  </label>
		  <td>: </td>
			  <td><select name="txttype" id="txttype">
                  <option value="">--select--</option>
                   <option value="1">By Hand</option>
                   <option value="2"> Messenger</option>
                  </select></td>
			</tr>
	      </table>
              <tr>
		      <td align="center"><input type="submit" name="butn_appruv" id="butn_appruv" class="button1m" value="Approve" onClick="return checkorder();" style="display:none; "> 
			  <input type="submit" name="butn_save" id="butn_save"  <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?> value="Save" onClick="return fullvalid(this.id);">
		      <input type="submit" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
			<td width="1%">&nbsp;</td>
			<td width="1%"></td>
			</tr>
	        <table width="93%" align="center">
		<tr>
		<td>
		<table id="correspondence_grid" class="display compact"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="18%" >Correspondence ID</th>
		<th width="17%" >From/To</th>
		<th width="20%" >Medium</th>
		<th width="20%" >Type</th>
	     <th width="15%">Purpose</th>
		  <th width="16%">Status</th>
		 <th width="14%">Edit</th>
	     </tr>
	     </thead>
	     <tfoot>
	     <tr >
		<th width="18%" >Correspondence ID</th>
         <th width="17%" >From/To</th>
		<th width="20%" >Medium</th>
		<th width="20%" >Type</th>
		<th width="15%">Purpose</th>
		 <th width="16%">Status</th>
		<th width="14%">Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#correspondence_grid').DataTable({
					 "order": [ 0, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 6}],
					"sAjaxSource": "correspondence_grid.php"
				});
				
		  		$('#correspondence_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#correspondence_grid tbody,tfoot').css(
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
