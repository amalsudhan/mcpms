<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("mcpmsajaxaccounts.js");
	include("../System/headermaster.php");
	include("../Counter/edit_color_change.js");
    $conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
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
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
/********************************************************************************************************/	
	$date1=isset($_POST['date1']) && trim($_POST['date1'] )? test_input($_POST['date1']) :'';
	 $total = isset($_POST['txt_net_amt']) && $_POST['txt_net_amt'] ?test_input($_POST['txt_net_amt']) :0;
	if($date1) $date1=getdbdate($date1);
	
	function getindex()
	{
	    global $conn;
		$rslt=pg_query($conn,"select max(petty_cash_m_index) as cashindx from accounts.petty_cash_m");
		$myRow=pg_fetch_object($rslt);
		$emp_indx=$myRow->cashindx;
		return $emp_indx;
	}

/********************************************************************************************************/	
if(isset($_POST['butn_save']) && ($_POST['butn_save']=="Save"))
{ 
		$begtrans="BEGIN";
	    $error=0;
	    $mesginset=InsertQry($conn,"accounts.petty_cash_m","edate,approveflg,userid,created","'$date1',1,$CurUsId,'now()'");
	    if($mesginset==false)
	    {
	      pg_query($conn,"ROLLBACK");
		  $error=1;
	    }
		else
		{
		   $num=isset($_POST['q_num']) && trim($_POST['q_num'] )? test_input($_POST['q_num']) :'';
		   $total = isset($_POST['txt_net_amt']) && $_POST['txt_net_amt'] ?test_input($_POST['txt_net_amt']) :0.0;
		   $numrow=array();
		   $numrow=explode('~',$num);
		   $numrow[0]=1;
		   for($d=0; $d<count($numrow); $d++)
		   {
			 $rowid=$numrow[$d];
			 $amount=isset($_POST['amount'.$rowid]) && $_POST['amount'.$rowid] ?test_input($_POST['amount'.$rowid]) :0; 
			 $remarks=isset($_POST['remarks'.$rowid]) && $_POST['remarks'.$rowid] ?test_input($_POST['remarks'.$rowid]) :0; 
			 $particular=isset($_POST['particular'.$rowid]) && $_POST['particular'.$rowid] ?test_input($_POST['particular'.$rowid]) :0;
			  
			 $id=getindex();
					   
			 $mesginset1=InsertQry($conn,"accounts.petty_cash_d","petty_cash_m_index,amount,remarks,particular"
			 ,"$id,$amount,'$remarks','$particular'");
					
			 if($mesginset1==false)
			 {
					pg_query($conn,"ROLLBACK");
					$error=1;
			 } 	               
		  }	
	    }//else	  
	   if($error==0)
	   {   
	     pg_query($conn,"COMMIT");
		 print("<script>alert('Petty Cash Details Added Sucessfully'); window.parent.location.href='pettycashpay.php';</script>");
	   }
	   else
	  {
	    print("<script>alert('Petty Cash Details  Adding Failed');window.parent.location.href='pettycashpay.php';</script>");
	  }
	$activityflag=2;
	$activity_table_name='accounts.petty_cash_m';
	$activity_table_index1=getmaximumvalue('petty_cash_m_index',$activity_table_name,'');
	$activity_table_index=$activity_table_index1-1;
	$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
}//if($_POST['butn_save']=="Save")/**********************************************************************/
else if(isset($_POST['butn_save']) && ($_POST['butn_save']=="Update"))
{ 
	$petty_pay_index=isset($_POST['petty_index']) && trim($_POST['petty_index'] )?test_input( $_POST['petty_index']) :'';
	$apprl_flg=getAfield($conn,"approveflg","accounts.petty_cash_m","where petty_cash_m_index='$petty_pay_index'" );
	$total = isset($_POST['txt_net_amt']) && $_POST['txt_net_amt'] ?test_input($_POST['txt_net_amt']) :0;
	
	  $begtrans="BEGIN";
	  $error=0;
	  $exctrans=pg_query($conn,$begtrans);
	  if($petty_pay_index && $apprl_flg==1 || $apprl_flg==2)
	  {
	     $mes=UpdateQry($conn,"accounts.petty_cash_m","edate='$date1',approveflg=2,approve_userid=$CurUsId,approvedt='now()'","where 
			 petty_cash_m_index=$petty_pay_index");
	    if($mes==false)
	    { 
	      pg_query($conn,"ROLLBACK");
	      $error=1;
	    }
	    else
	    {
			if($petty_pay_index)
			{
			$ExtRow=ChekRowExist($conn,"petty_cash_m_index","accounts.petty_cash_d","where petty_cash_m_index=$petty_pay_index");
			if($ExtRow) $msg_delete=pg_query($conn,"delete from accounts.petty_cash_d where petty_cash_m_index=$petty_pay_index");
			}
			
	       $num=isset($_POST['q_num']) && trim($_POST['q_num'] )? test_input($_POST['q_num']) :'';
		   $numrow=explode('~',$num);
		   $numrow[0] = 1;
		   //echo count($numrow);
		   for($d=0; $d<count($numrow); $d++)
		   {
		     
				$rowid=$numrow[$d];
			    $index_d=isset($_POST['index'.$rowid])&& $_POST['index'.$rowid]?test_input($_POST['index'.$rowid]) :"";
				$amount=isset($_POST['amount'.$rowid]) && $_POST['amount'.$rowid] ?test_input($_POST['amount'.$rowid]) :0; 
			    $remarks=isset($_POST['remarks'.$rowid]) && $_POST['remarks'.$rowid] ?test_input($_POST['remarks'.$rowid]) :0; 
				$particular=isset($_POST['particular'.$rowid])&& $_POST['particular'.$rowid]?test_input($_POST['particular'.$rowid]):"";
				
				  if($particular && $amount>0)
				  {
				    $mesginset1=InsertQry($conn,"accounts.petty_cash_d","petty_cash_m_index,amount,remarks,particular","$petty_pay_index,$amount,'$remarks','$particular'");
					
			         if($mesginset1==false)
			          {
					     pg_query($conn,"ROLLBACK");
					     $error=1;
			          } 
				 }            
			}//foor
		}
			if($error==0)
	        {   
	           pg_query($conn,"COMMIT");
		       print("<script>alert('Petty Cash Details Updated Sucessfully');
				 window.parent.location.href='pettycashpay.php';</script>");
	        }
	        else
	        {
	           print("<script>alert('Petty Cash Details  Updation Failed');window.parent.location.href='pettycashpay.php';</script>");
	        }
		  
		  }//if($petty_pay_index && $apprl_flg==1 || $apprl_flg==2)
		  else
		  {
			  print("<script>alert('The Petty cash payment cannot be updated!!');</script>");
		  }
		  $activityflag=3;
	$activity_table_name='accounts.petty_cash_m';
	$activity_table_index1=getmaximumvalue('petty_cash_m_index',$activity_table_name,'');
	$activity_table_index=$activity_table_index1-1;
	$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
}
/****************************************************************************/
else if(isset($_POST['butn_appruv']) && ($_POST['butn_appruv']=="Approve"))
{
			$petty_pay_index=isset($_POST['petty_index']) && trim($_POST['petty_index'] )? test_input($_POST['petty_index']) :'';
			$apprl_flg=getAfield($conn,"approveflg","accounts.petty_cash_m","where petty_cash_m_index='$petty_pay_index'" );
 			$total = isset($_POST['txt_net_amt']) && $_POST['txt_net_amt'] ?test_input($_POST['txt_net_amt']) :0;
			if($petty_pay_index && ($apprl_flg==1 || $apprl_flg==2))
		    {
			  $mes_updt=UpdateQry($conn,"accounts.petty_cash_m","approveflg=3,approve_userid=$CurUsId,approvedt='now()'","where 
			                     petty_cash_m_index='$petty_pay_index'");
			  if($mes_updt==true)
			  {
				print("<script>alert('The Petty cash payment Approved Successfully');window.parent.location.href='pettycashpay.php';</script>");
			  }
			  else
			  {
				print("<script>alert('The Petty cash payment Approved Failed');window.parent.location.href='pettycashpay.php';</script>");
			  }
		   }//if($petty_pay_index && ($apprl_flg==1 || $apprl_flg==2))
		   else
		   {
		       print("<script>alert('The Petty cash payment cannot be approved!!');</script>");
		   }
		   $activityflag=5;
	$activity_table_name='accounts.petty_cash_m';
	$activity_table_index1=getmaximumvalue('petty_cash_m_index',$activity_table_name,'');
	$activity_table_index=$activity_table_index1-1;
	$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
}//if(isset($_POST['butn_appruv'])=="Approve")
/****************************************************************************/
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
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
    <script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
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
/************************************************************/		
	function fullvalid(btnid)
	{
		var btnvlue=document.getElementById(btnid).value;
		var times=document.getElementById("q_num").value;
		if(!document.getElementById("date1").value)
		{
			alert("Please Enter Date");
			document.getElementById("date1").focus();
			return false;
		}
		else if(times =="" || times)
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
			  if(!document.getElementById("particular"+quali_prev).value)
			  {
				alert("Please Enter particular");
				document.getElementById("particular"+quali_prev).focus();
				return false;
			  }
			  else if(!document.getElementById("amount"+quali_prev).value)
			  {
				alert("Please Enter Amount");
				document.getElementById("amount"+quali_prev).focus();
				return false;
			  }
			  else
			  {
			  	if(!document.getElementById("date1").value)
		        {
			       alert("Please Enter Date");
		           document.getElementById("date1").focus();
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
			  }//else
		 }//if(times =="" || times)
			else 
			{
			    //alert("hiiiiiiiiiiiiiiiiiiiiii");
				var  val = show_confirm(btnvlue);
				//alert("ki"+val);
				if(val==true)
				{
				 return true;
			   }
			   else
			   return false;
		  }
		   
	}
/************************************************************/	
function fullvalid1(btnid)
	{
		//alert ('cvvvvvvvvvvvvvvv');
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
			
			if(!document.getElementById("particular"+quali_prev).value)
			{
				alert("Please Enter particular");
				document.getElementById("particular"+quali_prev).focus();
				return false;
			}
			else if(!document.getElementById("amount"+quali_prev).value)
			{
				alert("Please Enter Amount");
				document.getElementById("amount"+quali_prev).focus();
				return false;
			}
			else
			{
				if(!document.getElementById("date1").value)
				{
					alert("Please Enter Date");
					document.getElementById("date1").focus();
					return false;
				}
				else
				{    //alert(btnid);
					var  val=show_confirm(btnvlue);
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
/************************************************************/		
	function show_confirm(button_name)
	{
		//alert("ji"+button_name);
		if(button_name == "Save")
			var r=confirm("Do you want to Save Pettycash Details ..?");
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
/**************************************************************************************/
	function addmorequalif()
	{
	 var times=document.getElementById("q_num").value;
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
			 // clear_tbl_row(timesdis);
			  if(!document.getElementById("particular"+quali_prev).value)
			  {
				alert("Please Enter particular");
				document.getElementById("particular"+quali_prev).focus();
				return false;
			  }
			  else if(!document.getElementById("amount"+quali_prev).value)
			  {
				alert("Please Enter Amount");
				document.getElementById("amount"+quali_prev).focus();
				return false;
			  }
			  else
	          {
				 document.getElementById('added'+timesdis).style.display="";
				 vlaid=times+'~'+timesdis;
				 document.getElementById("q_num").value=vlaid;
				// times=times+1;
				 //alert(times);
			  }
			}//if(times =="" || times)
	        
   }
/***************************************************************************/						

function delqualif(im)
{
		var times=document.getElementById("q_num").value;
		//alert(times);
		//alert("im="+im);
		var sp_vlu=times.split('~')
		var len=sp_vlu.length;
		var dispvl="";
		
		for(var j=0;j<=len-1;j++)
		{
			if(sp_vlu[j]==im)
			{
				
				document.getElementById('added'+im).style.display="none";
				//dispvl=dispvl+'~'+sp_vlu[j];
				sp_vlu[j]=0;
			}
			if(sp_vlu[j]!="")
			{
			dispvl=dispvl+'~'+sp_vlu[j];
			}
		}
			document.getElementById("delt_hid").value=dispvl;
			document.getElementById("q_num").value=dispvl;
			clear_row(im);
			grand_total();
			
			
 }
 /**************************************************************************/
 function clear_row(im)
		{
			document.getElementById("particular"+im).value="";
			document.getElementById("amount"+im).value="";
			document.getElementById("remarks"+im).value="";
		}
 
/***************************************************************************/	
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
		var val=confirm("Do yo want to add  new Petty Cash Details");
		if(val==true)
		{
		//alert("hi");
		  addmorequalif();
		  document.getElementById("particular"+timesdis).focus();
		  return false;
		}
		else
		{
		  //alert("helo");
		 //document.getElementById("butn_save").focus();
		 var val='butn_save';
		 fullvalid1(val);
		 return true;
		}
	 }
		
	});
	/*****************************************************/
	function total_amt(id)
	{
	  grand_total();
	}
	/*****************************************************/
	function grand_total()
	{
							
		var times=document.getElementById("q_num").value;
		split_value=new Array();
		split_value=times.split('~')
		split_value[0]=1;
		var tot=0;
		for(i=0; i<split_value.length;i++)
		{
				ind_qty=parseFloat(document.getElementById('amount'+split_value[i]).value.trim());
				if(!ind_qty)
				ind_qty=0;
				tot=tot+ind_qty;
				
		}
		document.getElementById('txt_net_amt').value=tot;
	}
/************************************************************************************/		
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
    <input type="hidden" name="img_id" id="img_id" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
    <input type="hidden" name="q_num" id="q_num" value="">
    <input type="hidden" name="delt_hid" id="delt_hid" value="">
    <input type="hidden" name="product_num" id="product_num" value="">
<?php
if($flagfunc)
{
?>
<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
<!------------------------------------------------------------------------->

	<tr class="headerrow">
		<td colspan="3" align="center"><b>PETTY CASH PAYMENT</b></td>
	</tr>
	<tr>
	  <td class="labels"><fieldset class="fieldsetnew">
<!------------------------------------------------------------------------->
		<table width="56%" >
<tr>
              <td colspan="3" ><legend>PETTY CASH PAYMENT</legend></td>
	  	   </tr>
       <!------------------------------------------------------------------------->
		<tr>
		  <td width="9%" align="center"><label class="fontlabel">
		     <div align="left">Date<span class="mandatory">*</span></div></label>
          </td>
		  <td width="2%">:</td>
		  <td width="89%">
           <input type="text" name="date1" id="date1" class="txtbox" value="<?php echo $curnt_date; ?>" 
           onChange="checkDate(this),cmpdates(this, document.frm.txtcurdate.value);" onpaste="return false"
           onKeyPress="return numeric(event);" maxlength="10" />
           <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
		   <script type="text/javascript">
				Calendar.setup({
				inputField : "date1",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
		   </script>
        </td></tr>
	    </table>
    <!------------------------------------------------------------------------->
      <br><br><center>
        <table width="594">
      
		<tr bgcolor="#CC9999">
           <th width="146" align="center" class="tdtr1s">Particular</th>
           <th width="146" align="center" class="tdtr1s">Amount</th>
           <th width="146" align="center" class="tdtr1s">Remarks</th>
		</tr>
	<!---------------------------------------------------------> 
	 <tr id="added1">
         <td nowrap="nowrap">
           <!-- <textarea name="particular1" id="particular1" class="txtareabx" onpaste="return false" maxlength="50" required rows="2">
            </textarea>  -->
           <input type="text" name="particular1" id="particular1" class="txtbox" onpaste="return false"  /></td>
         <td>
            <input type="text" name="amount1" id="amount1" class="txtbox" onpaste=" return false" maxlength="10" onKeyUp="total_amt(1);" 
             onKeyPress="return FloatChecknew(event,this.value);" onBlur="return stringchknum(this.value,this.id);"/>         </td>
         <td>
        <!-- <textarea name="remarks1" id="remarks1" class="txtareabx" onpaste="return false" maxlength="50" rows="0"></textarea>-->
         <input type="text" name="remarks1" id="remarks1" class="txtbox" onpaste="return false"  /> 
         <input type="hidden" name="index1" id="index1" class="txtbox"/></td>
         <td width="136"><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="return addmorequalif();"/></td>
	 </tr>
   <!---------------------------------------------------------> 
	<?php
	for($im=2;$im<=10;$im++)
	{
	?>
	<tr id="<?php echo 'added'.$im;?>" style="display:none">
		 <input type="hidden" name="q_index<?php echo $im ?>" id="q_index<?php echo $im ?>" value="">
	<td>
       <!-- <textarea name="particular$im" id="particular$im" class="txtareabx" onpaste="return false" maxlength="50" required></textarea>-->
       <input type="text" name="particular<?php echo $im ?>" id="particular<?php echo $im ?>" class="txtbox" onpaste="return false"  /></td>

  <!--------------------------------------------------------->
		<td align="center">
         <input type="text" name="amount<?php echo $im ?>" id="amount<?php echo $im ?>" class="txtbox" onpaste=" return false" maxlength="10" onKeyUp="total_amt(<?php echo $im ?>);"
          onKeyPress="return FloatChecknew(event,this.value);" onBlur="return stringchknum(this.value,this.id);"/>        </td>
  <!--------------------------------------------------------->
	    <td align="center">
        <input type="text" name="remarks<?php echo $im ?>" id="remarks<?php echo $im ?>" class="txtbox" onpaste="return false"  />
        <input type="hidden" name="index<?php echo $im ?>" id="index<?php echo $im ?>" class="txtbox"/>
       <!-- <textarea name="remarks$im" id="remarks$im" class="txtareabx" onpaste="return false" maxlength="50"></textarea>--> 
       </td>
  <!--------------------------------------------------------->
	 <td align="left"><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="delqualif(<?php echo $im;?>)"/></td>
		</tr>
		<?php
		}
		?>
		<tr >
				  <td colspan="2"><div align="right">Net Amount : </div></td>
				  <td><input type="text" name="txt_net_amt" id="txt_net_amt" value="" class="textboxsmallpage" readonly="true"  ></td>
				  <td></td>
				</tr>
	</table></center>
 <!--------------------------------------------------------->
   </fieldset></td>
   <td colspan="2"></td>
  </tr>
  
	  <tr>
    <td colspan="2"></td>
  	</tr>
		<tr>
			<td align="center"> 
            <input type="submit" name="butn_appruv" id="butn_appruv"  value="Approve" <?php if($approvfunc<>5) 
			{ echo "class='button1'"; echo 'disabled'; } else echo "class='button1m'";?> onClick="return fullvalid(this.id);" 
             style="display:none;">
             
            <input type="submit" name="butn_save" id="butn_save"  value="Save" onClick="return fullvalid(this.id);" 
			<?php if($savefunc<>1){ echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>>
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
		<th>Amount</th>
		<th>Date</th>
		<th>Status</th>
		<th>Edit</th>
</tr>
	 </thead>
	 <tfoot>
	  <tr>
		<th>Amount</th>
		<th>Date</th>
		<th>Status</th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#pettycash_grid').DataTable({
					 "order": [ 0, 'desc' ],
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 3}],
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
