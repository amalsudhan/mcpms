<?php
	if(!isset($_SESSION))  session_start();
	
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("mcpmsajaxaccounts.js");
	include("../System/headermaster.php");
	include("../Counter/edit_color_change.js");
/*******************************************************/
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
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
/*******************************************************/
    //To get next employee id 
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc; 
	function getnextempid($conn)
	{
		$rslt=pg_query($conn,"select max(emp_index) as empindx from parameter.employee_m");
		$myRow=pg_fetch_object($rslt);
		$emp_indx=$myRow->empindx;
		if($emp_indx)
		{
			$emp_id=getAfield($conn,"emp_id","parameter.employee_m","where emp_index=$emp_indx");
			$id=explode("EMP", $emp_id);
			
			$nxtid=$id[1]+1;
			$nxt_emp_id='EMP'.$nxtid;
		}
		else
		{
			$nxtid=1;
			$nxt_emp_id='EMP'.$nxtid;
		}
		return($nxt_emp_id);
	}

	$employee_id=getnextempid($conn);  
/***************************************************************************************************************/
	$empid=isset($_POST['empid']) && pg_escape_string(htmlentities(trim($_POST['empid'])))? $_POST['empid'] :'';
	$employee_index=isset($_POST['employee_index']) && pg_escape_string(htmlentities(trim($_POST['employee_index'])))? $_POST['employee_index'] :'';
	$emp_name=isset($_POST['empname']) && pg_escape_string(htmlentities( trim($_POST['empname'])) )? test_input($_POST['empname']) :'';
	$address=isset($_POST['address']) &&  pg_escape_string(htmlentities(trim($_POST['address'] )))? test_input($_POST['address']) :'';
	$designation=isset($_POST['designation']) && pg_escape_string(htmlentities( trim($_POST['designation'] )))? test_input($_POST[
	'designation']) :'';
	$basicpay=isset($_POST['basicpay']) &&  pg_escape_string(htmlentities(trim($_POST['basicpay'])))? test_input($_POST['basicpay']):'0';
	$dob=isset($_POST['dob']) &&  pg_escape_string(htmlentities(trim($_POST['dob'])) )? test_input($_POST['dob']) :'';
	$joindt=isset($_POST['joindt']) && pg_escape_string(htmlentities( trim($_POST['joindt'])) )? test_input($_POST['joindt']) :'';
	$phoneno=isset($_POST['phoneno']) &&  pg_escape_string(htmlentities(trim($_POST['phoneno'])) )? test_input($_POST['phoneno']) :'';
	$empname=strtoupper($emp_name);
	$remarks=isset($_POST['remarks']) &&  pg_escape_string(htmlentities(trim($_POST['remarks'])) )? test_input($_POST['remarks']) :'';
	$gender=isset($_POST['gender']) &&  pg_escape_string(htmlentities(trim($_POST['gender'])) )? test_input($_POST['gender']) :0;
	$blood=isset($_POST['blood']) &&  pg_escape_string(htmlentities(trim($_POST['blood'])) )? test_input($_POST['blood']) :'';
	$date_retir=isset($_POST['date_ret']) && pg_escape_string(htmlentities(trim($_POST['date_ret'])))? test_input($_POST['date_ret']):'';
	if($joindt)$db_joindt=getdbdate($joindt);else $db_joindt='NULL';
	if($dob)$db_dob=getdbdate($dob);else $db_dob='NULL';
	if($date_retir)$db_retir=getdbdate($date_retir);else $db_retir='NULL';
	$aadhar=isset($_POST['aadhar']) &&  pg_escape_string(htmlentities(trim($_POST['aadhar'])) )? test_input($_POST['aadhar']) :'';
/***************************************************************************************************************/
//                              Button Save	
/***************************************************************************************************************/

