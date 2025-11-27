<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("mcpmsajaxaccounts.js");
	include("../System/headermaster.php");
	include("salaryjs.js");
	include("../Counter/edit_color_change.js");
	$conn=dbconnect();
    $curnt_date=date('d/m/Y');
	$curnt_year=date('Y');
	$curnt_mnt=date('M');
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
	  $_SESSION['menuidsalary']=$encripted_menuidies;
	}
	else $encripted_menuidies=$_SESSION['menuidsalary'];
	
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	
    $pay=isset($_POST['paydate']) && trim($_POST['paydate'] )? $_POST['paydate'] :'';
	$name=isset($_POST['empname']) && trim($_POST['empname'] )? test_input($_POST['empname']) :'';
	$basicpay=basic_fun($conn,$name);
	$wdays=isset($_POST['days']) && trim($_POST['days'] )? test_input($_POST['days']) :'';
	//$basicpay=isset($_POST['basicpay']) && trim($_POST['basicpay'] )? test_input($_POST['basicpay']) :"0";
	$leave=isset($_POST['leave']) && trim($_POST['leave'] )? test_input($_POST['leave']) :0;
	$deduction=isset($_POST['deduction']) && trim($_POST['deduction'] )? test_input($_POST['deduction']) :"0";
	$allow=isset($_POST['allow']) && trim($_POST['allow'] )? test_input($_POST['allow']) :"0";
	$overtime=isset($_POST['overtime']) && trim($_POST['overtime'] )? test_input($_POST['overtime']) :"0";
	$esi=isset($_POST['esi']) && trim($_POST['esi'] )? test_input($_POST['esi']) :"0";
	$salary2=isset($_POST['salary']) && trim($_POST['salary'] )? test_input($_POST['salary']) :'';
	$blood=isset($_POST['blood']) && trim($_POST['blood'] )? test_input($_POST['blood']) :'';
	$gender=isset($_POST['gender']) && trim($_POST['gender'] )? test_input($_POST['gender']) :'';
	$advance=isset($_POST['advance']) && trim($_POST['advance'] )? test_input($_POST['advance']) :'0';
	$other=isset($_POST['other']) && trim($_POST['other'] )? test_input($_POST['other']) :'0';
	$pf=isset($_POST['pf']) && trim($_POST['pf'] )? test_input($_POST['pf']) :'0';
	if($pay)$pay=getdbdate($pay);else $pay="";
