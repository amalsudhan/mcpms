<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
include("../js/snccjsfns.js");
include("../Parameter/mcpmsajax.js");
include("../Godown/mcpmsajaxforval.js");
include("../Godown/mcpmscost.js");
include("../Expiry/mcpmsajaxexpire.js");
$conn= dbconnect();
$today =  date('d/m/Y');

$counter_index = $_SESSION['counter_id'];
if(!$counter_index) $counter_index =8;
if(isset($_POST['show_report']))
{
		 $_SESSION['title_issue']=$title1;
}
	
	
$curnt_date=date('d/m/Y');
$CurUsId=getCurUserId();
//echo $CurUsId;
$roleid=$_SESSION['user_role']; 
//$encripted_menuidies=$_REQUEST['pstr']; 
if(isset($_REQUEST['pstr']))
$encripted_menuidies=$_REQUEST['pstr'];
else
$encripted_menuidies=$_SESSION['pster_cntrsale'];
$_SESSION['pster_cntrsale']=$encripted_menuidies;


 $flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
 $savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
 $updatefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,3);//update 
 //$flagfunc=0;
 
	 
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

<!doctype html>
<html >
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
<head>
<title>MCPMS</title>
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<link type="text/css"  rel="stylesheet" href="../css/mcpmsstyle.css">
<link type="text/css"  rel="stylesheet" href="../js/jscalendar/calendar-win2k-cold-2.css">
<script src="../js/jquery2.js"></script>
 <script src="../js/jquery3.js"></script>
<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
<script type="text/javascript">
function go_pdf()
{
	
	var counter=document.getElementById("cmb_counter").value ;
	//alert(counter);
	var scheme_prefix=document.getElementById("cmb_prefix").value ;
	var bill_no1=document.getElementById("txt_billno").value ;
	var bill_no=counter+'/'+scheme_prefix+'/'+bill_no1;
	if(bill_no && counter=='15')
	{
	// alert(bill_no);
	window.open ('scheme_reprint.php?bill_no='+bill_no);
	}
	else
	{
	window.open ('reprint_sales.php?bill_no='+bill_no);
	}
	
}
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
		
function scheme_setting(element)
		{ //alert("hai");
		//alert(element.value);
		
				if(element.value =='15')
				{
						//document.getElementById('cmb_prefix').value = "";
						document.getElementById('cmb_prefix').disabled = false;
						
				}
				else
				{
						document.getElementById('cmb_prefix').value = "";
						document.getElementById('cmb_prefix').disabled = true;
				}
				
		}
</script>
</head>
<body>
<form action=""  method="post"  id="frm"  name ="frm">
<?php MasterPageHeader("../");
if($flagfunc)
	{
	?>
<br><br><br><br>
<table  class="tb_main1m" width="90%" cellpadding="3" cellspacing="3" border="0" align="center">
<tr class="headerrow">
	<td colspan="3">Bill Reprint</td>
</tr>
<tr>
    <td width="2%">&nbsp;</td>
   	<td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
    <table width = "89%">
      <tr>
       <td width="23%" height="62" >Bill No. <span class="mandatory">*</span></td>
                    <td width="48%" >:
                      <select name="cmb_counter" id="cmb_counter" class="combo_small"  style="width:120px "  onChange="scheme_setting(this),counter_setting(this);"  >
                        <option value="0">--Select Counter--</option>                        
						 <option value="15">LP</option>
                      </select>
					  <select name="cmb_prefix" id="cmb_prefix" class="combo_small"  style="width:120px " disabled="true"  >
                        <option value="0">--Select scheme--</option>
                        <?php  LoadCombo($conn,"counter.lp_sales_countup","scheme_index","scheme_prefix",'',"where id is not null  order by  scheme_index asc"); ?>
						
                      </select>
					  
            <input name="txt_billno" id="txt_billno" type="text"  autocomplete="off" size="10" maxlength="20" disabled="true"  ></td>
                    <td width="29%" nowrap="nowrap" >
					<!--onKeyUP="load_details('BillNoAutoComplete');" -->
			</td>
        </tr>
   
      <tr>
       <td height="42">&nbsp;</td>
       	<td><input name="show_report" type="submit" class="button" id="show_report" value="Show" onClick="go_pdf();">
	<input name="btn_clear" id="btn_clear"  type="reset" class="button" i value="Clear" onClick ="window.parent.location.href='bill_reprint01012018.php';" ></td>
      </tr>
    </table>
    </fieldset></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
</table>

</form>
<?php 
}
else
{
print("<script>alert('Not Sufficient Previlege!!');</script>");
}
?>
</body>
</html>