if(isset($_POST['butn_save']) && ($_POST['butn_save']=="Save"))
{
 
	$begtrans="BEGIN";
	$error=0;
	$exctrans=pg_query($conn,$begtrans);
	
	$chkrowexist=getAfield($conn,"emp_name","parameter.employee_m","where  emp_name='$empname' and emp_id='$employee_id'");
	if($chkrowexist)
	{
	  print("<script>alert('The Employee is Already Existed');</script>");
	}
	else
	{
	  $desig=getAfield($conn,"designation","security.designation","where  desigid='$designation'");
	  
	  $mesginset=InsertQry($conn,"parameter.employee_m","emp_id,emp_name,address,djoin,basic,phone,dob,designation,memo,approveflg,
	   userid,gender,blood_group,date_retirement,adhar_no","'$employee_id','$empname','$address','$db_joindt','$basicpay'
	   ,'$phoneno','$db_dob','$desig','$remarks',1,$CurUsId,$gender,'$blood','$db_retir','$aadhar'");
	  
	  if($mesginset==false)
	  {
	    pg_query($conn,"ROLLBACK");
		$error=1;
	  }
	  $num=isset($_POST['q_num']) && trim($_POST['q_num'] )? test_input($_POST['q_num']) :'';
	  $numrow=array();
	  $numrow=explode('~',$num);
	  $numrow[0]=1;
	  for($d=0; $d<count($numrow); $d++)
	  {
		$rowid=$numrow[$d];
		$qualifi=isset($_POST['qualif'.$rowid]) && $_POST['qualif'.$rowid] ?test_input($_POST['qualif'.$rowid]) :'0';        
		/*$univers*/$univer=isset($_POST['univer'.$rowid]) && trim($_POST['univer'.$rowid] )? test_input($_POST['univer'.$rowid]) :'0';
		$mark=isset($_POST['mark'.$rowid]) && trim($_POST['mark'.$rowid] )? test_input($_POST['mark'.$rowid]) :'0';
	    $completedt=isset($_POST['com_date'.$rowid]) && trim($_POST['com_date'.$rowid] )? test_input($_POST['com_date'.$rowid]):'';
		$name_ins=isset($_POST['insti_name'.$rowid]) && trim($_POST['insti_name'.$rowid] )? test_input($_POST['insti_name'.$rowid]) :'0';
		if($completedt==NULL)	
		{
		$completedt='NULL';
		}
		else
		{
		$completedt=$completedt;
		}
		if($mark==NULL)	
		{
		$mark='NULL';
		}
		else
		{
		$mark=$mark;
		}
	 //   $qualifi=getAfield($conn,"qualif_name","security.qualification","where  qualif_id='$qualif'");
		//$univer=getAfield($conn,"university_name","security.university","where university_id='$univers'"); 
	/*******************************************************************************/ 
		// if($completedt)$completedt=getdbdate($completedt);else $completedt='NULL';
		 if($completedt)$completedtdb=getdbdate($completedt);
		 $mesginset1=InsertQry($conn,"parameter.emp_qualification","emp_id,qualification,institution,university,complete_dt,mark_per"
		 ,"'$employee_id','$qualifi','$name_ins','$univer','$completedt','$mark'");
				
		 if($mesginset1==false)
		 {
	            pg_query($conn,"ROLLBACK");
				$error=1;
		  } 
	   }//end of forloop
	}//end else
	$activityflag=2;
	$activity_table_name='parameter.employee_m';
	$activity_table_index1=getmaximumvalue('emp_index',$activity_table_name,'');
	$activity_table_index=$activity_table_index1-1;
	$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid, 
	$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	if($error==0 && $activityqry==1)
	{    
		pg_query($conn,"COMMIT");
		 print("<script>alert('The Employee Details Added Sucessfully'); window.parent.location.href='employeedetails.php';</script>");
	}
	else
	{
	  /*print("<script>alert('The Employee Adding Failed');</script>");*/
	  print("error");
	}
  
}//if(isset($_POST['butn_save']) || isset($_POST['butn_appruv']))
/************************************************************************************************************/
//                                 BUTTON UPDATE
/************************************************************************************************************/
else if(isset($_POST['butn_save']) && ($_POST['butn_save']=="Update"))
{
	$employ_index=isset($_POST['employee_index']) && trim($_POST['employee_index'] )?test_input( $_POST['employee_index']) :'';
	
	$apprl_flg=getAfield($conn,"approveflg","parameter.employee_m","where emp_index='$employ_index'" );
			
	
	   $begtrans="BEGIN";
	   $error=0;
	   $exctrans=pg_query($conn,$begtrans);
			 
	   if($employ_index && $apprl_flg==1 || $apprl_flg==2)
		{
			 $desig=getAfield($conn,"designation","security.designation","where  desigid='$designation'");
	
			 $mes=UpdateQry($conn,"parameter.employee_m","emp_id='$empid',emp_name='$empname',address='$address',
					djoin='$db_joindt',basic='$basicpay',phone='$phoneno',dob='$db_dob',
					designation='$desig',memo='$remarks',approveflg=2,gender=$gender,blood_group='$blood',date_retirement='$db_retir',adhar_no='$aadhar'",
					"where emp_index=$employ_index");
		     if($mes==false)
			 { 
				 pg_query($conn,"ROLLBACK");
				 $error=1;
			 }
			 $num=isset($_POST['q_num']) && trim($_POST['q_num'] )? test_input($_POST['q_num']) :'';
			 $numrow=explode('~',$num);
			 $numrow[0]=1;
			 
			 for($d=0; $d<count($numrow); $d++)
			 {
				$rowid=$numrow[$d];
					  
		        $q_index=isset($_POST['q_index'.$rowid]) && $_POST['q_index'.$rowid] ?test_input($_POST['q_index'.$rowid]) :'';                       
		        $qualifi=isset($_POST['qualif'.$rowid]) && $_POST['qualif'.$rowid] ?test_input($_POST['qualif'.$rowid]) :0;                       
			    $univer=isset($_POST['univer'.$rowid]) && trim($_POST['univer'.$rowid] )? test_input($_POST['univer'.$rowid]) :0;
					  
	            $completedt=isset($_POST['com_date'.$rowid]) && trim($_POST['com_date'.$rowid])?test_input($_POST['com_date'.$rowid]):'';
	            $mark=isset($_POST['mark'.$rowid]) && trim($_POST['mark'.$rowid] )? test_input($_POST['mark'.$rowid]) :'';
				$name_ins=isset($_POST['insti_name'.$rowid]) && trim($_POST['insti_name'.$rowid] )? test_input($_POST['insti_name'.
				 $rowid]) :'';
				 
				 $dlt_dtial=isset($_POST['delt_hid']) && trim($_POST['delt_hid'] )? $_POST['delt_hid'] :'';
				//$qualifi=getAfield($conn,"qualif_name","security.qualification","where  qualif_id='$qualif'");
				//$univer=getAfield($conn,"university_name","security.university","where university_id='$univers'"); 
				
				//if($completedt)$completedt=getdbdate($completedt);else $completedt='NULL';
				 if($completedt)$completedtdb=getdbdate($completedt);
				 if($dlt_dtial && $q_index)
				{
					$ord_index = explode("~", $dlt_dtial);
					$n=sizeof($ord_index);
					
					for($i=1;$i<$n;$i++)
					{
						$sub_fiel=$ord_index[$i];
						 $sel_order_dep=isset($_POST['q_index'.$sub_fiel]) && trim($_POST['q_index'.$sub_fiel] )? $_POST['q_index'.$sub_fiel] :'';
						//echo $sel_order_dep;
						if($sel_order_dep && $sel_order)
						 $begtrans="BEGIN";
						  $error=0;
						  $exctrans=pg_query($conn,$begtrans);
						$msg_dlt=pg_query($conn,"delete from parameter.emp_qualification where qualif_index=$sel_order_dep");
						/*if($msg_dlt==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
						else
						{
						 pg_query($conn,"COMMIT");
				//// print("<script>alert('Employee Details Updated Successfully'); window.parent.location.href='employeedetails.php';
				 /*  </script>");
						}*/
					}
					
				}
				if($q_index=="")
				{ 
				//   $mes1=InsertQry($conn,"parameter.emp_qualification","emp_id,qualification,institution,university,complete_dt,mark_per"
				  //                ,"'$empid','$qualifi',' $name_ins','$univer','$completedt','$mark'");
				  $mes1=InsertQry($conn,"parameter.emp_qualification","emp_id,qualification,institution,university,complete_dt,mark_per"
				              ,"'$empid','$qualifi',' $name_ins','$univer',". ($completedt==NULL ? "NULL" : "'$completedtdb'") .",". ($mark==NULL ? "NULL" : "'$mark'") ."");
				  
		        }	
				else
				{
				
				   $mes1=UpdateQry($conn,"parameter.emp_qualification","qualification='$qualifi',institution='$name_ins'
				        ,university='$univer',complete_dt=". ($completedt==NULL ? "NULL" : "'$completedtdb'") .",mark_per=". ($mark==NULL ? "NULL" : "'$mark'") ."","where qualif_index='$q_index'");
			    }
				if($mes1==false)
				{
				  pg_query($conn,"ROLLBACK");
				  $error=1;
				}
			  }//forloop
			  $activityflag=3;
	$activity_table_name='parameter.employee_m';
	$activity_table_index1=getmaximumvalue('emp_index',$activity_table_name,'');
	$activity_table_index=$activity_table_index1-1;
	$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,
	$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			  if($error==0 && $activityqry==1)
			  {
				 pg_query($conn,"COMMIT");
				 print("<script>alert('Employee Details Updated Successfully'); window.parent.location.href='employeedetails.php';
				   </script>");
			  }	
			  else
			  {
			    print("<script>alert('Employee Details Updation Failed!!');</script>");
		      }	
		   }//if($employ_index && $apprl_flg==1 || $apprl_flg==2)
		   else
		   {
			 print("<script>alert('Employee Details cannot be updated!!');</script>");
		   }
}//if(isset($_POST['butn_save']) && ($_POST['butn_save']=="Update"))
/***************************************************************************/			
//                 Button Approve
/***************************************************************************/	
if(isset($_POST['butn_appruv']) && ($_POST['butn_appruv']=="Approve"))
{
      $begtrans="BEGIN";
	  $error=0;
	  $exctrans=pg_query($conn,$begtrans);
	  $employ_index=isset($_POST['employee_index']) && trim($_POST['employee_index'] )? test_input($_POST['employee_index']) :'';
	  $apprl_flg=getAfield($conn,"approveflg","parameter.employee_m","where emp_index='$employ_index'" );
      $dlt_dtial=isset($_POST['delt_hid']) && trim($_POST['delt_hid'] )? $_POST['delt_hid'] :'';
           
	 if($employ_index && ($apprl_flg==1 || $apprl_flg==2))
	 {
	   $mes_updt=UpdateQry($conn,"parameter.employee_m","approveflg=3,approve_userid=$CurUsId,approvedt='now()'","where 
	                      emp_index='$employ_index'");
	  $activityflag=5;
   	  $activity_table_name='parameter.employee_m';
	  $activity_table_index1=getmaximumvalue('emp_index',$activity_table_name,'');
	  $activity_table_index=$activity_table_index1-1;
	  $activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,
	  $activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	
	  if($mes_updt==true && $activityqry==1)
	  {
	   	pg_query($conn,"COMMIT");
		/*print("<script>alert('Employee Details Approved Successfully');</script>");*/
		print("<script>alert('Employee Details Approved Successfully'); window.parent.location.href='employeedetails.php';</script>");
	  }
	  else
	  {
		print("<script>alert('Employee Details Approved Failed');</script>");
	  }
    }//if($employ_index && ($apprl_flg==1 || $apprl_flg==2))
	else
	{
		print("<script>alert('Employee Details cannot be approved!!');</script>");
	}
}//if(isset($_POST['butn_appruv'])=="Approve")
/*******************************************************************************************/

if(isset($_POST['butn_delete']) && ($_POST['butn_delete']=="Delete"))
{

	$begtrans="BEGIN";
	$error=0;
	$exctrans=pg_query($conn,$begtrans);
	//echo "haiiiiii".$employee_id;
   $mes1=UpdateQry($conn,"parameter.employee_m","delete_flag=1","where emp_index='$employee_index'");
	   
	   	 if($mes1==false)
	  {
	    pg_query($conn,"ROLLBACK");
		$error=1;
	  }
		
	$activityflag=2;
	$activity_table_name='parameter.employee_m';
	$activity_table_index1=getmaximumvalue('emp_index',$activity_table_name,'');
	$activity_table_index=$activity_table_index1-1;
	$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid, 
	$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	if($error==0 && $activityqry==1)
	{    
		pg_query($conn,"COMMIT");
		 print("<script>alert('The Employee Details Delete Sucessfully'); window.parent.location.href='employeedetails.php';</script>");
	}
	else
	{
	  print("<script>alert(' Failed!!!!!!!!!!!!!!');</script>");
	}
//echo "hai";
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
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script>
/******************************************************************************************/
//  check  + button action on press ENTER KEY
/******************************************************************************************/
	$(document).keypress(function(k)
	{
		//console.log(k.keyCode);		
		if (k.keyCode == 13) 
		{
		var times=document.getElementById("product_num").value;
		
		if(times=="")
		{
		timesdis=2;
		
		}
		else
		{
		var sp_vlu=times.split('~')
		var len=sp_vlu.length;
		var vlaid=sp_vlu[len-1];
		timesdis=parseInt(vlaid);
		timesdis=timesdis+1;
		
		}
		var val=confirm("Do yo want to add more Qualification");
		
		if(val==true)
		{
		addmorequalif();
		document.getElementById("txt_product"+timesdis).focus();
		return false;
		}
		else
		{
		 /*document.getElementById("butn_save").focus();
		 return true;*/
		 var val='butn_save';
		 fullvalid1(val);
		 return true;
		}
		}
		
	});
/***************************************************************************/						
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
/***************************************************************************/	
// FUNCTION FOR VALIDATION
/***************************************************************************/
	function fullvalid(btnid)
	{  
	    var btnvlue=document.getElementById(btnid).value;
		if(!document.getElementById("empname").value)
		{
			alert("Please Enter Employee name");
			document.getElementById("empname").focus();
			return false;
		}
		else
		if(!document.getElementById("address").value)
		{
			alert("Please Enter Address");
			document.getElementById("address").focus();
			return false;
		}
		else if(document.getElementById("gender").value=="")
		{
			  alert("Please select Gender ");
			 return false;
		}
		else if(document.getElementById("date_ret").value=="")
		{
			alert("Please Select Date of Retirement");
			document.getElementById("date_ret").focus();
			return false;
		}
		else
		if(document.getElementById("designation").value==0)
		{
			alert("Please Select Designation");
			document.getElementById("designation").focus();
			return false;
		}
		else
		if(document.getElementById("phoneno").value==0)
		{
			alert("Please Enter Your Number");
			document.getElementById("phoneno").focus();
			return false;
		}
		else
		if(document.getElementById("basicpay").value==0)
		{
			alert("Please Enter The Basic");
			document.getElementById("basicpay").focus();
			return false;
		}
		else if(document.getElementById("dob").value=="")
		{
			alert("Please Select Date Of Birth");
			document.getElementById("dob").focus();
			return false;
		}
		else if(document.getElementById("joindt").value==0)
		{
			alert("Please Select Joining Date");
			document.getElementById("joindt").focus();
			return false;
		}
		var times=document.getElementById("q_num").value;
		if(times =="" || times)
		{
			if(times=="")
		     {
				timesdis=2;
		     }
		     else
		     {
				var sp_vlu=times.split('~');
				//alert(sp_vlu);
				var len=sp_vlu.length;
				var vlaid=sp_vlu[len-1];
				timesdis=parseInt(vlaid);
				timesdis=timesdis+1; 
		     }
			  var quali_prev=timesdis-1;
			  var qua=document.getElementById("qualif"+quali_prev).value;
			  var uni=document.getElementById("univer"+quali_prev).value;
			  /*if(qua ==0 )
			  {
				 alert("Please select Qualification");
				 document.getElementById("qualif"+quali_prev).focus();
				 return false;
			  }
			  else if(!document.getElementById("insti_name"+quali_prev).value)
			  {
				alert("Please Enter institution name");
				document.getElementById("insti_name"+quali_prev).focus();
				return false;
			  }
			  else if(uni==0)
			  {
				 alert("Please select University");
				 document.getElementById("univer"+quali_prev).focus();
				 return false;
			  }
			  else if(!document.getElementById("univer"+quali_prev).value)
			  {
				alert("Please select a University");
				document.getElementById("univer"+quali_prev).focus();
				return false;
			  }
			  else if(!document.getElementById("com_date"+quali_prev).value)
			  {
				alert("Please Enter Completed  Date");
				document.getElementById("com_date"+quali_prev).focus();
				return false;
			  }
			 else if(!document.getElementById("mark"+quali_prev).value)
			 {
				alert("Please Enter Marks");
				document.getElementById("mark"+quali_prev).focus();
				return false;
			 }*/
			 //else
			// {
				if(!document.getElementById("empname").value)
				{
				alert("Please Enter Employee name");
				document.getElementById("empname").focus();
				return false;
				}
				else
				if(!document.getElementById("address").value)
				{
				alert("Please Enter Address");
				document.getElementById("address").focus();
				return false;
				}
				else if(document.getElementById("gender").value=="")
				{
				alert("Please select Gender ");
				return false;
				}
				else if(document.getElementById("date_ret").value=="")
				{
				alert("Please Select Date of Retirement");
				document.getElementById("date_ret").focus();
				return false;
				}
				else
				if(document.getElementById("designation").value==0)
				{
				alert("Please Select Designation");
				document.getElementById("designation").focus();
				return false;
				}
				else
				if(document.getElementById("phoneno").value==0)
				{
				alert("Please Enter Your Number");
				document.getElementById("phoneno").focus();
				return false;
				}
				else
				if(document.getElementById("basicpay").value==0)
				{
				alert("Please Enter The Basic");
				document.getElementById("basicpay").focus();
				return false;
				}
				else if(document.getElementById("dob").value=="")
				{
				alert("Please Select Date Of Birth");
				document.getElementById("dob").focus();
				return false;
				}
				else if(document.getElementById("joindt").value==0)
				{
				alert("Please Select Joining Date");
				document.getElementById("joindt").focus();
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
					{
		            	return false;
					}
				}
			 // }
			}//if(times =="" || times)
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
/***************************************************************************/	
	function fullvalid1(btnid)
	{  
	    var btnvlue=document.getElementById(btnid).value;
		var times=document.getElementById("q_num").value;if(times=="")timesdis=2;
		if(times)
		{
				var sp_vlu=times.split('~');
				//alert(sp_vlu);
				var len=sp_vlu.length;
				var vlaid=sp_vlu[len-1];
				timesdis=parseInt(vlaid);
				timesdis=timesdis+1; 
		   
			  var quali_prev=timesdis-1;
			  var qua=document.getElementById("qualif"+quali_prev).value;
			  var uni=document.getElementById("univer"+quali_prev).value;
			  if(qua ==0 )
			  {
				 alert("Please select Qualification");
				 document.getElementById("qualif"+quali_prev).focus();
				 return false;
			  }
			  else if(!document.getElementById("insti_name"+quali_prev).value)
			  {
				alert("Please Enter institution name");
				document.getElementById("insti_name"+quali_prev).focus();
				return false;
			  }
			  else if(uni==0)
			  {
				 alert("Please select University");
				 document.getElementById("univer"+quali_prev).focus();
				 return false;
			  }
			  else if(!document.getElementById("univer"+quali_prev).value)
			  {
				alert("Please select a University");
				document.getElementById("univer"+quali_prev).focus();
				return false;
			  }
			 /*  else if(!document.getElementById("com_date"+quali_prev).value)
			  {
				alert("Please Enter Completed  Date");
				document.getElementById("com_date"+quali_prev).focus();
				return false;
			  }
			else if(!document.getElementById("mark"+quali_prev).value)
			 {
				alert("Please Enter Marks");
				document.getElementById("mark"+quali_prev).focus();
				return false;
			 }*/
			 else
			{
				if(!document.getElementById("empname").value)
				{
				alert("Please Enter Employee name");
				document.getElementById("empname").focus();
				return false;
				}
				else
				if(!document.getElementById("address").value)
				{
				alert("Please Enter Address");
				document.getElementById("address").focus();
				return false;
				}
				else if(document.getElementById("gender").value=="")
				{
				alert("Please select Gender ");
				return false;
				}
				else if(document.getElementById("date_ret").value=="")
				{
				alert("Please Select Date of Retirement");
				document.getElementById("date_ret").focus();
				return false;
				}
				else
				if(document.getElementById("designation").value==0)
				{
				alert("Please Select Designation");
				document.getElementById("designation").focus();

				return false;
				}
				else
				if(document.getElementById("phoneno").value==0)
				{
				alert("Please Enter Your Number");
				document.getElementById("phoneno").focus();
				return false;
				}
				else
				if(document.getElementById("basicpay").value==0)
				{
				alert("Please Enter The Basic");
				document.getElementById("basicpay").focus();
				return false;
				}
				else if(document.getElementById("dob").value=="")
				{
				alert("Please Select Date Of Birth");
				document.getElementById("dob").focus();
				return false;
				}
				else if(document.getElementById("joindt").value==0)
				{
				alert("Please Select Joining Date");
				document.getElementById("joindt").focus();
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
			}//if(times =="" || times)
	}
/***********************************************************************/					
	function show_confirm(button_name)
	{
		if(button_name == "Save")
			var r=confirm("Do you want to Add Employee ..?");
		else if(button_name == "Update")
			var r=confirm("Do you want to Update ..?");
		else if(button_name == "Approve")
			var r=confirm("Do you want to Approve ..?");
		if (r==true)
			return true;
		else
			return false;
	}
/***************************************************************************/						
	function clearsearch()
	{
		window.parent.location.href='employeedetails.php';
	}
	
	function deletefun()
	{
	var process=confirm('Do You Want to Delete ');
	if(process==false)
		{
		return false;
		}
	else
		{
		return true;
		}
	}
/***************************************************************/
	function addmorequalif()
	{
	  document.getElementById("q_num").value;
	  //alert(times);
	  if(times=="")
	  {
			timesdis=2;
	  }
	  else
	  {
		var sp_vlu=times.split('~');
		//alert(sp_vlu);
		var len=sp_vlu.length;
		var vlaid=sp_vlu[len-1];
		timesdis=parseInt(vlaid);
		timesdis=timesdis+1; 
      }
	  var quali_prev=timesdis-1;
	  var qua=document.getElementById("qualif"+quali_prev).value;
	  var uni=document.getElementById("univer"+quali_prev).value;
	  if(qua ==0 )
	  {
		 alert("Please select Qualification");
		 document.getElementById("qualif"+quali_prev).focus();
		 return false;
	  }
	  else if(!document.getElementById("insti_name"+quali_prev).value)
	  {
		alert("Please Enter institution name");
		document.getElementById("insti_name"+quali_prev).focus();
		return false;
	  }
	  else if(uni==0)
	  {
	   	 alert("Please select University");
		 document.getElementById("univer"+quali_prev).focus();
		 return false;
	  }
	/*  else if(!document.getElementById("com_date"+quali_prev).value)
	  {
		alert("Please Enter Completed  Date");
		document.getElementById("com_date"+quali_prev).focus();
		return false;
	  }
	 else if(!document.getElementById("mark"+quali_prev).value)
	 {
		alert("Please Enter Marks");
		document.getElementById("mark"+quali_prev).focus();
		return false;
	 }*/
	 else
	 {
	 document.getElementById('added'+timesdis).style.display="";
	 vlaid=times+'~'+timesdis;
	 document.getElementById("q_num").value=vlaid;
	 times=times+1;
     //alert(times);
    }
   }
/***************************************************************************/						
	function delqualif(im)
	{
	if(document.getElementById("butn_save").value=="Update")
			{
				var dlt=document.getElementById("delt_hid").value;
				var dlt=dlt+'~'+im;
				document.getElementById("delt_hid").value=dlt;
			}
	
		var times=document.getElementById("q_num").value;
		//alert(times);
		var sp_vlu=times.split('~')
		var len=sp_vlu.length;
		var dispvl="";
		
		for(var j=0;j<=len-1;j++)
		{
			if(sp_vlu[j]==im)
			{
				document.getElementById('added'+im).style.display="none";
				sp_vlu[j]=0;
				
			}
			if(sp_vlu[j]!="")
			{
				dispvl=dispvl+'~'+sp_vlu[j];
				
			}
			
		}
			document.getElementById("q_num").value=dispvl;
		    clear_row(im);
		}
/***************************************************************************/	
function clear_row(im)
{
	document.getElementById("univer"+im).value=0;
	document.getElementById("qualif"+im).value=0;
	document.getElementById("insti_name"+im).value="";
	document.getElementById("com_date"+im).value="";
	document.getElementById("mark"+im).value="";
}
/***************************************************************************/	
					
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
 <!----------------------------------------------------------------------------------->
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
 <!----------------------------------------------------------------------------------->
		<input type="hidden" name="txtcurdate" id="txtcurdate" value="<?php  print($curnt_date);?>">
	    <input type="text" name="employee_index" id="employee_index" value="">
		<input type="hidden" name="delt_hid" id="delt_hid" value="">
        <input type="hidden" name="product_num" id="product_num" value="">
        <input type="hidden" name="q_num" id="q_num" value="">
		<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	   <input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	   <input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
       <?php
if($flagfunc)
{
?>
      <!----------------------------------------------------------------------------------->
<table width="89%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
  <tr class="headerrow">
	 <td align="center"><b>EMPLOYEE DETAILS</b></td>
 </tr>
 <tr>
      <td><fieldset class="fieldsetnew">
<!----------------------------------------------------------------------------------->
		 <table width="963" height="121" >
              <tr>
                <td height="15" colspan="6" ><legend>EMPLOYEE DETAILS</legend></td>
             </tr>
           <!----------------------------------------------------------------------------------->
             <tr>
                 <td width="14" height="49"  align="left">&nbsp;</td>
               <td width="106"  align="left">ID</td>
               <td width="8">:</td>
               <td width="265"><input name="empid" type="text" id="empid" class="txtboxreadonly" readonly="yes" value="<?php
		          print($employee_id)?>"></td>
               <td width="146"  align="left">Address <span class="mandatory">*</span></td>
               <td width="10">:</td>
               <td width="356">
               <textarea name="address" id="address"  class="txtareabx" onPaste="return false" maxlength="100"></textarea></td>
               <td width="22"></td>
           </tr>
          <!--------------------------------------------------------->
            <tr>
                  <td height="47" align="left">&nbsp;</td>
                  <td align="left">Name <span class="mandatory">*</span></td>
                  <td>:</td>
                  <td><input type="text" name="empname" id="empname" class="txtbox"  onpaste="return false" maxlength="50"></td>
                  <td  align="left"> Phone <span class="mandatory">*</span></td>
                  <td>:</td>
                  <td ><input type="text" name="phoneno" id="phoneno" class="txtbox"  onKeyPress="return numeric(event) ;"
                    onpaste="return false" onBlur="return stringchknum(this.value,this.id);" 
                    onChange="return ValidatePhone(this.id)" maxlength="12">                  </td>
           </tr>
          <!--------------------------------------------------------->
            <tr>
                  <td height="47" align="left">&nbsp;</td>
                  <td align="left">Blood Group </td>
                  <td>:</td>
                  <td><input type="text" name="blood" id="blood" class="txtbox"  onpaste="return false" maxlength="50"></td>
                  <td align="left">Gender<span class="mandatory">*</span></td>
                  <td>:</td>
                  <td>
                  <select name="gender" id="gender">
                  <option value="">--select--</option>
                  <option value="1">Male</option>
                  <option value="2">Female</option>
                  </select>
                  </td>
           </tr>
            <!---------------------------------------------------------> 
            <tr>
                  <td height="47" align="left">&nbsp;</td>
                  <td align="left">Designation <span class="mandatory">*</span></td>
                  <td>:</td>
               <td>
                <select name="designation" id="designation" class="combo_small">
                <option value="0">--Select Designation--</option>
                <?php  LoadCombo($conn,"security.designation","desigid","designation",'',"order by designation asc"); ?>
                </select>              </td>
                <td  align="left"> Date of join <span class="mandatory">*</span></td>
                <td>:</td>
                <td ><input type="text" name="joindt" id="joindt"  value="<?php echo $curnt_date; ?>" class="textboxsmall1"
                onChange="checkDate(this),cmpdates(this, document.frm.txtcurdate.value);" autofocus="autofocus" maxlength="10" 
                onpaste="return false" onKeyPress="return numeric(event);">
                <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
               <script type="text/javascript">
				Calendar.setup({
				inputField : "joindt",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				});</script>              </td>
           </tr> 
             <!---------------------------------------------------------> 
            <tr>
                  <td height="47" align="left">&nbsp;</td>
                  <td align="left">Basic <span class="mandatory">*</span></td>
                  <td>:</td>
                  <td><input type="text" name="basicpay" id="basicpay" class="txtbox"  onKeyPress="return numeric(event);" 
                  maxlength="5" onPaste="return false"> 
                  <input type="hidden" name="img_id" id="img_id" value=""></td>
                  <td  align="left">Date of Retirement <span class="mandatory">*</span></td>
                  <td>:</td>
                  <td>
                  <input type="text" name="date_ret" id="date_ret"  value="<?php if($date_retir)echo $date_retir; ?>" 
                  class="textboxsmall1"
                  onChange="checkDate(this)" autofocus="autofocus" maxlength="10" 
                  onpaste="return false">
                 <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal3"/>
                 <script type="text/javascript">
				  Calendar.setup({
				  inputField : "date_ret",
				  ifFormat : "%d/%m/%Y",
				  button : "cal3"
				  });</script>  </td>
           </tr>
            <!---------------------------------------------------------> 
            <tr>
                  <td height="47" align="left">&nbsp;</td>
                  <td align="left">Date of Birth  <span class="mandatory">*</span></td>
                  <td>:</td>
                  <td><input type="text" name="dob" id="dob"  autofocus="autofocus" maxlength="10" class="textboxsmall1"
                   onChange="checkDate(this),cmpdates(this, document.frm.txtcurdate.value);" onpaste="return false" 
                   value="<?php if($dob) echo $dob; ?>">
		           <img src="../images/cal.gif"  width="20" height="18" border="0" align="absmiddle" id="cal12"/>
			  <script type="text/javascript">
                        Calendar.setup({
                           inputField : "dob",
                           ifFormat : "%d/%m/%Y",
                           button : "cal12"
                        });</script></td>
                  <td  align="left">Remarks  </td>
                  <td>:</td>
                  <td><textarea name="remarks" id="remarks" class="txtboxlargem1" onpaste="return false" cols="5" maxlength="100">
                  </textarea></td>
           </tr>
		   <tr>
		   <td height="47" align="left">&nbsp;</td>
                  <td align="left">Aadhar Card Number</td>
                  <td>:</td>
                  <td><input type="text" name="aadhar" id="aadhar" class="txtbox"  onKeyPress="return numeric(event);" 
                  maxlength="15" onPaste="return false"> </td>
		   </tr>
            <!---------------------------------------------------------> 
       	</table>
</br></br>
                   <table width="962">
                 <!--------------------------------------------------------->
			      <tr>
						<td colspan="7" ><center><legend>Add Qualification </legend></center></td>
					 </tr>
                    <!--------------------------------------------------------->
				    <tr bgcolor="#CC9999">
                        <th width="140" align="center" class="tdtr1s">Qualification</th>
                        <th width="200" align="center" class="tdtr1s">Name of  Institution</th>
                        <th width="120" align="center" class="tdtr1s">University</th>
                        <th width="206" align="center" class="tdtr1s">Completed On(Date) </th>
                        <th width="200" align="center" class="tdtr1s">Marks(% or CGPA) </th>
				  </tr>
				<!---------------------------------------------------------> 
				<tr id="added1">
					  <td nowrap="nowrap">
					     <input type="hidden" name="q_index1" id="q_index1" value="">
						<!--<select name="qualif1" id="qualif1" class="combo_small">
						<option value="0">--Select Qualification--</option>
						<?php  LoadCombo($conn,"security.qualification","qualif_id","qualif_name",'',"order by qualif_id asc"); ?>
						</select> -->    
						  <input type="text" name="qualif1" id="qualif1" maxlength="50" value="" class="txtboxlarge12" > </td>
					  <td><input type="text" name="insti_name1" id="insti_name1" maxlength="50" value="" class="txtboxlarge12" ></td>
					<!---------------------------------------------------------> 
			       <td>
				   <!--<select name="univer1" id="univer1" class="combo_small">
                     <option value="0">--Select University--</option>
                     <?php  LoadCombo($conn,"security.university","university_id","university_name",'',"order by university_id asc"); ?>
                   </select>-->
				  <input type="text" name="univer1" id="univer1" maxlength="100" value="" class="txtboxlarge12" > 
				   </td>
				 <!---------------------------------------------------------> 
				  <td>
                   <input type="text" name="com_date1" id="com_date1" value="" class="txtboxlarge12" maxlength="10"
                   onPaste="return false" onBlur="checkDate(this);">                 </td>
                 <!---------------------------------------------------------> 
					<td><input type="text" name="mark1" id="mark1" value="" class="txtboxlarge12" maxlength="5"
                    onKeyPress="return FloatCheck(event,this.value);" onPaste="return false">                 </td>
                 <!--------------------------------------------------------->
			      <td width="111"><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="return addmorequalif();"/>
                  </td>
				</tr>
				<?php
				  for($im=2;$im<=10;$im++)
				  {
				?>
		        <tr id="<?php echo 'added'.$im;?>" style="display:none">
		        <input type="hidden" name="q_index<?php echo $im ?>" id="q_index<?php echo $im ?>" value="">
			    <td>
				<!--<select name="qualif<?php echo $im ?>" id="qualif<?php echo $im ?>" class="combo_small">
                    <option value="0">--Select Qualification--</option>
                    <?php  LoadCombo($conn,"security.qualification","qualif_id","qualif_name",'',"order by qualif_id asc"); ?>
                    </select> -->
				 <input type="text" name="qualif<?php echo $im ?>" id="qualif<?php echo $im ?>" maxlength="50" value="" 
                 class="txtboxlarge12">  </td>
                <!--------------------------------------------------------->
			   <td align="center">
                 <input type="text" name="insti_name<?php echo $im ?>" id="insti_name<?php echo $im ?>" maxlength="50" value="" 
                 class="txtboxlarge12">               </td>
              <!--------------------------------------------------------->
			  <td align="center">
			  <!--<select name="univer<?php echo $im ?>" id="univer<?php echo $im ?>" class="combo_small">
               <option value="0">--Select University--</option>
               <?php  LoadCombo($conn,"security.university","university_id","university_name",'',"order by university_id asc"); ?>
                </select> -->
				 <input type="text" name="univer<?php echo $im ?>" id="univer<?php echo $im ?>" maxlength="100" value="" 
                 class="txtboxlarge12"> </td>
              <!--------------------------------------------------------->
			<td align="center"><input type="text" name="com_date<?php echo $im ?>" id="com_date<?php echo $im ?>" maxlength="10"
               value="" class="txtboxlarge12" onPaste="return false" onBlur="checkDate(this);">            </td>
             <!--------------------------------------------------------->
			<td align="center"><input type="text" name="mark<?php echo $im ?>" id="mark<?php echo $im ?>" value=""
             class="txtboxlarge12" maxlength="5" onKeyPress="return FloatCheck(event,this.value);" onPaste="return false">            </td>
             <!--------------------------------------------------------->
			<td align="left"><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="delqualif(<?php echo $im;?>)"/></td>
		</tr>
		<?php
		}
		?>
	</table>
    </fieldset></td></tr>
   <!----------------------------------------------------------------------------------->
    <tr>
		<td align="center"> 
        <!-- <input type="submit" name="butn_appruv" id="butn_appruv"  class="button1m" value="Approve"  <?php if($approvfunc<>5)
		  { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?> style="display:none;" 
          onClick="return fullvalid(this.id);">-->
		  
		  <input type="submit" name="butn_delete" id="butn_delete"  value="Delete"  class='button1 ' disabled='true' onClick='return deletefun();');">
		  
		  
		  <input type="submit" name="butn_save" id="butn_save"  value="Save" <?php if($savefunc<>1) 
		  { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?> onClick="return fullvalid(this.id);"> 
		  <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return clearsearch();"></td>
		<td width="1%">&nbsp;</td>
		<td width="1%"></td>
	</tr>
	  </table>
<br>
 <!----------------------------------------------------------------------------------->
<table width="93%" align="center">
		<tr>
		<td>
		<table id="employee_grid" class="display compact"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="8%" >Employee ID</th>
		<th width="15%" >Employee Name</th>
		<th width="17%" >Date of Join</th>
		<th width="24%" >Designation</th>
		<th width="21%" >Status</th>
		<th width="15%" >Edit</th>
</tr>
	 </thead>
     
	 <tfoot>
	  <tr >
		<th >Employee ID</th>
		<th >Employee Name</th>
		<th >Date of Join</th>
        <th >Designation</th>
        <th >Status</th>
		<th >Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#employee_grid').DataTable({
					 "order": [ 5, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 5}],
					"sAjaxSource": "employee_grid.php"
				});
				
		  		$('#employee_grid thead').css(
				{
					'cursor':'pointer',
					'font-size':'small'
				}
				);
				$('#employee_grid tbody,tfoot').css(
				{
					'font-size':'small'
				}
				
				);
				
		});
	</script>
	</td>
	</tr>
	</table>
 <!----------------------------------------------------------------------------------->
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