/****************************************************************************************************************/	
if(isset($_POST['butn_save']) || isset($_POST['butn_appruv']))
{
  $begtrans="BEGIN";
  $exctrans=pg_query($conn,$begtrans);
  if($_POST['butn_save']=="Save")
  {
	$chkrowexist=getAfield($conn,"emp_id","parameter.employee_m","where  emp_name='$name'");
	if(!$chkrowexist)
	{
	  print("<script>alert('The Employee  Not Existed');</script>");
	}
	else
	{
	  $chkrowexist2=getAfield($conn,"emp_id","accounts.salary_d","where  emp_id='$chkrowexist' and paydate='$pay'");
	  if($chkrowexist2)
	  {
		print("<script>alert('The Data Already Existed');</script>");
	 } 
	 else
	{
		 $qry=pg_query($conn,"select emp_index,emp_id from parameter.employee_m where emp_name='$name'");
		 if($qry)
		 {
			if($rows=pg_fetch_object($qry))
			{
				$e_index=$rows->emp_index;
			    $e_id=$rows->emp_id;
			}	
		 }
         $mesginset=InsertQry($conn,"accounts.salary_d",   
		 "paydate,emp_index,emp_id,pmonth,leave,basic,allowances,workingdays,deduction,salary,approveflg,userid,created,pf,esi,advance,other_deduction,overtime,blood_group,gender",      
		 "'$pay','$e_index','$e_id','$mntyear','$leave','$basicpay','$allow','$wdays','$deduction',$salary2,1,$CurUsId,'now()',$pf,$esi,$advance,$other,$overtime,'$blood','$gender'"
				   );
				$activityflag=2;
				$activity_table_name='accounts.salary_d';
				$activity_table_index1=getmaximumvalue('salary_index',$activity_table_name,'');
				$activity_table_index=$activity_table_index1-1;
				$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
				     if($mesginset==true && $activityqry==1)
				     {
					 pg_query($conn,"COMMIT");
					   print("<script>alert('The Salary Details Added Sucessfully'); window.parent.location.href='salarydetails.php';</script>");
				     }
				     else
				     {
				    	print("<script>alert('The Salary Adding Failed');</script>");
				     }
			    }
		    }
	   }		
		else
		if($_POST['butn_save']=="Update" || isset($_POST['butn_appruv']))
		{
			$sal_index=isset($_POST['sl_index']) && trim($_POST['sl_index'] )?test_input( $_POST['sl_index']) :'';
			$apprl_flg=getAfield($conn,"approveflg","accounts.salary_d","where salary_index='$sal_index'" );

			if($_POST['butn_save']=="Update")
			{
				if($sal_index && $apprl_flg==1)
				{
				
				$qry=pg_query($conn,"select emp_index,emp_id from parameter.employee_m where emp_name='$name'");
				    if($qry)
				    {
					    if($rows=pg_fetch_object($qry))
					    {
					    	$e_index=$rows->emp_index;
						    $e_id=$rows->emp_id;
					     }	
			         }
				
					$mes=UpdateQry($conn,"accounts.salary_d","paydate='$pay',emp_index='$e_index',emp_id='$e_id',pmonth='$mntyear',basic='$basicpay',leave='$leave',salary='$salary2',allowances='$allow',workingdays='$wdays',deduction='$deduction',approveflg=2, pf=$pf,esi=$esi,advance=$advance,other_deduction=$other,overtime=$overtime","where salary_index=$sal_index");
					$activityflag=3;
					$activity_table_name='accounts.salary_d';
					$activity_table_index1=getmaximumvalue('salary_index',$activity_table_name,'');
					$activity_table_index=$activity_table_index1-1;
					$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
					if($mes==true && $activityqry==1)
					{
					pg_query($conn,"COMMIT");
					/*print("<script>alert('Salary Details Updated Successfully');</script>");*/
					 print("<script>alert('Salary Details Updated Successfully'); window.parent.location.href='salarydetails.php';</script>");
					}
					else
						print("<script>alert('Salary Details Updation Failed!!');</script>");
				}
				else
				{
					print("<script>alert('Salary Details cannot be updated!!');</script>");
				}
			}
	
			if(isset($_POST['butn_appruv'])=="Approve")
			{
				$sly_index=isset($_POST['sl_index']) && trim($_POST['sl_index'] )? test_input($_POST['sl_index']) :'';
				$apprl_flg=getAfield($conn,"approveflg","accounts.salary_d","where salary_index='$sly_index'" );

				if($sly_index && ($apprl_flg==1 || $apprl_flg==2))
				{
					$mes_updt=UpdateQry($conn,"accounts.salary_d","approveflg=3,approve_userid=$CurUsId,approvedt='now()'","where salary_index='$sly_index'");
					$activityflag=5;
					$activity_table_name='accounts.salary_d';
					$activity_table_index1=getmaximumvalue('salary_index',$activity_table_name,'');
					$activity_table_index=$activity_table_index1-1;
					$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
					if($mes_updt==true && $activityqry==1) 
					{
					pg_query($conn,"COMMIT");
					/*print("<script>alert('Salary Details Approved Successfully');</script>");*/
					 print("<script>alert('Salary Details Approved Successfully'); window.parent.location.href='salarydetails.php';</script>");
					}
					else
					{
						print("<script>alert('Salary Details Approved Failed');</script>");
					}
				}
				else
				{
					print("<script>alert('Salary Details cannot be approved!!');</script>");
				}
			}
		}
	}
/**********************************************************************************************/
?>
<html>

<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
<head>
	<title>Govt.Medical College Hospital</title>
    <!-------------------------------------------------------------------->
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
    <script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>

   <!-------------------------------------------------------------------->
    <script>
	
	$(function() {
		$( "#empname" ).autocomplete({
		source: 'search_name_auto.php',
		minLength: 1
		});
		
	});
	/**************************************************************************/
	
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
 /**************************************************************************/
	function fullvalid(btnid)
	{
		var btnvlue=document.getElementById(btnid).value;
	
		 if(!document.getElementById("empname").value)
		{
			alert("Please Enter Employee name");
			document.getElementById("empname").focus();
			return false;
		}
		else if(document.getElementById("days").value==0)
		{
			alert("Please Enter working days");
			document.getElementById("days").focus();
			return false;
		}
		else
		{
		  var  val = show_confirm(btnvlue);
		  if(val==true)
		  {
			return true;
		  }
		  else
		 return false;
	   }
	}
 /**************************************************************************/
	function show_confirm(button_name)
	{
		if(button_name == "Save")
			var r=confirm("Do you want to Add salary details ..?");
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
		window.parent.location.href='salarydetails.php';
	}
