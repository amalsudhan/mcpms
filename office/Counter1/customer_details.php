<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Counter/mcpmsajaxcountr.js");
	include("../System/headermaster.php");
	include("../Counter/edit_color_change.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	//$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	//$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	
	if($_REQUEST['pstr'])
	{
    $encripted_menuidies=$_REQUEST['pstr'];
	$_SESSION['menuid_cust']=$encripted_menuidies;
	}
	else $encripted_menuidies=$_SESSION['menuid_cust'];
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	//$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	//$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//$savefunc=1;$updatefunc=1;
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$nxtcust_id=getnextcustomr($conn);
	function getnextcustomr($conn)
	{
		
		
		$rslt=pg_query($conn,"select max(customer_index) as cindx from parameter.lp_customer_m");
		$myRow=pg_fetch_object($rslt);
		$cst_indx=$myRow->cindx;
		if($cst_indx)
		{
			$customer_id=getAfield($conn,"customer_id","parameter.lp_customer_m","where customer_index=$cst_indx");
			$id=explode("CUS", $customer_id);
			
			$nxtid=$id[1]+1;
			$nxt_cust_id='CUS'.$nxtid;
		}
		else
		{
			$nxtid=1;
			$nxt_cust_id='CUS'.$nxtid;
		}
		
		return($nxt_cust_id);
	}

if(isset($_POST['butn_customr']))
{
	///////////////Value Posted//////////////////////////////////////////////////////////////////////////////////////////////////
	
	$custmr_id=isset($_POST['custmr_id']) && trim($_POST['custmr_id'] )?pg_escape_string(trim( $_POST['custmr_id'])) :'';
	$custmr_name=isset($_POST['custmr_name']) && trim($_POST['custmr_name'] )?pg_escape_string(trim( $_POST['custmr_name'])) :'';
	$custmr_address=isset($_POST['custmr_address']) && trim($_POST['custmr_address'] )?pg_escape_string(trim( $_POST['custmr_address'])) :'';
	$custmr_phon=isset($_POST['phone']) && trim($_POST['phone'] )?pg_escape_string(trim( $_POST['phone'])) :'';
	
	//////////////Save Product/////////////////////////////////////////////////////////////////////////////////////////////////	
	
	if($_POST['butn_customr']=="Add Customer")
	{
		$custmr_id=getnextcustomr($conn);
		$chkrowexist=getAfield($conn,"cname","parameter.lp_customer_m","where  cname='$custmr_name' and customer_id='$custmr_id'");
		if($chkrowexist)
		{
			print("<script>alert('The Customer is Already Existed');</script>");
		}
		else
		{
			$mesginset=InsertQry($conn,"parameter.lp_customer_m","customer_id,cname,address,phone,userid","'$custmr_id','$custmr_name','$custmr_address','$custmr_phon',$CurUsId");
			
			if($mesginset==true)
			{
				print("<script>alert('The Customer Details Added Sucessfully'); window.parent.location.href='customer_details.php';</script>");
			}
			else
			{
				print("<script>alert('The Customer Adding Failed');</script>");
			}
			
		}
	}
	if($_POST['butn_customr']=="Update")
	{
		$custmr_index=isset($_POST['cust_index']) && trim($_POST['cust_index'] )?pg_escape_string(trim( $_POST['cust_index'])) :'';
		$mes=UpdateQry($conn,"parameter.lp_customer_m","cname='$custmr_name',address='$custmr_address',phone='$custmr_phon'","where customer_index=$custmr_index");
		if($mes==true)
		/*print("<script>alert('Updated Successfully');</script>");*/
		print("<script>alert('Updated Successfully'); window.parent.location.href='customer_details.php';</script>");
		else
		print("<script>alert('Updation Failed!!');</script>");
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
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
	<script type="text/javascript">
	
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
		
		if(!document.getElementById("custmr_id").value)
		{
			alert("Please Enter Customer Id");
			document.getElementById("custmr_id").focus();
			return false;
		}
		else
		if(!document.getElementById("custmr_name").value)
		{
			alert("Please Enter Customer Name");
			document.getElementById("custmr_name").focus();
			return false;
		}
		else
		if(!document.getElementById("custmr_address").value)
		{
			alert("Please Enter Customer Address");
			document.getElementById("custmr_address").focus();
			return false;
		}
		/*else
		if(!document.getElementById("phone").value)
		{
			alert("Please Enter Customer Phone No");
			document.getElementById("phone").focus();
			return false;
		}*/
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
		if(button_name == "Add Customer")
			var r=confirm("Do you want to Add Customer ..?");
		else if(button_name == "Update")
			var r=confirm("Do you want to Update ..?");
				
		if (r==true)
			return true;
		else
			return false;
	}
	function resetall()
	{
		document.getElementById("butn_product").value='Add Product';
	}
	function searchvalid()
	{
		if(document.getElementById("searchby").value==0)
		{
			alert("Please Select Search By");
			document.getElementById("searchby").focus();
			return false;
		}
		else
		if(!document.getElementById("searchvalue").value)
		{
			alert("Please Enter Search Value");
			document.getElementById("searchvalue").focus();
			return false;
		}
		else
		return true;
	}
	function clearsearch()
	{
		document.getElementById("cust_index").value="";
		document.getElementById("custmr_id").value="";
		document.getElementById("custmr_name").value="";
		document.getElementById("custmr_address").value="";
		document.getElementById("phone").value="";
			
		document.getElementById("butn_customr").value="Add Customer";
	}
	function goaction()
	{
		
		window.open('customr_detial_pdf.php');
	}
	function goactionex()
	{
		
		window.open('customr_detial_excel.php');
	}
	</script>
	 <script>
	$(function() {

		$( "#custmr_id" ).autocomplete({
		source: 'cust_id.php',
		minLength: 1
		});
		
		
	});
	
	
	</script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	 
	

	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
</head>
<body>
	<form id="frm" name="frm" method="post" action="">
	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
	<?php
	if($flagfunc)
	{
	?>
	<input type="hidden" name="cust_index" id="cust_index" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="img_id" id="img_id" value="">
    <table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="6" align="center"><b>CUSTOMER DETAILS</b></td>
		</tr>
		<tr>
		<td colspan="4" class="labels"><fieldset class="fieldsetnew">
        <table width="100%">
          <tr>
            <td colspan="5" ><legend>Customer Details</legend></td>
            <td colspan="2"></td>
          </tr>
          <tr>
            <td width="2%">&nbsp;</td>
            <td width="33%">&nbsp;</td>
            <td width="19%"></td>
            <td width="2%"></td>
            <td width="24%" align="center">&nbsp;</td>
            <td width="14%">&nbsp;</td>
            <td width="6%">&nbsp;</td>
          </tr>
          <tr>
            <td width="2%">&nbsp;</td>
            <td width="33%" align="left">&nbsp;</td>
            <td width="19%" align="left" style="font-size:13px; font-weight: bold; ">Customer Id </td>
            <td width="2%">:</td>
            <td width="24%" align="left"><input type="text" name="custmr_id" id="custmr_id" value="<?php echo $nxtcust_id ?>" class="txtboxreadonly"  maxlength="20" readonly="readonly"></td>
            <td width="14%">&nbsp;</td>
            <td width="6%">&nbsp;</td>
          </tr>
          <tr>
            <td width="2%">&nbsp;</td>
            <td width="33%" align="left">&nbsp;</td>
            <td width="19%" align="left" style="font-size:13px; font-weight: bold; ">Name<span class="mandatory">*</span></td>
            <td width="2%">:</td>
            <td width="24%" align="left"><input type="text" name="custmr_name" id="custmr_name" value="" class="txtbox"  maxlength="40"></td>
            <td width="14%">&nbsp;</td>
            <td width="6%">&nbsp;</td>
          </tr>
          <tr>
            <td width="2%">&nbsp;</td>
            <td width="33%" >&nbsp;</td>
            <td width="19%" align="left" style="font-size:13px; font-weight: bold; ">Address<span class="mandatory">*</span></td>
            <td width="2%">:</td>
            <td width="24%" align="left"><textarea name="custmr_address" id="custmr_address" rows="2" cols="16" class="txtareabx" maxlength="100"></textarea></td>
            <td width="14%">&nbsp;</td>
            <td width="6%">&nbsp;</td>
          </tr>
          <tr>
            <td width="2%">&nbsp;</td>
            <td width="33%" align="left">&nbsp;</td>
            <td width="19%" align="left" style="font-size:13px; font-weight: bold; ">Phone Number </td>
            <td width="2%">:</td>
            <td width="24%" align="left"><input type="text" name="phone" id="phone" value="" class="txtbox" maxlength="12" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" onChange="return ValidatePhone(this.id)"></td>
            <td width="14%">&nbsp;</td>
            <td width="6%">&nbsp;</td>
          </tr>
          <tr>
            <td width="2%">&nbsp;</td>
            <td width="33%" align="left">&nbsp;</td>
            <td width="19%">&nbsp;</td>
            <td width="2%">&nbsp;</td>
            <td width="24%" align="left">&nbsp;</td>
            <td width="14%">&nbsp;</td>
            <td width="6%">&nbsp;</td>
          </tr>
          <tr>
            <td width="2%">&nbsp;</td>
            <td width="33%" align="left">&nbsp;</td>
            <td width="19%">&nbsp;</td>
            <td width="2%">&nbsp;</td>
            <td width="24%" align="left"></td>
            <td width="14%"></td>
            <td width="6%"></td>
          </tr>
        </table>
		</fieldset></td>
		<td colspan="2"></td>
  	</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="17%"></td>
			<td width="31%" align="right"><input type="submit" name="butn_customr" id="butn_customr" value="Add Customer" onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>></td>
			<td width="47%" align="left" ><input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return clearsearch();"></td>
			<td width="1%" colspan="2">&nbsp;</td>
		</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="17%"></td>
			<td width="31%"></td>
			<td width="47%"></td>
			<td width="1%" ></td>
		</tr>
</table>
	<div id="printDiv" align="right" > 
	<?php print("<img src='../images/pdf.png' height='30' width='30' onClick=goaction();>");?>						  <!-- <input type="reset" name="clear_search" id="clear_search" value="Clear" onClick="return clearsearch();"> -->
	<?php print("<img src='../images/excel_icon1.png' height='30' width='30' onClick=goactionex();>");?>
	</div>
	<table id="custo_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th align="left">Customer Id</th>
		<th align="left">Customer Name</th>
		<th align="left">Address</th>
		<th align="left">Phone Number</th>
		<th align="left">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th align="left">Customer Id</th>
		<th align="left">Customer Name</th>
		<th align="left">Address</th>
		<th align="left">Phone Number</th>
		<th align="left">Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#custo_grid').DataTable({
					 "order": [ 4, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 4 }],
					"sAjaxSource": "custo_grid.php"
				});
				
		  		$('#custo_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#custo_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>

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
