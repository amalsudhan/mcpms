<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Counter/edit_color_change.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$prodct_cd=getnextcode($conn);
	///////////////Get Next Product Code/////////////////////////////////////////////////////////////////////////////////////////
	$CurUsId=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_rack'];
	$_SESSION['pster_rack']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
	function getnextcode($conn)
	{
		$rslt=pg_query($conn,"select product_id from parameter.product_m where product_index=(select max(product_index) from parameter.product_m)");
		$myRow=pg_fetch_object($rslt);
		$prdct_id=$myRow->product_id;
		if($prdct_id)
		{
			$id=explode("/", $prdct_id);
			$nxtid=$id[1]+1;
			$nxt_prodct_id='PRD/'.$nxtid;
		}
		else
		{
			$nxtid=1;
			$nxt_prodct_id='PRD/'.$nxtid;
		}
		return($nxt_prodct_id);
	}
	
	
	
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$searchbys=isset($_POST['searchby']) && trim($_POST['searchby'] )? $_POST['searchby'] :'0';
$searchtypes=isset($_POST['searchtype']) && trim($_POST['searchtype'] )? $_POST['searchtype'] :'1';
$searchvalues=isset($_POST['searchvalue']) && trim($_POST['searchvalue'] )?pg_escape_string(trim( $_POST['searchvalue'])) :'';
if(isset($_POST['butn_product']))
{
	///////////////Value Posted//////////////////////////////////////////////////////////////////////////////////////////////////
	
	$rack_name=isset($_POST['rack_name']) && trim($_POST['rack_name'] )?pg_escape_string(trim( $_POST['rack_name'])) :'';
	$counter_index=isset($_POST['counter']) && trim($_POST['counter'] )? $_POST['counter'] :'NULL';
	$counter_name=getAfield($conn,"counter_name","parameter.counter_m","where  counter_index=$counter_index");
	$company=isset($_POST['company']) && trim($_POST['company'] )? $_POST['company'] :'NULL';
	//////////////Save Product/////////////////////////////////////////////////////////////////////////////////////////////////	
	
	if($_POST['butn_product']=="Save")
	{
		//$product_id=getnextcode($conn);
		$begtrans="BEGIN ";
		$exctrans=pg_query($conn,$begtrans);
		$chkrowexist=getAfield($conn,"rack_name","parameter.rack_details","where counter_index='$counter_index'  and comp_id='$company' and rack_name='$rack_name'");
		if($chkrowexist)
		{
			print("<script>alert('Rack is Already Created To This Company');window.parent.location.href='add_racknum_counter.php';</script>");
		}
		else
		{
			$qry_insert="INSERT INTO parameter.rack_details(rack_name,counter_index,comp_id";
			$values="VALUES('$rack_name','$counter_index','$company'";
			
			$qry_insert.=")";
			$values.=")";
			$qry_insert.="$values";
			//echo $qry_insert;
			$sql_result=pg_query($conn,$qry_insert);
			$activityflag=2;
			$activity_table_name='parameter.rack_details';
			$activity_table_index1=getmaximumvalue('rack_id',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($sql_result && $activityqry==1)
			{
			pg_query($conn,"COMMIT");
			print("<script>alert('The Product Added Sucessfully'); window.parent.location.href='add_racknum_counter.php';</script>");
			}
			else
			{
				print("<script>alert('The Product Adding Failed');</script>");
			}
			
		}
	}
	if($_POST['butn_product']=="Update")
	{
	$begtrans="BEGIN ";
		$exctrans=pg_query($conn,$begtrans);
		$rack_id=isset($_POST['rack_id']) && trim($_POST['rack_id'] )?pg_escape_string(trim( $_POST['rack_id'])) :'';

		$mes=UpdateQry($conn,"parameter.rack_details","rack_name='$rack_name',counter_index='$counter_index',comp_id='$company'","where rack_id=$rack_id");
		$activityflag=3;
			$activity_table_name='parameter.rack_details';
			$activity_table_index1=getmaximumvalue('rack_id',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
		if($mes==true && $activityqry==1)
		{
		pg_query($conn,"COMMIT");
/*		print("<script>alert('Updated Successfully');</script>");*/
		print("<script>alert('Updated Successfully'); window.parent.location.href='add_racknum_counter.php';</script>");
		}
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
		if(document.getElementById("counter").value==0)
		{
			alert("Please Select Counter");
			document.getElementById("counter").focus();
			return false;
		}
		else if(!document.getElementById("rack_name").value)
		{
			alert("Please Enter Rack name");
			document.getElementById("rack_name").focus();
			return false;
		}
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
			var r=confirm("Do you want to Add Product ..?");
		else if(button_name == "Update")
			var r=confirm("Do you want to Update ..?");
				
		if (r==true)
			return true;
		else
			return false;
	}
		
	function clearsearch()
	{
		window.parent.location.href='add_racknum_counter.php';
	}
	function goaction(categ,type,svalue)
		{
			
			window.open('add_rack_pdf.php?categ='+categ+'&type='+type+'&svalue='+svalue);
		}
		function goactionex(categ,type,svalue)
		{
			
			window.open('add_rack_excel.php?categ='+categ+'&type='+type+'&svalue='+svalue);
		}
		function comp_autocomplete()
		{
		$(function() {
			//alert('IN..........')
			$( "#company" ).autocomplete({
			source: 'searchcomp_man.php',
			minLength: 1
			});
			
		});
		}
		function split_company(value)
		{
		var split_value=value.split('***');
		document.getElementById("company").value=split_value[0];
		}
	</script>
	 <script>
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
	<?php 
	if($flagfunc)
	{
	?>
	<br><br><br><br>
	<input type="hidden" name="rack_id" id="rack_id" value="">
	<input type="hidden" name="img_id" id="img_id" value="">
	
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="6" align="center"><b>RACK  DETAILS</b></td>
		</tr>
		<tr>
		<td colspan="4" class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Product Details</legend></td>
		 		 <td colspan="2"></td>
		  	</tr>
		<tr>
			<td width="27%">&nbsp;</td>
			<td width="24%">&nbsp;</td>
			<td width="1%"></td>
			<td width="21%"></td>
			<td width="6%" align="center">&nbsp;</td>
			<td width="3%">&nbsp;</td>
			<td width="18%">&nbsp;</td>
		</tr>
		<tr>
			<td width="27%">&nbsp;</td>
			<td width="24%" align="left">&nbsp;</td>
			<td width="1%">&nbsp;</td>
			<td width="21%">&nbsp;</td>
			<td width="6%" align="left">&nbsp;</td>
			<td width="3%">&nbsp;</td>
			<td width="18%">&nbsp;</td>
			
		</tr>
		<tr>
			<td width="27%">&nbsp;</td>
			<td width="24%" align="left">&nbsp;</td>
			<td width="1%">&nbsp;</td>
			<td width="21%">&nbsp;</td>
			<td width="6%" align="left">&nbsp;</td>
			<td width="3%">&nbsp;</td>
			<td width="18%">&nbsp;</td>
		</tr>
		<tr>
			
			<td width="27%">&nbsp;</td>
			<td width="24%" align="left"><label class="fontlabel">Counter name <span class="mandatory">*</span></label></td>
			<td width="1%">:</td>
			<td width="21%"><select name="counter" id="counter" class="combo_small">
	 		<option value="0">--Select Counter--</option>
			<?php  LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_sel,"where status!='0' 
				 order by counter_id asc"); ?>
			</select></td>
			<td width="6%" align="left">&nbsp;</td>
			<td width="3%">&nbsp;</td>
			<td width="18%">&nbsp;</td>
			
		</tr>
		<tr>
			
			<td width="27%">&nbsp;</td>
			<td width="24%" align="left"><label class="fontlabel">Company<span class="mandatory">*</span></label></td>
			<td width="1%">:</td>
			<td width="21%"><input type="text" name="company" id="company" class="txtboxsmall"  onKeyPress="comp_autocomplete();" onChange="split_company(this.value);" value="<?php if($company) echo $company; ?>"></td>
			<td width="6%" align="left">&nbsp;</td>
			<td width="3%">&nbsp;</td>
			<td width="18%">&nbsp;</td>
			
		</tr>
		<tr>
			<td width="27%">&nbsp;</td>
			<td width="24%" align="left"><label class="fontlabel">Rack name </label></td>
			<td width="1%">:</td>
			<td width="21%"><input type="text" name="rack_name" id="rack_name" value="" class="txtbox" maxlength="15"></td>
			<td width="6%" align="left">&nbsp;</td>
			<td width="3%">&nbsp;</td>
			<td width="18%">&nbsp;</td>
			
		
		</table>
    </fieldset></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="17%"></td>
			<td width="31%" align="right"><input type="submit" name="butn_product" id="butn_product" value="Save" onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>></td>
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
	<table id="prod_grid_c" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
	    <th >Company</th>
		<th>Rack Name</th>
		<th >Counter  </th>
		<th>Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
	  <th >Company</th>
		<th >Rack Name</th>
		<th >Counter</th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#prod_grid_c').DataTable({
					 "order": [ 3, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 3 }],
					"sAjaxSource": "add_rack_grid1.php"
				});
				
		  		$('#prod_grid_c thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#prod_grid_c tbody,tfoot').css(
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