/*****************************************************************************/	
	function showsalary()
	{
	   var total=0;
	   var  salary=0;
	   var basic=document.getElementById("basicpay").value;if(!basic) basic=0;
	   var allow=document.getElementById("allow").value;if(!allow) allow=0;
	   var overtime=document.getElementById("overtime").value;if(!overtime) overtime=0;
	   var w_day=document.getElementById("days").value;if(!w_day) w_day=0;
	   var leave=document.getElementById("leave").value;
	   if(!leave)
	   { 
	     leave=0
	   }
	   else
	   { 
	     var deduction=basic*leave;
	     document.getElementById("deduction").value=deduction; 
       }
	   var dedtn=document.getElementById("deduction").value;if(!dedtn) dedtn=0;
	   var pf=document.getElementById("pf").value;if(!pf) pf=0;
	   var esi=document.getElementById("esi").value;if(!esi) esi=0;
	   var other=document.getElementById("other").value;if(!other) other=0;
	   var advance=document.getElementById("advance").value;if(!advance) advance=0;
	   
	   var totalbasic=basic*w_day;
	   var allowence=allow*w_day;
	   var totalearnings=parseInt(totalbasic)+parseInt(allowence)+parseInt(overtime);
	   var totaldeduction=parseInt(dedtn)+parseInt(pf)+parseInt(esi)+parseInt(other)+parseInt(advance);
	  
	   salary=parseInt(totalearnings)-parseInt(totaldeduction);
	   document.getElementById("salary").value=salary;
	   return true;
	}
/********************************************************************************/
  function calc_date()
  {
  
    var w_days=document.getElementById("days").value;
	//alert(w_days);
		var l_days=document.getElementById("leave").value;
		//alert(l_days);
	
	if(w_days>=32)
	{  
	   // alert("in...work");
	   alert("Enter Valid Day ");
	   document.getElementById("days").value="";
	   document.getElementById("days").focus();
	   return false;
	}

	else if(l_days>=32)
	{ 
	    alert("Enter Valid Day ");
		 document.getElementById("leave").value="";
		   document.getElementById("leave").focus();
		   return false;
    }
  }
  /***************************************************************/
</script>
<!-------------------------------------------------------------------->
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
<!-------------------------------------------------------------------->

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
	<input type="hidden" name="sl_index" id="sl_index" value="">
    <input type="hidden" name="img_id" id="img_id" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
