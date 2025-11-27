<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	include("scheme_change_ajax.js");
	$conn=dbconnect();
	$user_offtype_id=$_SESSION['office_type'];
	$counter_index = $_SESSION['counter_id'];
	$officeid=$_SESSION['office_id'];
	//echo "office".$officeid;
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$curnt_date=date('d/m/Y');
	$cur_userid=getCurUserId();
	$CurUsId=getCurUserId();
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	//print "value of se===".$_SESSION['pstr']=$encripted_menuidies;
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_scheme'];
	$_SESSION['pster_scheme']=$encripted_menuidies;
	$activitytime=date('H:i:s');
	$activitydate=date('Y-m-d');
	$savefnc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,2);//delete
	$flagfunc=check_permission($encripted_menuidies,$conn,$cur_userid,$roleid); 
	
	//echo "cur_userid=".$cur_userid."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."delfunc=".$delfunc;
	if($_SERVER['REQUEST_METHOD']=="POST")
	{
			$beg_wrk="BEGIN WORK";
			$ret_wrk="ROLLBACK WORK";
			$com_wrk="COMMIT WORK";
			//print "val====".$encripted_menuidies=$_SESSION['pstr'];
			$counter_index = isset($_POST['cmb_counter']) && $_POST['cmb_counter'] ?test_input($_POST['cmb_counter'] ):'0';
			if($counter_index==1)  $counter_id='LP';
			else if($counter_index==2)  $counter_id='PP';
			//$counter_id =  getAfield($conn,"counter_id","parameter.counter_m","where counter_index = $counter_index");
			$billno_num_part = isset($_POST['txt_billno']) && $_POST['txt_billno'] ?test_input($_POST['txt_billno'] ):'0';
			$billno = $counter_id."/".$billno_num_part;
			//$bill_index = getAfield($conn,"bill_index","counter.sales_m","where billno = '$billno' and counter_index = $counter_index ");
			$bill_index = getAfield($conn,"bill_index","counter.sales_m","where billno = '$billno'");
			$scheme=isset($_POST['txt_scheme']) && $_POST['txt_scheme'] ?test_input($_POST['txt_scheme'] ):'0';
			$new_scheme=isset($_POST['sel_scheme']) && $_POST['sel_scheme'] ?test_input($_POST['sel_scheme'] ):'0'; 
			$scheme_num=isset($_POST['txt_scheme_num']) && $_POST['txt_scheme_num'] ?test_input($_POST['txt_scheme_num'] ):'0';
			$userid = $cur_userid;
			if(isset($_POST['butn_save']) && $_POST['butn_save'] == "Change"  )
			{
					$error = 0;
					pg_query ($conn, $beg_wrk);
					if($scheme_num && $billno && $new_scheme && $scheme )
					{
					
						$sales_cancel=UpdateQry($conn,"counter.sales_m","scheme_index='$new_scheme'","WHERE bill_index='$bill_index'");
							
							$activityflag=3;
							$activity_table_name='counter.sales_m';
							$activity_table_index1=getmaximumvalue('bill_index',$activity_table_name,'');
							$activity_table_index=$activity_table_index1-1;
							//echo "RESHMA".$encripted_menuidies;
							$activityqry=activity_log_keeping($cur_userid,$client_ip,$activitydate,$activitytime,$officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$user_offtype_id,$remarks);
							if($error == 1 && $activityqry==0)
							{
									pg_query($conn,$ret_wrk);
									$dis_msg = "Operation Failed";
							}
							else if($error == 0 && $activityqry==1)
							{		
									pg_query($conn,$com_wrk);
									/*echo "<script> alert('Scheme changed successfully!!'); </script>";
									print("<script> window.parent.location.href='scheme_change.php?pastr='$encripted_menuidies;</script>");*/
									print("<script>alert('Scheme changed successfully'); window.parent.location.href='scheme_change.php';</script>");
							}
					}
					else
					{
							$dis_msg = "Please correctly insert all mandatory input fields";
							
					}
							
			}
			
			if($dis_msg)
			msgalert($dis_msg);
	}////////////($_SERVER method if//////////
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">

	<!-- <script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script> -->
	
	<link type="text/css" rel="stylesheet" href="../css/default_style.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<script>
	function loadbill()
	{
	$(function() {
		$( "#txt_billno" ).autocomplete({
		//source: 'counter_sales_cancel_search.php?counter_id='+document.getElementById('cmb_counter').value,
		source: 'counter_sales_cancel_search.php',
		minLength: 1
		});
		
	});
	}
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////                                                     For  Counter Setting And  BillNo Box Enabling                                                    ///////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		function counter_setting(element)
		{
				if(element.value !=  0)
				{
						document.getElementById('txt_billno').value = "";
						document.getElementById('txt_billno').disabled = false;
						
				}
				else
				{
						document.getElementById('txt_billno').value = "";
						document.getElementById('txt_billno').disabled = true;
				}
				
		}
		function fullvalid(btnid)
		{
				if(document.getElementById('cmb_counter').value == 0)
				{
						alert("Please choose a counter  !!");
						document.getElementById('cmb_counter').focus();
						return false;
				}
				else if(!document.getElementById('txt_billno').value.trim())
				{
						alert("Please Enter a the number part of Bill Number !!");
						document.getElementById('txt_billno').focus();
						return false;
				}
				else if(document.getElementById('sel_scheme').value=="")
				{
						alert("Please Enter the scheme !!");
						document.getElementById('sel_scheme').focus();
						return false;
				}
				else 
				return true;
		}
		function resetall()
		{
			window.parent.location.href='scheme_change.php';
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
	<?php
	if($flagfunc)
	{
	?>
	<form id="frm" name="frm" method="post"   >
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
	
	<input type="hidden" name="product_num" id="product_num" value="" >
	<table width="100%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
      <tr class="headerrow">
        <td colspan="6" align="center"><b>Scheme Change</b></td>
      </tr>
      <tr>
        <td height="299" colspan="4" align="center" ><fieldset  class="fieldsetnew1" >
          <table width="100%"  align="center">
            <tr>
              <td colspan="6" ><legend>Bill Details</legend></td>
            </tr>
            <tr>
              <td width="50%"  align="right">Bill No. <span class="mandatory">*</span></td>
              <td width="5%" >:</td>
              <td width="30%" nowrap="nowrap" ><select name="cmb_counter" id="cmb_counter" class="combo_small"  style="width:120px "  onChange="counter_setting(this);"  >
                  <option value="0">--Select</option>
                  <?php // LoadCombo($conn,"parameter.counter_m","counter_index","counter_name",'',"where status='C' order by counter_name asc"); ?>
				    <option value="1">LP</option>
					  <option value="2">PP</option>
                </select>
            /
            <input name="txt_billno" id="txt_billno" type="text"  autocomplete="on" size="5" maxlength="10"disabled="true"   onKeyPress="return numeric(event),loadbill() ;"   onChange="return load_scheme('LoadScheme');">
            <!--onKeyUP="load_details('BillNoAutoComplete');" -->
              </td>
              <td width="50%"  align="right">&nbsp;</td>
              <td width="5%" >&nbsp;</td>
              <td width="30%" >&nbsp;</td>
            </tr>
           <tr>
              <td width="50%"  align="right">Scheme</td>
              <td width="5%" >:</td>
              <td width="30%" nowrap="nowrap" >
            <input name="txt_scheme" id="txt_scheme" type="text"  size="25" maxlength="50" readonly="readonly">  <input name="txt_scheme_num" id="txt_scheme_num" type="hidden"  size="10" maxlength="50" readonly="readonly">
            <!--onKeyUP="load_details('BillNoAutoComplete');" -->
              </td>
              <td width="50%"  align="right">&nbsp;</td>
              <td width="5%" >&nbsp;</td>
              <td width="30%" >&nbsp;</td>
            </tr>
			<!-- <tr>
              <td width="50%"  align="right">New Scheme</td>
              <td width="5%" >:</td>
              <td width="30%" nowrap="nowrap" >
            <input name="txt_scheme_new" id="txt_scheme_new" type="text"  size="25" maxlength="50">
        
              </td>
              <td width="50%"  align="right">&nbsp;</td>
              <td width="5%" >&nbsp;</td>
              <td width="30%" >&nbsp;</td>
            </tr>-->
			  <tr>
                     <td width="50%"  align="right">New Scheme <span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><select name="sel_scheme" id="sel_scheme" onChange="dispscheme(this.value);">
					  <option value="0" selected>--Select--</option>
					<?php
					
						LoadCombo($conn,"parameter.lp_customer_m","customer_index","cname","","","where customer_index is not null "); 
					
					?>
					</select></td>
					</tr>
        </table>
        </fieldset></td>
      </tr>
      <tr>
       
        <td colspan="3" width="36%" align="right"><input type="submit" name="butn_save" id="butn_save" value="Change" onClick="return fullvalid();" <?php if($savefnc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>/></td>
        <td colspan="3" width="40%" align="left"><input type="reset" class="button1m" name="butn_clear" id="butn_clear" value="Clear" onClick="return resetall();"/></td>

      </tr>
    </table>
	</form>
		
	<!--<script type="text/javascript">
		$(document).ready(
		function(){
				$('#refund_item_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 4 }],
					"sAjaxSource": "refund_items_grid.php"
				});
				
		  		$('#refund_item_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#refund_item_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>-->
	<?php 
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>
	
</body>
</html>
