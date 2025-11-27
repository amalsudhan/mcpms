<?php
	if(!isset($_SESSION))  session_start();
	
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Accounts/mcpmsajaxaccounts.js");
	include("../System/headermaster.php");
	include("../Counter/edit_color_change.js");
	
	$conn=dbconnect();
	$cur_userid=getCurUserId();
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
	$_SESSION['menuidcontact']=$encripted_menuidies;
	}
	else $encripted_menuidies=$_SESSION['menuidcontact'];
	$flagfunc=check_permission($encripted_menuidies,$conn,$cur_userid,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,2);//save 
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,3);//update 
	
	$num_user=getmaximumvalue('contact_id','parameter.contact_m','');
	$name_user=isset($_POST['usr_name']) && trim($_POST['usr_name'] )? test_input($_POST['usr_name']) :'';
	$address_user=isset($_POST['usr_add']) && trim($_POST['usr_add'] )?  test_input($_POST['usr_add']) :'';
	$mobile_user=isset($_POST['usr_mob']) && trim($_POST['usr_mob'] )?  test_input($_POST['usr_mob']) :'';
	$land_user=isset($_POST['usr_land']) && trim($_POST['usr_land'] )?  test_input($_POST['usr_land']) :'';
	$gender=isset($_POST['gender']) &&  pg_escape_string(htmlentities(trim($_POST['gender'])) )? test_input($_POST['gender']) :0;
	$type=isset($_POST['txttype']) &&  pg_escape_string(htmlentities(trim($_POST['txttype'])) )? test_input($_POST['txttype']) :0;

	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$cur_userid."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc; 
	$contact_index=$_POST['contact_indx'];
	
	//button save 
	if(isset($_POST['butn_save'] ))
		{
			if($_POST['butn_save']=="Save")
			{
			$begtrans="BEGIN";
			$exctrans=pg_query($conn,$begtrans);
				$mesgmain=InsertQry($conn,"parameter.contact_m",
				"contact_id,contact_name,address,mobile,phone,userid,created,updateflg,gender",
				"'$num_user','$name_user','$address_user','$mobile_user','$land_user','$cur_userid','$today',1,$gender");
				$activityflag=2;
	$activity_table_name='parameter.contact_m';
	$activity_table_index1=getmaximumvalue('contact_index',$activity_table_name,'');
	$activity_table_index=$activity_table_index1-1;
	$activityqry=activity_log_keeping($cur_userid,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
				if($mesgmain==true && $activityqry==1)	
				{
				 pg_query($conn,"COMMIT");
				print("<script>alert(' Added Sucessfully');window.parent.location.href='contactdetails.php';</script>");
				}
				else	
				print("<script>alert('Adding Failed');</script>");
		     }
	    } 
    //button update
	if($_POST['butn_save']=="Update")
	   {
	   		$begtrans="BEGIN";
			$exctrans=pg_query($conn,$begtrans);
			$FieldValList="contact_name='$name_user', address='$address_user', mobile='$mobile_user', 
			phone='$land_user',updateflg=2,gender=$gender";
			$mes=UpdateQry($conn,"parameter.contact_m",$FieldValList,"where contact_index=$contact_index" );
			$activityflag=3;
			$activity_table_name='parameter.contact_m';
			$activity_table_index1=getmaximumvalue('contact_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($cur_userid,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($mes==true && $activityqry==1)
			{
			 pg_query($conn,"COMMIT");
			 print("<script>alert(' Updated Sucessfully');window.parent.location.href='contactdetails.php';</script>");
			}
			else print("<script>alert('Adding Failed');</script>");
	   }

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
		function resetall()
		{
			window.parent.location.href='contactdetails.php';
		}
		function fullvalid(btnid)
		{
			var btnvlue=document.getElementById(btnid).value;
			if(document.getElementById("usr_name").value==0)
			{
				alert("Please Enter Your Name");
				document.getElementById("usr_name").focus();
				return false;
			}
			else if(document.getElementById("gender").value=="")
		    {
			  alert("Please select Gender ");
			 return false;
		    }
			/*else if(document.getElementById("txttype").value=="")
		    {
			  alert("Please select Type ");
			 return false;
		    }*/
			else if(!document.getElementById("usr_mob").value)
			{
				alert("Please Enter Mobile Number");
				document.getElementById("usr_mob").focus();
				return false;
			}
			else
			{
				var  val = show_confirm(btnvlue);
				if(val==true) return true;
				else return false;
			}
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
.style25 {font-family: Verdana, Arial, Helvetica, sans-serif}
</style>
</head>

<body onFocus="document.frm.usr_name.focus();">
	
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
    <input type="hidden" name="contact_indx" id="contact_indx" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
    <input type="hidden" name="img_id" id="img_id" value="">
<?php
	if($flagfunc)
	{
	?>
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
		<td colspan="3" align="center"><b>ADD CONTACT DETAILS</b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				<td colspan="5" ><legend>Contact Details</legend></td>
		 	    <td width="0%"></td>
		  </tr>
				<tr>
				<td width="7%" align="left"><label class="fontlabel">	<div align="left">ID :</div>	</label></td>
				 
				  <td width="15%"><input name="usr_id" type="text" id="usr_id"  class="txtboxreadonly" readonly="yes" value="<?php  print($num_user)?>"></td>
			     <td width="10%" align="left" rowspan="1"><label class="fontlabel">
			 <div align="left"></div>
			 </label>			</td>
				  <td width="40%">&nbsp;</td>
		  <td width="28%">&nbsp;					  </td>
		  </tr>
		        <tr>
		          <td align="left"><label class="fontlabel">
				<div align="left">Name :<span class="mandatory">*</span></div>
				</label></td>
		         
		          <td width="15%"><input type="text" name="usr_name" id="usr_name" class="txtbox"  maxlength="30"></td>
		          <td align="left"><label class="fontlabel">
		          <div align="left">Address:</div></label></td>
		          <
		          <td><textarea name="usr_add" id="usr_add" maxlength="100" ></textarea></td>
          </tr>
          <tr>
		          <td align="left"><label class="fontlabel">
				<div align="left">Gender :<span class="mandatory">*</span></div>
				</label></td>
		         
		          <td width="15%">
                  <select name="gender" id="gender">
                  <option value="">--select--</option>
                   <option value="1">Male</option>
                   <option value="2">Female</option>
                  </select>
                   </td>
		   <!--       <td align="left"><label class="fontlabel">
		          <div align="left">Type:<span class="mandatory">*</span></div>
		          </label></td>
		          <td><select name="txttype" id="txttype">
                  <option value="">--select--</option>
                   <option value="1">By Hand</option>
                   <option value="2"> Messenger</option>
                  </select></td>-->
          </tr>
          
	         <tr>
			<td width="7%" align="left"><label class="fontlabel"> <div align="left">
Land Phone Number: </div></label></td>
			
			<td width="15%"><input name="usr_land" type="text" id="usr_land" onpaste="return false" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" onChange="return ValidatePhone(this.id)" maxlength="12"> </td>
			<td width="10%" align="left"><label class="fontlabel">
			  <div align="left">Mobile Number <span class="mandatory">:*</span></div>
			</label></td>
			
			<td width="40%"><input name="usr_mob" type="text" id="usr_mob"  onpaste=" return false" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" onChange="return ValidatePhone(this.id)" maxlength="12"></td>
		</tr>
		<tr>
		  <td height="32" align="left">&nbsp;</td>
		  <td>&nbsp;</td>
		  <td>&nbsp;</td>
		  <td align="left"><label class="fontlabel">
		    <div align="left"></div>
		  </label> </td>
		  <td>&nbsp;</td>
		  <td>&nbsp;</td>
		  </tr>
	    </table>
     
              <tr>
		     <td align="center"><input type="submit" name="butn_save" id="butn_save"  value="Save" onClick="return fullvalid(this.id);"  <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>>
		       <input type="submit" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
		     <td width="1%">&nbsp;</td>
			<td width="1%"></td>
			</tr></table>
	           <table width="93%" align="center">
		<tr>
		<td>
		<table id="contactgrid" class="display compact"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="9%" >ID</th>
		<th width="19%" >Name</th>
		<th width="21%" >Mobile Number</th>
		<th width="23%" >Land Phone Number</th>
		<th width="16%" >Status</th>
	     <th width="12%">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th width="9%" >ID</th>
		<th width="19%" >Name</th>
		<th width="21%" >Mobile Number</th>
		<th width="23%" >Land Phone Number</th>
		<th width="16%" >Status</th>
		<th width="12%">Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#contactgrid').DataTable({
					 "order": [ 5, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 5 }],
					"sAjaxSource": "contactgrid.php"
				});
				
		  		$('#contactgrid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#contactgrid tbody,tfoot').css(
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