<?php
if($flagfunc)
{
?>
<!-------------------------------------------------------------------->
<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
	<tr class="headerrow">
		<td colspan="3" align="center"><b>SALARY  DETAILS</b></td>
	</tr>
    <tr></tr>
	<tr>
		<td class="labels"><fieldset class="fieldsetnew">
   <!-------------------------------------------------------------------->
       <table width="100%" >
           <tr>
                <td height="15" colspan="6" ><legend>SALARY DETAILS</legend></td>
             </tr>
    <!-------------------------------------------------------------------->        
        <tr>
             <td width="16%" align="left"><label class="fontlabel">
              <div align="left">Pay Date<span class="mandatory"></span><span class="mandatory">*</span></div>
            </label></td>
            <td width="2%">:</td>
            <td width="26%"><input type="text" name="paydate" id="paydate" class="txtbox" onChange="checkDate(this),
             cmpdates(this, document.frm.txtcurdate.value);"  value="<?php echo $curnt_date; ?>" autofocus="autofocus" maxlength="10"> 
              <img src="../images/cal.gif" name="cal1" width="16" height="16" border="0" align="absmiddle" id="cal1"/>
            <script type="text/javascript">
				Calendar.setup({
				inputField : "paydate",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			</script></td>
            <td><label class="fontlabel">
              <div align="left">Working Days<span class="mandatory">*</span></div>
            </label></td>
            <td width="3%">:</td>
            <td><input type="text" name="days" id="days" class="txtbox"  onKeyPress="return numeric(event);" onpaste="return false" 
            onBlur="return stringchknum(this.value,this.id),showsalary(),calc_date();" maxlength="2"></td>
          </tr>
 <!-------------------------------------------------------------------->
          <tr>
            <td width="16%" align="left"><label class="fontlabel">
             <div align="left">Name<span class="mandatory">*</span></div>
            </label></td>
            <td width="2%">:</td>
            <td width="26%"><input type="text" name="empname" id="empname" value="<?php if($name) echo $name;?>" class="txtbox"
             onBlur="loadOrder_basic(this,'auto_basic');" onpaste="return false" maxlength="50"></td>
            <td width="26%"><label class="fontlabel">
              <div align="left">Leave</div>
            </label></td>
            <td width="3%">:</td>
            <td width="27%"><input type="text" name="leave" id="leave" class="txtbox"  onKeyPress="return numeric(event) ;" 
            onpaste="return false" onBlur="return stringchknum(this.value,this.id),calc_date();" maxlength="2"></td>
          </tr>
 <!-------------------------------------------------------------------->
          <tr>
            <td width="16%" align="left"><label class="fontlabel">
             <div align="left">Gender</div>
            </label></td>
            <td width="2%">:</td>
            <td width="26%"><input type="text" name="gender" id="gender" class="txtboxreadonly" readonly="true"
             maxlength="8"  onpaste="return false"></td>
            <td width="26%"><label class="fontlabel">
              <div align="left">Deduction</div>
            </label></td>
            <td width="3%">:</td>
            <td width="27%"><input type="text" name="deduction" id="deduction" class="txtbox"onpaste=" return false" maxlength="10"   
             onKeyPress="return FloatChecknew(event,this.value);" onBlur="return stringchknum(this.value,this.id),showsalary();"></td>
          </tr>
<!-------------------------------------------------------------------->
          <tr>
            <td width="16%" align="left"><label class="fontlabel">
            <div align="left">Blood Group</div>
            </label></td>
            <td width="2%">:</td>
            <td width="26%"><input type="text" name="blood" id="blood" class="txtboxreadonly" readonly="true"
             maxlength="8"  onpaste="return false"></td>
            <td width="26%"><label class="fontlabel">
              <div align="left">PF<span class="mandatory"></span></div>
            </label></td>
            <td width="3%">:</td>
            <td width="27%"><input type="text" name="pf" id="pf" class="txtbox"onpaste=" return false" maxlength="10" 
             value="<?php print($pf);  ?>" onKeyPress="return FloatChecknew(event,this.value);"
             onBlur="return stringchknum(this.value,this.id),showsalary();"></td>
          </tr>
<!-------------------------------------------------------------------->
         <tr>
            <td width="16%" align="left"><label class="fontlabel">
            <div align="left">Basic<span class="mandatory">*</span></div>
            </label></td>
            <td width="2%">:</td>
            <td width="26%"><input type="text" name="basicpay" id="basicpay" class="txtboxreadonly" readonly="true"
             onBlur="return showsalary();" maxlength="8" onKeyPress="return numeric(event) ;" onpaste="return false"></td>
            <td width="26%"><label class="fontlabel">
              <div align="left">ESI<span class="mandatory"></span></div>
            </label></td>
            <td width="3%">:</td>
            <td width="27%"><input type="text" name="esi" id="esi" class="txtbox"onpaste=" return false" maxlength="10" 
             value="<?php print($esi);  ?>" onKeyPress="return FloatChecknew(event,this.value);"
             onBlur="return stringchknum(this.value,this.id),showsalary();"></td>
          </tr>
<!-------------------------------------------------------------------->
    <tr>
            <td width="16%" align="left"><label class="fontlabel">
            <div align="left">Allowance</div>
            </label></td>
            <td width="2%">:</td>
            <td width="26%"><input type="text" name="allow" id="allow" class="txtbox" value="<?php print($allow);?>"
            onpaste=" return false" maxlength="10" onKeyPress="return FloatChecknew(event,this.value);"
             onBlur="return stringchknum(this.value,this.id),showsalary();"></td>
            <td width="26%"><label class="fontlabel">
              <div align="left">Advance</div>
              </label></td>
            <td width="3%">:</td>
            <td width="27%"><input type="text" name="advance" id="advance" class="txtbox"onpaste=" return false" maxlength="10" 
             value="<?php print($advance);  ?>" onKeyPress="return FloatChecknew(event,this.value);"
             onBlur="return stringchknum(this.value,this.id),showsalary();"></td>
          </tr>
<!-------------------------------------------------------------------->
    <tr>
            <td width="16%" align="left"><label class="fontlabel">
            <div align="left">Over Time</div>
            </label></td>
            <td width="2%">:</td>
            <td width="26%"><input type="text" name="overtime" id="overtime" class="txtbox" value="<?php print($overtime);?>"
            onpaste=" return false" maxlength="10" onKeyPress="return FloatChecknew(event,this.value);"
             onBlur="return stringchknum(this.value,this.id),showsalary();"></td>
            <td width="26%"><label class="fontlabel">
              <div align="left">Other Deduction<span class="mandatory"></span></div>
              </label></td>
            <td width="3%">:</td>
            <td width="27%"><input type="text" name="other" id="other" class="txtbox"onpaste=" return false" maxlength="10" 
             value="<?php print($other);  ?>" onKeyPress="return FloatChecknew(event,this.value);"
             onBlur="return stringchknum(this.value,this.id),showsalary();"></td>
          </tr>
<!-------------------------------------------------------------------->
       <tr>
            <td width="16%" align="left"></td>
            <td width="2%"></td>
            <td width="26%"></td>
            <td width="26%"><label class="fontlabel">
              <div align="left">Salary<span class="mandatory"></span></div>
            </label></td>
            <td width="3%">:</td>
            <td width="27%"><input type="text" name="salary" id="salary" class="txtboxreadonly"  maxlength="10" 
            onKeyPress="return  flottype(event) ;" onBlur="return stringchknum(this.value,this.id);" onpaste="return false" 
            onClick="return showsalary();" readonly="true"></td>
          </tr>
 <!-------------------------------------------------------------------->

</table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
<!-------------------------------------------------------------------->
<tr>
   <td colspan="2"></td>
</tr>
<!-------------------------------------------------------------------->
 <tr>
	<td align="center"> 
    <input type="submit" name="butn_appruv" id="butn_appruv" <?php if($approvfunc<>5) { echo "class='button1'";  echo 'disabled'; }
	 else echo "class='button1m'";?> value="Approve" style="display:none;">
    <input type="submit" name="butn_save" id="butn_save"  <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; }
	 else echo "class='button1m'";?> value="Save" onClick="return fullvalid(this.id);">
    <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return clearsearch();"></td>
    <td width="1%">&nbsp;</td>
	<td width="1%"></td>
</tr>
</table>
</br></br>
<!-------------------------------------------------------------------->
 <?php
 if(!isset($_POST['button_show']))
 {
?>
   <table width="93%" align="center">
	<tr>
	  <td>
		<table id="salarydetails_grid" class="display compact" cellspacing="0" width="100%" >
	      <thead>
	        <tr>
                  <th width="20%" >Employee Name</th>
                  <th width="16%" >Basic</th>
                  <th width="17%" >Leave</th>
                  <th width="15%" >Salary</th>
                  <th width="17%" >Status</th>
                  <th width="15%" >Edit</th>
           </tr>
	     </thead>
	     <tfoot>
	      <tr>
                <th >Employee Name</th>
                <th >Basic</th>
                <th >Leave</th>
                <th >Salary</th>
                <th >Status</th>
                <th >Edit</th>
	     </tr>
	    </tfoot>
	</table>
<!-------------------------------------------------------------------------->
<script type="text/javascript">
 $(document).ready(
   function(){
   $('#salarydetails_grid').DataTable({
   "order": [ 5, 'desc' ],
					
	"processing": true,
	"serverSide": true,
	"columnDefs": [{ "orderable": true, "searchable": false, "targets": 5 }],
	"sAjaxSource": "salarydetails_grid.php"
	});
	
	$('#salarydetails_grid thead').css(
	{
	'cursor':'pointer',
	'font-size':'small'
	}
	);
	$('#salarydetails_grid tbody,tfoot').css(
	{
	'font-size':'small'
	}
	
	);
	});
	</script>
<!-------------------------------------------------------------------------------->
	</td>
	</tr>
	</table> 
   <?php 
   }
}
else
{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
}
?>
<!-------------------------------------------------------------------------------->
 </form>
</body>
</html>
<!-------------------------------------------------------------------------------->
<?php 
function basic_fun($conn,$name)
{    
		if($name)
			$basic=getAfield($conn,"basic","parameter.employee_m","where  emp_name='$name'");
		return $basic;
}
?>
 